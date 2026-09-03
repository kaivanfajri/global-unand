-- =====================================================
-- SYNC MIGRATIONS MANUAL (Tanpa information_schema)
-- =====================================================
-- Database: unand_alumni
-- Updated: 2026-02-17
--
-- CARA PAKAI:
-- 1. Jalankan STEP 1 untuk melihat tabel yang ADA di database
-- 2. COMMENT (tambah -- di depan) baris INSERT untuk tabel yang TIDAK ADA
-- 3. Jalankan STEP 2 untuk insert records ke migrations table
-- 4. Jalankan php artisan migrate untuk create tabel baru
-- =====================================================

-- =====================================================
-- STEP 1: CEK TABEL YANG ADA DI DATABASE
-- =====================================================
SHOW TABLES FROM unand_alumni;

-- Identifikasi tabel mana yang ADA dan TIDAK ADA dari hasil query di atas
-- Contoh hasil identifikasi:
-- - users => ADA (biarkan INSERT-nya aktif)
-- - admin_permissions => ADA (biarkan INSERT-nya aktif)
-- - admin_impersonate_logs => TIDAK ADA (comment INSERT-nya dengan --)
-- - birthday_mailchimp_config => TIDAK ADA (biarkan Laravel yang create)

-- =====================================================
-- STEP 2: INSERT MIGRATION RECORDS
-- =====================================================
-- INSTRUKSI PENTING:
-- - Jika tabel ADA di database => BIARKAN query INSERT-nya aktif
-- - Jika tabel TIDAK ADA di database => COMMENT dengan -- di depan INSERT
-- - Jangan insert migration yang tabelnya belum ada (biarkan php artisan migrate yang buat)
-- =====================================================

-- users
INSERT INTO migrations (migration, batch)
SELECT '2014_10_12_000000_create_users_table', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2014_10_12_000000_create_users_table');

-- password_reset_tokens
INSERT INTO migrations (migration, batch)
SELECT '2014_10_12_100000_create_password_reset_tokens_table', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2014_10_12_100000_create_password_reset_tokens_table');

-- configurations
INSERT INTO migrations (migration, batch)
SELECT '2023_10_13_030434_create_configurations_table', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2023_10_13_030434_create_configurations_table');

-- news
INSERT INTO migrations (migration, batch)
SELECT '2023_10_13_040057_create_news_table', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2023_10_13_040057_create_news_table');

-- merchandises
INSERT INTO migrations (migration, batch)
SELECT '2023_10_13_040751_create_merchandises_table', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2023_10_13_040751_create_merchandises_table');

-- events
INSERT INTO migrations (migration, batch)
SELECT '2023_10_13_041027_create_events_table', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2023_10_13_041027_create_events_table');

-- story_successes
INSERT INTO migrations (migration, batch)
SELECT '2023_10_13_041259_create_story_successes_table', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2023_10_13_041259_create_story_successes_table');

-- chat_privates
INSERT INTO migrations (migration, batch)
SELECT '2023_10_13_041913_create_chat_privates_table', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2023_10_13_041913_create_chat_privates_table');

-- chat_groups
INSERT INTO migrations (migration, batch)
SELECT '2023_10_13_042218_create_chat_groups_table', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2023_10_13_042218_create_chat_groups_table');

-- chat_group_members
INSERT INTO migrations (migration, batch)
SELECT '2023_10_13_042301_create_chat_group_members_table', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2023_10_13_042301_create_chat_group_members_table');

-- mahasiswas
INSERT INTO migrations (migration, batch)
SELECT '2023_10_13_164204_create_mahasiswas_table', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2023_10_13_164204_create_mahasiswas_table');

-- admins
INSERT INTO migrations (migration, batch)
SELECT '2023_10_13_171838_create_admins_table', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2023_10_13_171838_create_admins_table');

-- fakultas
INSERT INTO migrations (migration, batch)
SELECT '2023_10_20_083641_create_fakultas_table', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2023_10_20_083641_create_fakultas_table');

-- program_studis
INSERT INTO migrations (migration, batch)
SELECT '2023_10_20_083650_create_program_studis_table', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2023_10_20_083650_create_program_studis_table');

