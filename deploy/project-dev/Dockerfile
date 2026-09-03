# global-unand (situs induk global.unand.ac.id) -- image produksi, WO-DOCKER-GLOBAL.
# Pola sama persis dgn sdgs-center (WO-DOCKER-UNAND Fase B): 1 container App+WebServer
# (php:8.1-apache + supervisord PID 1), kode DI-COPY saat build (bukan bind-mount).
FROM php:8.1-apache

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

ENTRYPOINT ["/entrypoint.sh"]
