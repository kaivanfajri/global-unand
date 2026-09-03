# global-unand (situs induk global.unand.ac.id) -- image produksi, WO-DOCKER-GLOBAL.
# Pola sama persis dgn sdgs-center (WO-DOCKER-UNAND Fase B): 1 container App+WebServer
# (supervisord PID 1), kode DI-COPY saat build (bukan bind-mount).
#
# WO-SEPT-GLOBAL: php:8.1-apache -> php:8.2-apache. DITEMUKAN lewat build gagal SENYAP
# (bukan dugaan/preventif): composer.lock sub-kerjasama & sub-alumni PINNED ke versi paket
# (symfony/css-selector v7.1.1, symfony/string v7.1.3, dst) yg BUTUH php >=8.2 -- walau
# composer.json kedua sub itu sendiri menyebut "^7.3|^8.0"/"^8.1" (lolos sepintas), lock file
# aktualnya sudah bergeser lebih tinggi drpd batas minimum yg dinyatakan. Loop composer
# install per-sub (di bawah) tak dulu py `set -e` internal, jadi kegagalan ini LOLOS TANPA
# menghentikan build -- image v2 pertama kelihatan sukses tapi 2 dari 4 sub 500 Internal
# Server Error (vendor/autoload.php tak pernah tercipta). php:8.2 memenuhi SEMUA batas
# minimum ke-5 app (^7.3|^8.0 & ^8.1 sama2 mengizinkan 8.2.x) -- diverifikasi ulang build
# bersih + smoke 5 route setelah perbaikan ini (lihat laporan sesi).
FROM php:8.2-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
        libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
        libonig-dev libzip-dev zip unzip git default-mysql-client \
        supervisor \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql mbstring bcmath gd zip exif \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# mysql-server DTI (host.docker.internal) -- lewati verifikasi TLS spt sdgs-center.
RUN mkdir -p /etc/mysql/conf.d && printf '[client]\nskip-ssl\n' > /etc/mysql/conf.d/99-skip-ssl.cnf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# --- Apache: vhost kustom (docroot public/, mod_rewrite, AllowOverride) + php.ini kustom ---
COPY config/webserver-config.conf /etc/apache2/sites-available/000-default.conf
COPY config/php.ini /usr/local/etc/php/conf.d/99-global.ini
RUN a2enmod rewrite

# --- supervisord (PID 1) + entrypoint ---
COPY src/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY src/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

WORKDIR /var/www/html

# --- App DI-COPY ke image (BUKAN volume). .dockerignore = lapis pertahanan kredensial. ---
COPY app/ /var/www/html/

# storage/ SENGAJA tak ikut ter-COPY (dikecualikan stage-app.sh/.dockerignore -- jadi volume
# kosong saat runtime). composer install menjalankan `php artisan package:discover` yg
# MEM-BOOT Laravel tanpa .env -> CACHE_DRIVER=file bawaan, butuh storage/framework/cache/data
# SUDAH ADA sebelum composer install, kalau tidak gagal "Please provide a valid cache path".
RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

# --- Seed konten awal public/thumbnail, public/dokumen, public/images (WO-DOCKER-GLOBAL) ---
# Volume runtime (thumbnail-data/dokumen-data/images-data) KOSONG saat deploy pertama --
# entrypoint.sh menyalin isi /seed/public/... ke sana HANYA bila volume masih kosong (tidak
# menimpa upload admin di deploy berikutnya). Snapshot konten diambil di sini, SAAT BUILD,
# dari public/thumbnail dkk yang baru saja di-COPY di atas -- SEBELUM composer install
# (urutan tak penting utk langkah ini, tapi menjaga /seed tetap identik dgn isi image).
RUN mkdir -p /seed/public/thumbnail /seed/public/dokumen /seed/public/images \
    && cp -a public/thumbnail/. /seed/public/thumbnail/ \
    && cp -a public/dokumen/. /seed/public/dokumen/ \
    && cp -a public/images/. /seed/public/images/

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && chown -R www-data:www-data /var/www/html/bootstrap/cache

# --- WO-SEPT-GLOBAL: 4 sub-aplikasi (masing2 app Laravel LENGKAP terpisah, folder sibling
# app induk -- BUKAN modul/plugin app induk). Tiap sub py composer.json/vendor/storage
# SENDIRI, harus di-composer-install & diberi skeleton storage SENDIRI juga -- persis pola
# app induk di atas, diulang per sub (bukan disatukan) krn memang 5 aplikasi independen.
# Kompatibilitas PHP: composer.json ke-4 sub ("^7.3|^8.0" x3, "^8.1" x1) SEMUA mengizinkan
# php:8.2 -- tapi itu belum cukup (lihat catatan php:8.2 di atas: composer.lock AKTUAL bisa
# pinned lebih tinggi dari batas composer.json). `set -e` DI DALAM loop (bukan cuma di level
# RUN) WAJIB -- tanpanya, satu sub gagal composer install TIDAK menghentikan loop maupun
# meng-gagalkan build (persis insiden yg ditemukan sesi ini: image "sukses" dibangun padahal
# 2 dari 4 sub tak punya vendor/ sama sekali, py 500 di setiap request).
RUN set -e; for sub in sub-wcu sub-kerjasama sub-alumni sub-inovasi; do \
        mkdir -p "$sub/storage/framework/cache/data" \
                 "$sub/storage/framework/sessions" \
                 "$sub/storage/framework/views" \
                 "$sub/storage/logs" \
                 "$sub/bootstrap/cache"; \
    done

RUN set -e; for sub in sub-wcu sub-kerjasama sub-alumni sub-inovasi; do \
        echo "=== composer install: $sub ==="; \
        (cd "$sub" && composer install --no-dev --optimize-autoloader --no-interaction); \
        chown -R www-data:www-data "$sub/bootstrap/cache"; \
    done

# --- Seed konten upload per sub (pola sama thumbnail/dokumen/images induk di atas) ---
# Identifikasi dari snapshot (bukan tebakan): tiap direktori di bawah SUDAH diverifikasi isi
# uploadan admin sungguhan (mis. sub-wcu/gambar/{news,slider,pages,...} -- terstruktur per
# jenis konten, bukan aset statis) -- BUKAN "data/" (semua sub yg py folder itu ternyata
# dataset referensi statis: CSV populasi/geojson dunia/kode negara, bukan upload, SENGAJA
# tidak dijadikan volume, ikut ter-COPY biasa sbg bagian kode).
RUN set -e; for pair in \
        "sub-wcu:document" "sub-wcu:download" "sub-wcu:file" "sub-wcu:gambar" "sub-wcu:images" \
        "sub-kerjasama:document" "sub-kerjasama:download" "sub-kerjasama:file" "sub-kerjasama:gambar" "sub-kerjasama:images" \
        "sub-alumni:upload" \
        "sub-inovasi:images" \
    ; do \
        app="${pair%%:*}"; dir="${pair##*:}"; \
        mkdir -p "/seed/$app/$dir" && cp -a "$app/public/$dir/." "/seed/$app/$dir/"; \
    done

ENTRYPOINT ["/entrypoint.sh"]
