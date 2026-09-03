<?php

namespace App\Console\Commands;

use App\Models\Mahasiswa;
use App\Services\MailchimpService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BirthdaySyncMailchimp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'birthday:sync-mailchimp
                            {--dry-run : Simulate sync without making real API calls}
                            {--force : Skip confirmation prompts in production}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync today\'s birthday alumni to Mailchimp with AL_UMUR field and date-based tag';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Check if Mailchimp integration is enabled
        $config = DB::table('birthday_mailchimp_config')->first();

        if (!$config || !$config->enabled) {
            $this->warn('Peringatan: Integrasi Mailchimp birthday dinonaktifkan');
            $this->info('Enable it from the admin dashboard or database');
            return 0;
        }

        // Check if dry-run mode is active
        $isDryRun = $this->option('dry-run') || config('birthday.mailchimp_dry_run', true);

        if ($isDryRun) {
            $this->info('Mode Dry Run - Tidak ada real API call yang dibuat');
        }

        // Environment detection with warning
        $environment = app()->environment();
        $this->info("Environment: {$environment}");

        if ($environment === 'local') {
            $testListId = config('mailchimp.test_list_id');
            if (!empty($testListId)) {
                $this->info("Target audience: TEST (ID: {$testListId})");
            } else {
                $realListId = config('mailchimp.list_id');
                $this->info("Target audience: PRODUCTION (ID: {$realListId})");
                $this->info('Info: Menggunakan production audience (TEST_LIST_ID tidak diset)');
                if (!$isDryRun) {
                    $this->warn('Peringatan: Dry-run OFF - Akan melakukan real API call ke production audience');
                }
            }
        } else {
            $this->warn('Peringatan: MODE PRODUCTION - Sync ke audience Mailchimp yang sebenarnya!');
            $realListId = config('mailchimp.list_id');
            $this->warn("Target audience: PRODUCTION (ID: {$realListId})");

            // Confirmation prompt in production if not forced
            if (!$this->option('force') && !$isDryRun) {
                if (!$this->confirm('Are you ABSOLUTELY SURE you want to sync to production audience?', false)) {
                    $this->error('Error: Sync dibatalkan untuk keamanan');
                    return 1;
                }
            }
        }

        // Query alumni yang berulang tahun hari ini
        $this->info('Mengambil data alumni berulang tahun hari ini: ' . now()->format('F d'));

        // Gunakan query builder aman dengan perhitungan umur via Carbon
        $birthdayAlumni = Mahasiswa::whereDay('tgl_lahir', Carbon::now()->day)
            ->whereMonth('tgl_lahir', Carbon::now()->month)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->where('email', 'not like', '%@example.com')
            ->whereNotNull('tgl_lahir')
            ->get()
            ->map(function($alumni) {
                $alumni->umur = Carbon::parse($alumni->tgl_lahir)->age;
                return $alumni;
            })
            ->toArray();

        $totalFound = count($birthdayAlumni);
        $this->info("Ditemukan {$totalFound} alumni berulang tahun dengan email valid");

        if ($totalFound === 0) {
            $this->warn('No birthday alumni to sync today.');

            // Log empty sync
            DB::table('birthday_mailchimp_log')->insert([
                'type' => 'sync',
                'synced_count' => 0,
                'error_count' => 0,
                'error_message' => null,
                'created_at' => now(),
            ]);

            return 0;
        }

        // Prepare tag
        $tag = 'al-bday-' . now()->format('Y-m-d');
        $this->info("Tag: {$tag}");

        // Dry-run simulation
        if ($isDryRun) {
            $this->line('');
            $this->info('=== DRY RUN SIMULATION ===');
            $this->table(
                ['NIM', 'Name', 'Email', 'Age'],
                array_slice(array_map(fn($a) => [
                    $a['nim'],
                    $a['nama_lengkap'],
                    $a['email'],
                    $a['umur'] . ' years',
                ], $birthdayAlumni), 0, 5)
            );
            if ($totalFound > 5) {
                $this->info("... and " . ($totalFound - 5) . " more contacts");
            }
            $this->line('');
            $this->info("Akan mensync {$totalFound} kontak dengan tag '{$tag}'");
            $this->info('Akan menyertakan AL_UMUR merge field untuk setiap kontak');
            $this->info('Akan memfilter email invalid dan @example.com');
            $this->info('Shared audience - TIDAK ADA penghapusan (35k+ kontak aman)');
            $this->line('');
            $this->info('Info: Campaign akan memfilter berdasarkan tag untuk mengirim HANYA ke kontak birthday');

            // Log dry-run
            DB::table('birthday_mailchimp_log')->insert([
                'type' => 'sync',
                'synced_count' => 0,
                'error_count' => 0,
                'error_message' => 'DRY RUN: Would sync ' . $totalFound . ' contacts with tag ' . $tag,
                'created_at' => now(),
            ]);

            return 0;
        }

        // Sync ke Mailchimp (shared audience, tidak ada penghapusan data)
        $this->info('Memulai Mailchimp sync...');

        try {
            $mailchimp = new MailchimpService();

            $this->info('Info: Menggunakan shared audience (tidak ada penghapusan kontak)');
            $this->line('');

            $result = $mailchimp->syncAlumni(
                $birthdayAlumni,
                0,
                true,
                $tag
            );

            // Display results
            $this->line('');
            $this->info('=== SYNC RESULTS ===');
            $this->info("Tersync: {$result['synced']} kontak");

            if (!empty($result['errors'])) {
                $this->error("Error: " . count($result['errors']));
                foreach (array_slice($result['errors'], 0, 5) as $error) {
                    $this->error("  - {$error}");
                }
                if (count($result['errors']) > 5) {
                    $this->error("  ... and " . (count($result['errors']) - 5) . " more errors");
                }
            }

            if ($result['skipped'] > 0) {
                $this->warn("Dilewati: {$result['skipped']} kontak");
            }

            // Log to database
            DB::table('birthday_mailchimp_log')->insert([
                'type' => 'sync',
                'synced_count' => $result['synced'],
                'error_count' => count($result['errors']),
                'error_message' => !empty($result['errors']) ? implode('; ', array_slice($result['errors'], 0, 3)) : null,
                'created_at' => now(),
            ]);

            // Update config
            DB::table('birthday_mailchimp_config')->update([
                'last_sync_at' => now(),
                'last_sync_count' => $result['synced'],
                'updated_at' => now(),
            ]);

            if (!empty($result['errors'])) {
                Log::error('Birthday Mailchimp sync completed with errors', $result);
                $this->error('Sync selesai dengan error');
                return 1;
            }

            $this->info('Sync berhasil diselesaikan!');
            return 0;

        } catch (\Exception $e) {
            $errorMsg = $e->getMessage();
            $this->error("Sync gagal: {$errorMsg}");

            // Log error
            DB::table('birthday_mailchimp_log')->insert([
                'type' => 'sync',
                'synced_count' => 0,
                'error_count' => 1,
                'error_message' => $errorMsg,
                'created_at' => now(),
            ]);

            Log::error('Birthday Mailchimp sync exception', [
                'error' => $errorMsg,
                'trace' => $e->getTraceAsString(),
            ]);

            return 1;
        }
    }
}
