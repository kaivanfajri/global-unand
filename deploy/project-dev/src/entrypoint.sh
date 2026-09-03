#!/bin/sh
# WO-DOCKER-GLOBAL (+ WO-SEPT-GLOBAL, 4 sub ditambahkan): dijalankan sekali tiap container
# start, SEBELUM supervisord (PID 1) mengambil alih. storage/ tiap app (induk + 4 sub) BUKAN
# volume (kecuali storage-data induk) -- tapi skeleton-nya tetap dijaga di sini idempoten,
# konsisten dgn pola induk; php artisan butuh folder2 itu ADA (bukan sekadar writable).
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

# WO-DOCKER-GLOBAL/WO-SEPT-GLOBAL: seed konten upload awal HANYA bila volume yg di-mount
# masih KOSONG (deploy pertama / volume baru) -- konten yg diunggah admin SETELAHNYA tidak
# boleh tertimpa di deploy/redeploy berikutnya. Sumber /seed/... dibuat SAAT BUILD image
# (lihat Dockerfile). $2 (sumber seed) diberikan EKSPLISIT, bukan diturunkan dari nama target
# -- struktur /seed/ tidak seragam antara app induk (/seed/public/xxx) dan sub (/seed/<sub>/xxx).
seed_if_empty() {
    target="$1"
    src="$2"
    mkdir -p "$target"
    if [ -z "$(ls -A "$target" 2>/dev/null)" ] && [ -d "$src" ]; then
        echo "[entrypoint] $target kosong -- menyalin seed dari $src"
        cp -a "$src/." "$target/"
    fi
    chown -R www-data:www-data "$target"
}

# Induk (WO-DOCKER-GLOBAL)
seed_if_empty /var/www/html/public/thumbnail /seed/public/thumbnail
seed_if_empty /var/www/html/public/dokumen   /seed/public/dokumen
seed_if_empty /var/www/html/public/images    /seed/public/images

# 4 sub (WO-SEPT-GLOBAL) -- daftar direktori upload per sub, lihat catatan Dockerfile ttg
# kenapa "data/" TIDAK termasuk (dataset referensi statis, bukan upload).
for pair in \
    "sub-wcu:document" "sub-wcu:download" "sub-wcu:file" "sub-wcu:gambar" "sub-wcu:images" \
    "sub-kerjasama:document" "sub-kerjasama:download" "sub-kerjasama:file" "sub-kerjasama:gambar" "sub-kerjasama:images" \
    "sub-alumni:upload" \
    "sub-inovasi:images" \
; do
    app="${pair%%:*}"; dir="${pair##*:}"
    seed_if_empty "/var/www/html/$app/public/$dir" "/seed/$app/$dir"
done

# Storage skeleton runtime tiap sub -- dibuat SAAT BUILD (Dockerfile), tapi bukan volume,
# jadi TETAP ada normalnya; baris ini murni jaring pengaman idempoten (sama semangat storage/
# induk di atas), bukan mengandalkan volume kosong spt seed_if_empty.
for sub in sub-wcu sub-kerjasama sub-alumni sub-inovasi; do
    mkdir -p "$sub/storage/framework/cache/data" "$sub/storage/framework/sessions" \
             "$sub/storage/framework/views" "$sub/storage/logs"
    chown -R www-data:www-data "$sub/storage"
done

if [ "${RUN_MIGRATIONS:-0}" = "1" ]; then
    echo "[entrypoint] RUN_MIGRATIONS=1 -- menjalankan: php artisan migrate --force (induk + 4 sub)"
    php artisan migrate --force
    for sub in sub-wcu sub-kerjasama sub-alumni sub-inovasi; do
        (cd "$sub" && php artisan migrate --force)
    done
fi

echo "[entrypoint] Selesai persiapan -- menyerahkan PID 1 ke supervisord."
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf -n
