# Web Alumni - Direktorat Kerja Sama dan Hilirisasi Riset Universitas Andalas

## Informasi Project

**Technology Stack:**

- Laravel 10
- PHP 8.1+
- MySQL/MariaDB
- Mailchimp Marketing API v3

**Fitur Utama:**

- Perubahan Tampilan Home Page
- Manajemen data alumni
- Email blasting via Mailchimp
- Automated birthday emails
- Annual age synchronization
- Multi-role admin system
- Admin impersonation

## Dokumentasi

- [Panduan Deployment](PANDUAN_DEPLOYMENT_PRODUCTION.md) - Panduan lengkap deployment untuk Tim IT
- [Command Reference](CHEATSHEET.md) - Quick reference artisan commands dan troubleshooting
- [User Guide Mailchimp](DOKUMENTASI_INTEGRASI_MAILCHIMP.md) - Panduan penggunaan fitur Mailchimp
- [Migration Fix Guide](QUICK_FIX_MIGRATION_ERROR.md) - Troubleshooting migration errors

## Quick Start

```bash
# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate
php artisan db:seed

# Run development server
php artisan serve
```

Untuk deployment ke production, lihat [PANDUAN_DEPLOYMENT_PRODUCTION.md](PANDUAN_DEPLOYMENT_PRODUCTION.md).

## Server Requirements

- PHP >= 8.1
- MySQL >= 5.7 atau MariaDB >= 10.3
- Composer
- Node.js & NPM (untuk asset compilation)
- CRON access (untuk scheduled tasks)

## Environment Configuration

Konfigurasi utama di file `.env`:

```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=unand_alumni
DB_USERNAME=root
DB_PASSWORD=

# Mailchimp Integration
MAILCHIMP_API_KEY=your_api_key
MAILCHIMP_LIST_ID=your_audience_id
MAILCHIMP_SERVER_PREFIX=us13

# Birthday Automation
BIRTHDAY_MAILCHIMP_ENABLED=false
BIRTHDAY_MAILCHIMP_DRY_RUN=false
```

Referensi lengkap environment variables ada di [PANDUAN_DEPLOYMENT_PRODUCTION.md](PANDUAN_DEPLOYMENT_PRODUCTION.md).

## Support

Untuk troubleshooting dan FAQ, lihat section Troubleshooting di [PANDUAN_DEPLOYMENT_PRODUCTION.md](PANDUAN_DEPLOYMENT_PRODUCTION.md) atau [CHEATSHEET.md](CHEATSHEET.md).

## Project Information

**Development Period:** Kerja Praktik 2026  
**Developer:** Alfa - Fajri  
**Institution:** Universitas Andalas  
**Purpose:** Optimasi dan penambahan fitur sistem web alumni
