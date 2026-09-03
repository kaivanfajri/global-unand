<?php

namespace App\Console\Commands;

use App\Models\Mahasiswa;
use App\Services\MailchimpService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AnnualUpdateAges extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'age:update-annual
                            {--dry-run : Simulate sync without making real API calls}
                            {--force : Skip confirmation prompts in production}
                            {--limit= : Limit number of contacts for testing (e.g., --limit=100)}
                            {--resume : Resume from last checkpoint if sync was interrupted}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Annual AL_UMUR field update for ALL Mailchimp contacts (runs Jan 1, 00:00)';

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

        // Environment detection
        $environment = app()->environment();
        $this->info("Environment: {$environment}");

        if ($environment === 'local') {
            $testListId = config('mailchimp.test_list_id');
            if (!empty($testListId)) {
                $this->info("Target audience: TEST (ID: {$testListId})");
            } else {
                $realListId = config('mailchimp.list_id');
                $this->info("Target audience: PRODUCTION (ID: {$realListId})");
            }
        } else {
            $this->warn('Peringatan: MODE PRODUCTION - Akan mengupdate audience Mailchimp yang sebenarnya!');
            $realListId = config('mailchimp.list_id');
            $this->warn("Target audience: PRODUCTION (ID: {$realListId})");

            // Confirmation prompt in production if not forced
            if (!$this->option('force') && !$isDryRun) {
                $this->warn('Peringatan: Ini akan mengupdate AL_UMUR untuk SEMUA kontak di audience');
                $this->warn('Peringatan: Proses dapat memakan waktu 1-2 jam untuk 35,000 kontak');

                if (!$this->confirm('Are you ABSOLUTELY SURE you want to proceed?', false)) {
                    $this->error('Error: Annual sync dibatalkan untuk keamanan');
                    return 1;
                }
            }
        }

        // Check for mutex lock (prevent concurrent execution)
        if (Cache::has('annual_age_sync_lock')) {
            $this->error('Error: Annual sync sedang berjalan');
            $this->info('If this is an error, clear the lock: php artisan cache:clear');
            return 1;
        }

        $year = now()->year;
        $isResume = $this->option('resume');
        $limit = $this->option('limit');

        // Get or create progress record
        $progress = DB::table('age_sync_progress')->where('year', $year)->first();

        if ($isResume && !$progress) {
            $this->error('Error: Tidak ada sync yang belum selesai untuk tahun ' . $year);
            $this->info('Remove --resume flag to start a new sync');
            return 1;
        }

        if (!$isResume && $progress && $progress->status === 'completed') {
            $this->warn("Peringatan: Annual sync untuk {$year} sudah selesai");
            $this->info('Completed at: ' . $progress->completed_at);
            $this->info('Total processed: ' . $progress->processed);

            if (!$this->confirm('Run sync again anyway?', false)) {
                return 0;
            }

            // Reset progress
            DB::table('age_sync_progress')->where('year', $year)->delete();
            $progress = null;
        }

        // Query alumni with valid emails
        $this->info('Mengambil data alumni dengan email valid...');

        // Gunakan query builder aman (konsisten dengan BirthdaySyncMailchimp.php)
        // selectRaw dihindari untuk consistency & keamanan
        $query = Mahasiswa::whereNotNull('email')
            ->where('email', '!=', '')
            ->where('email', 'not like', '%@example.com')
            ->whereNotNull('tgl_lahir');

        // Apply limit if specified (for testing)
        $alumniCollection = null;
        if ($limit) {
            $query->limit((int)$limit);
            $this->warn("Peringatan: LIMIT - Hanya memproses {$limit} kontak pertama (mode testing)");
            $alumniCollection = $query->get();
            $totalContacts = $alumniCollection->count();
        } else {
            $totalContacts = $query->count();
        }
        $this->info("Ditemukan {$totalContacts} alumni dengan email valid");

        if ($totalContacts === 0) {
            $this->warn('No contacts to update');
            return 0;
        }

        // Dry-run simulation
        if ($isDryRun) {
            $this->line('');
            $this->info('=== DRY RUN SIMULATION ===');

            $sampleContacts = $query->clone()->limit(5)->get();
            $this->table(
                ['NIM', 'Name', 'Email', 'Age'],
                $sampleContacts->map(fn($a) => [
                    $a->nim,
                    $a->nama_lengkap,
                    $a->email,
                    Carbon::parse($a->tgl_lahir)->age . ' years',
                ])->toArray()
            );

            if ($totalContacts > 5) {
                $this->info("... and " . ($totalContacts - 5) . " more contacts");
            }

            $batchCount = ceil($totalContacts / 100);
            $estimatedTime = ($batchCount * 16) / 60; // 16s per batch

            $this->line('');
            $this->info("Akan mengupdate AL_UMUR untuk {$totalContacts} kontak");
            $this->info("Batch: {$batchCount} batch (100 kontak per batch)");
            $this->info("Estimasi waktu: " . round($estimatedTime, 1) . " menit");
            $this->info('Progress tracking: age_sync_progress table');
            $this->info('Resume capability: Ya (jika terinterupsi)');

            return 0;
        }

        // Real sync to Mailchimp
        $this->info('Memulai annual age update...');

        // Set mutex lock
        Cache::put('annual_age_sync_lock', true, 7200); // 2 hour lock

        try {
            $mailchimp = new MailchimpService();

            // Initialize or load progress
            if (!$progress) {
                $progressId = DB::table('age_sync_progress')->insertGetId([
                    'year' => $year,
                    'total_contacts' => $totalContacts,
                    'processed' => 0,
                    'failed' => 0,
                    'last_batch' => 0,
                    'status' => 'in_progress',
                    'started_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $progress = DB::table('age_sync_progress')->find($progressId);
            } else {
                // Resume from checkpoint
                $this->warn("Peringatan: Melanjutkan dari batch {$progress->last_batch}");
                $this->info("Already processed: {$progress->processed}/{$totalContacts}");

                DB::table('age_sync_progress')
                    ->where('year', $year)
                    ->update([
                        'status' => 'in_progress',
                        'updated_at' => now(),
                    ]);
            }

            // Process in batches
            $batchSize = 100;
            $batchNumber = 0;
            $processed = $progress->processed;
            $failed = $progress->failed;

            $this->line('');
            $bar = $this->output->createProgressBar($totalContacts);
            $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% %elapsed:6s%/%estimated:-6s% %memory:6s%');
            $bar->start();

            // Skip to resume point
            $bar->advance($processed);

            $processBatch = function ($alumni, $batchIdx) use (&$processed, &$failed, &$progress, $mailchimp, $year, $bar) {
                $batchNumber = $batchIdx;

                // Skip already processed batches (for resume)
                if ($batchNumber < $progress->last_batch) {
                    return true;
                }

                // Prepare batch data — hitung umur via Carbon (aman)
                $alumniWithAge = $alumni->map(function ($mhs) {
                    return [
                        'email' => $mhs->email,
                        'umur' => Carbon::parse($mhs->tgl_lahir)->age,
                        'nama_lengkap' => $mhs->nama_lengkap,
                        'nim' => $mhs->nim,
                    ];
                })->toArray();

                try {
                    // Call Mailchimp batch update
                    $result = $mailchimp->updateAgeBatch($alumniWithAge, $batchNumber);

                    // PENTING: Karena updateAgeBatch menggunakan batch asinkron (mengembalikan 0 sukses),
                    // kita asumsikan semua data dalam batch ini berhasil didaftarkan ke antrean Mailchimp.
                    $successCount = count($alumniWithAge);
                    $processed += $successCount;

                    // Update progress in database
                    DB::table('age_sync_progress')
                        ->where('year', $year)
                        ->update([
                            'processed' => $processed,
                            'failed' => $failed,
                            'last_batch' => $batchNumber,
                            'updated_at' => now(),
                        ]);

                    // Update progress bar secara akurat
                    $bar->advance($successCount);

                    // Rate limit: 11s delay (10 req/sec Mailchimp limit)
                    if ($batchNumber > 0) {
                        sleep(11);
                    }

                } catch (\Exception $e) {
                    Log::error("Annual sync batch {$batchNumber} failed", [
                        'error' => $e->getMessage(),
                        'batch' => $batchNumber,
                    ]);

                    $failed += count($alumniWithAge);

                    DB::table('age_sync_progress')
                        ->where('year', $year)
                        ->update([
                            'failed' => $failed,
                            'error_log' => $e->getMessage(),
                            'updated_at' => now(),
                        ]);
                }

                return true;
            };

            if ($limit && $alumniCollection) {
                // Gunakan collection chunk agar limit dipatuhi sepenuhnya
                $batchNumber = 0;
                foreach ($alumniCollection->chunk($batchSize) as $chunk) {
                    $processBatch($chunk, $batchNumber);
                    $batchNumber++;
                }
            } else {
                // Gunakan query chunk untuk database hemat memori (mode normal/unlimited)
                $query->chunk($batchSize, function ($alumni, $page) use ($processBatch) {
                    $processBatch($alumni, $page - 1);
                });
            }

            $bar->finish();
            $this->line('');
            $this->line('');

            // Mark as completed
            DB::table('age_sync_progress')
                ->where('year', $year)
                ->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                    'updated_at' => now(),
                ]);

            // Display results
            $this->info('=== ANNUAL SYNC RESULTS ===');
            $this->info("Berhasil diupdate: {$processed} kontak");

            if ($failed > 0) {
                $this->error("Gagal: {$failed} kontak");
            }

            $duration = $progress->started_at ? now()->diffInMinutes($progress->started_at) : 0;
            $this->info("Durasi: {$duration} menit");

            // Send admin notification
            $this->sendAdminNotification('success', [
                'year' => $year,
                'total' => $totalContacts,
                'processed' => $processed,
                'failed' => $failed,
                'duration' => $duration,
                'started_at' => $progress->started_at,
                'completed_at' => now(),
            ]);

            // Release lock
            Cache::forget('annual_age_sync_lock');

            if ($failed > 0) {
                $this->error('Sync selesai dengan error');
                return 1;
            }

            $this->info('Annual age sync berhasil diselesaikan!');
            return 0;

        } catch (\Exception $e) {
            $errorMsg = $e->getMessage();
            $this->error("Annual sync gagal: {$errorMsg}");

            // Mark as failed
            DB::table('age_sync_progress')
                ->where('year', $year)
                ->update([
                    'status' => 'failed',
                    'error_log' => $errorMsg,
                    'updated_at' => now(),
                ]);

            // Send failure notification
            $this->sendAdminNotification('failure', [
                'year' => $year,
                'error' => $errorMsg,
            ]);

            // Release lock
            Cache::forget('annual_age_sync_lock');

            Log::error('Annual age sync exception', [
                'error' => $errorMsg,
                'trace' => $e->getTraceAsString(),
            ]);

            return 1;
        }
    }

    /**
     * Send admin notification email
     */
    protected function sendAdminNotification(string $type, array $data)
    {
        // Check if notifications are enabled
        if (!config('birthday.notify_admin', false)) {
            return;
        }

        $adminEmail = config('birthday.admin_email');

        if (empty($adminEmail)) {
            Log::warning('Annual sync: Admin email not configured for notifications');
            return;
        }

        try {
            if ($type === 'success') {
                $subject = '[Alumni System] Annual Age Sync Completed';
                $message = "Hi Admin,\n\n";
                $message .= "The annual age synchronization for {$data['year']} has completed successfully.\n\n";
                $message .= "Summary:\n";
                $message .= "- Total Contacts: {$data['total']}\n";
                $message .= "- Successfully Updated: {$data['processed']}\n";
                $message .= "- Failed: {$data['failed']}\n";
                $message .= "- Duration: {$data['duration']} minutes\n";
                $message .= "- Started: {$data['started_at']}\n";
                $message .= "- Completed: {$data['completed_at']}\n\n";
                $message .= "Next Steps:\n";
                $message .= "- Review failed contacts (if any) in dashboard\n";
                $message .= "- Birthday emails will use updated ages throughout {$data['year']}\n\n";
                $message .= "Dashboard: " . url('/admin/birthday') . "\n\n";
                $message .= "---\n";
                $message .= "Automated Email from Alumni System\n";
            } else {
                $subject = '[Alumni System] Annual Age Sync FAILED';
                $message = "Hi Admin,\n\n";
                $message .= "The annual age synchronization for {$data['year']} has FAILED.\n\n";
                $message .= "Error: {$data['error']}\n\n";
                $message .= "Action Required:\n";
                $message .= "- Check server logs for details\n";
                $message .= "- Retry with: php artisan age:update-annual --resume\n\n";
                $message .= "Dashboard: " . url('/admin/birthday') . "\n\n";
                $message .= "---\n";
                $message .= "Automated Email from Alumni System\n";
            }

            Mail::raw($message, function ($mail) use ($adminEmail, $subject) {
                $mail->to($adminEmail)
                    ->subject($subject);
            });

            Log::info("Annual sync notification sent to {$adminEmail}");

        } catch (\Exception $e) {
            Log::error('Failed to send annual sync notification', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
