<?php
/**
 * =============================================================
 * FIX MIGRATION SYNC — untuk database production yang sudah ada
 * =============================================================
 * 
 * MASALAH:
 * Database production memiliki tabel dari SQL dump/import manual,
 * tapi tabel `migrations` tidak mencatat semua migration.
 * Akibatnya `php artisan migrate` akan error "Table already exists".
 *
 * SOLUSI:
 * Script ini secara otomatis:
 * 1. Scan tabel/kolom yang sudah ada di database
 * 2. FAKE (tandai sebagai "sudah jalan") migration yang tabelnya sudah ada
 * 3. Setelah itu, `php artisan migrate` bisa dijalankan normal untuk tabel baru
 *
 * CARA PAKAI:
 *   cd /path/to/sub-alumni
 *   php database/fixes/fix_migration_sync.php
 *   php artisan migrate
 *
 * AMAN: Script ini TIDAK mengubah/menghapus data apapun.
 *       Hanya INSERT ke tabel `migrations`.
 * =============================================================
 */

require __DIR__ . '/../../vendor/autoload.php';
$app = require_once __DIR__ . '/../../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Fix Migration Sync ===\n";
echo "Database: " . config('database.connections.mysql.database') . "\n";
echo "Date: " . date('Y-m-d H:i:s') . "\n\n";

// Mapping: migration name => tabel/kolom yang diciptakan
$migrationChecks = [
    // --- Tabel dasar (batch 1 dari framework) ---
    '2014_10_12_000000_create_users_table' => ['table' => 'users'],
    '2014_10_12_100000_create_password_reset_tokens_table' => ['table' => 'password_reset_tokens'],
    '2019_12_14_000001_create_personal_access_tokens_table' => ['table' => 'personal_access_tokens'],
    
    // --- Tabel aplikasi utama ---
    '2023_10_13_030434_create_configurations_table' => ['table' => 'configurations'],
    '2023_10_13_040057_create_news_table' => ['table' => 'news'],
    '2023_10_13_040751_create_merchandises_table' => ['table' => 'merchandises'],
    '2023_10_13_041027_create_events_table' => ['table' => 'events'],
    '2023_10_13_041259_create_story_successes_table' => ['table' => 'story_successes'],
    '2023_10_13_041913_create_chat_privates_table' => ['table' => 'chat_privates'],
    '2023_10_13_042218_create_chat_groups_table' => ['table' => 'chat_groups'],
    '2023_10_13_042301_create_chat_group_members_table' => ['table' => 'chat_group_members'],
    '2023_10_13_164204_create_mahasiswas_table' => ['table' => 'mahasiswas'],
    '2023_10_13_171838_create_admins_table' => ['table' => 'admins'],
    '2023_10_20_083641_create_fakultas_table' => ['table' => 'fakultas'],
    '2023_10_20_083650_create_program_studis_table' => ['table' => 'program_studis'],
    '2023_10_23_122448_create_queues_table' => ['table' => 'queues'],

    // --- Fitur tambahan ---
    '2024_08_27_091951_create_admin_permissions' => ['table' => 'admin_permissions'],
    '2024_08_27_145531_create_wakafs_table' => ['table' => 'wakafs'],
    '2024_08_28_093828_add_logo_to_configurations' => ['column' => ['configurations', 'logo']],
    '2024_08_28_143007_add_new_field_to_mahasiswas' => ['column' => ['mahasiswas', 'tgl_lahir']],
    '2024_09_02_172427_tabel_untuk_kota' => ['table' => 'cities'],
    '2024_09_02_172454_tabel_untuk_negara' => ['table' => 'countries'],
    '2024_09_03_102045_birthday_template' => ['table' => 'birthday_template'],
    '2024_09_03_105141_birthday_queue' => ['table' => 'birthday_queue'],

    // --- Fitur KP (Mailchimp integration) ---
    '2026_01_27_000000_create_admin_impersonate_logs_table' => ['table' => 'admin_impersonate_logs'],
    '2026_02_13_152741_create_birthday_mailchimp_tables' => ['table' => 'birthday_mailchimp_config'],
    '2026_02_16_120000_create_age_sync_progress_table' => ['table' => 'age_sync_progress'],
    '2026_02_16_150000_create_mailchimp_audit_log_table' => ['table' => 'mailchimp_audit_log'],
    '2026_03_09_105200_create_jobs_table' => ['table' => 'jobs'],
    '2026_03_09_105202_create_job_batches_table' => ['table' => 'job_batches'],
];

// Pastikan tabel migrations ada
if (!Schema::hasTable('migrations')) {
    echo "ERROR: Tabel 'migrations' tidak ditemukan!\n";
    echo "Jalankan: php artisan migrate:install\n";
    exit(1);
}

$batch = \DB::table('migrations')->max('batch') ?? 0;
$nextBatch = $batch + 1;

$faked = 0;
$skipped = 0;
$needsRun = 0;

foreach ($migrationChecks as $migration => $check) {
    // Skip jika sudah tercatat
    if (\DB::table('migrations')->where('migration', $migration)->exists()) {
        $skipped++;
        continue;
    }

    // Cek apakah tabel/kolom sudah ada
    $exists = false;
    if (isset($check['table'])) {
        $exists = Schema::hasTable($check['table']);
    } elseif (isset($check['column'])) {
        $exists = Schema::hasTable($check['column'][0]) 
                  && Schema::hasColumn($check['column'][0], $check['column'][1]);
    }

    if ($exists) {
        // Tabel/kolom sudah ada → fake migration
        \DB::table('migrations')->insert([
            'migration' => $migration,
            'batch' => $nextBatch,
        ]);
        $target = isset($check['table']) ? $check['table'] : implode('.', $check['column']);
        echo "FAKED   $migration  ($target exists)\n";
        $faked++;
    } else {
        echo "PENDING $migration  (will be created by 'php artisan migrate')\n";
        $needsRun++;
    }
}

echo "\n=== Summary ===\n";
echo "Already recorded : $skipped\n";
echo "Faked (exists)   : $faked\n";
echo "Pending (new)    : $needsRun\n\n";

if ($needsRun > 0) {
    echo ">>> Sekarang jalankan: php artisan migrate\n";
    echo "    Ini akan membuat $needsRun tabel baru tanpa mengganggu data yang ada.\n";
} else {
    echo ">>> Semua migration sudah tersinkronisasi! Tidak ada yang perlu dijalankan.\n";
}
