#!/bin/sh
# WO-DOCKER-GLOBAL: dijalankan sekali tiap container start, SEBELUM supervisord (PID 1)
# mengambil alih. storage/ adalah VOLUME (storage-data) -- pada volume baru/kosong (mis.
# deploy pertama, atau ganti server), struktur folder wajib Laravel belum ada sama sekali;
# php artisan butuh folder2 itu ADA (bukan sekadar writable) sebelum bisa menulis apa pun.
set -e

cd /var/www/html

mkdir -p storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs
chown -R www-data:www-data storage

# Idempoten -- symlink public/storage bisa sudah ada dari start sebelumnya (public/ BUKAN
# volume, tapi tetap bertahan selama container yg sama belum diganti/dibangun ulang).
php artisan storage:link >/dev/null 2>&1 || true

# WO-DOCKER-GLOBAL: seed konten awal public/thumbnail, public/dokumen, public/images HANYA
# bila volume yg di-mount masih KOSONG (deploy pertama / volume baru) -- konten yg diunggah
# admin SETELAHNYA tidak boleh tertimpa di deploy/redeploy berikutnya. Sumber /seed/public/...
# dibuat SAAT BUILD image (lihat Dockerfile), snapshot public/thumbnail dkk dari kode yg
# di-COPY -- bukan duplikasi tujuan dgn skeleton storage/ di atas (beda direktori, beda fase).
seed_if_empty() {
    target="$1"
    src="/seed/public/$(basename "$target")"
    mkdir -p "$target"
    if [ -z "$(ls -A "$target" 2>/dev/null)" ] && [ -d "$src" ]; then
        echo "[entrypoint] $target kosong -- menyalin seed dari $src"
        cp -a "$src/." "$target/"
    fi
    chown -R www-data:www-data "$target"
}
seed_if_empty /var/www/html/public/thumbnail
seed_if_empty /var/www/html/public/dokumen
seed_if_empty /var/www/html/public/images

if [ "${RUN_MIGRATIONS:-0}" = "1" ]; then
    echo "[entrypoint] RUN_MIGRATIONS=1 -- menjalankan: php artisan migrate --force"
    php artisan migrate --force
fi

echo "[entrypoint] Selesai persiapan -- menyerahkan PID 1 ke supervisord."
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf -n