-- queues (job_batches, failed_jobs, jobs)
INSERT INTO migrations (migration, batch)
SELECT '2023_10_23_122448_create_queues_table', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2023_10_23_122448_create_queues_table');

-- admin_permissions
INSERT INTO migrations (migration, batch)
SELECT '2024_08_27_091951_create_admin_permissions', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2024_08_27_091951_create_admin_permissions');

-- wakafs
INSERT INTO migrations (migration, batch)
SELECT '2024_08_27_145531_create_wakafs_table', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2024_08_27_145531_create_wakafs_table');

-- Alter: add logo to configurations
INSERT INTO migrations (migration, batch)
SELECT '2024_08_28_093828_add_logo_to_configurations', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2024_08_28_093828_add_logo_to_configurations');

-- Alter: add new fields to mahasiswas
INSERT INTO migrations (migration, batch)
SELECT '2024_08_28_143007_add_new_field_to_mahasiswas', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2024_08_28_143007_add_new_field_to_mahasiswas');

-- kotas (wilayah: kota/kabupaten)
INSERT INTO migrations (migration, batch)
SELECT '2024_09_02_172427_tabel_untuk_kota', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2024_09_02_172427_tabel_untuk_kota');

-- negaras
INSERT INTO migrations (migration, batch)
SELECT '2024_09_02_172454_tabel_untuk_negara', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2024_09_02_172454_tabel_untuk_negara');

-- birthday_template
INSERT INTO migrations (migration, batch)
SELECT '2024_09_03_102045_birthday_template', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2024_09_03_102045_birthday_template');

-- birthday_queue
INSERT INTO migrations (migration, batch)
SELECT '2024_09_03_105141_birthday_queue', 1
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2024_09_03_105141_birthday_queue');

-- admin_impersonate_logs
-- INSERT INTO migrations (migration, batch)
-- SELECT '2026_01_27_000000_create_admin_impersonate_logs_table', 1
-- WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_01_27_000000_create_admin_impersonate_logs_table');

-- =====================================================
-- CATATAN PENTING:
-- =====================================================
-- Untuk migration Mailchimp berikut (yang tabelnya BELUM ADA):
-- - 2026_02_13_152741_create_birthday_mailchimp_tables
-- - 2026_02_16_120000_create_age_sync_progress_table  
-- - 2026_02_16_150000_create_mailchimp_audit_log_table
--
-- JANGAN di-INSERT ke migrations table!
-- Biarkan Laravel yang create via: php artisan migrate
-- =====================================================

-- =====================================================
-- STEP 3: VERIFIKASI HASIL
-- =====================================================
-- Cek total migrations yang sudah tercatat
SELECT COUNT(*) as total_migrations_recorded FROM migrations;

-- Cek migration mana yang pending (belum tercatat dan tabelnya belum ada)
SELECT '2026_01_27_000000_create_admin_impersonate_logs_table' as pending_migration
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_01_27_000000_create_admin_impersonate_logs_table')
UNION ALL
SELECT '2026_02_13_152741_create_birthday_mailchimp_tables'
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_02_13_152741_create_birthday_mailchimp_tables')
UNION ALL
SELECT '2026_02_16_120000_create_age_sync_progress_table'
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_02_16_120000_create_age_sync_progress_table')
UNION ALL
SELECT '2026_02_16_150000_create_mailchimp_audit_log_table'
WHERE NOT EXISTS (SELECT 1 FROM migrations WHERE migration = '2026_02_16_150000_create_mailchimp_audit_log_table');

-- =====================================================
-- STEP 4: JALANKAN LARAVEL MIGRATE
-- =====================================================
-- Setelah STEP 2 selesai, keluar dari database client dan jalankan:
--
--   cd /path/to/sub-alumni
--   php artisan migrate
--
-- Command ini akan create tabel baru yang belum ada:
-- - birthday_mailchimp_config
-- - birthday_mailchimp_log  
-- - age_sync_progress
-- - mailchimp_audit_log
-- =====================================================
