<?php

namespace App\Console\Commands;

use App\Services\MailchimpService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BirthdaySendMailchimp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'birthday:send-mailchimp
                            {--dry-run : Simulate send without making real API calls}
                            {--force : Skip confirmation prompts in production}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send birthday campaign to tagged alumni via Mailchimp';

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
            $this->warn('Peringatan: MODE PRODUCTION - Mengirim ke audience Mailchimp yang sebenarnya!');
            $realListId = config('mailchimp.list_id');
            $this->warn("Target audience: PRODUCTION (ID: {$realListId})");

            // Confirmation prompt in production if not forced
            if (!$this->option('force') && !$isDryRun) {
                if (!$this->confirm('Are you ABSOLUTELY SURE you want to send to production audience?', false)) {
                    $this->error('Error: Pengiriman dibatalkan untuk keamanan');
                    return 1;
                }
            }
        }

        // Get template from database
        $template = DB::table('birthday_template')->first();

        if (!$template) {
            $this->error('Error: Birthday template tidak ditemukan di database');
            return 1;
        }

        if (empty($template->judul) || empty($template->konten)) {
            $this->error('Error: Birthday template tidak lengkap (subject atau content kosong)');
            return 1;
        }

        // Prepare tag
        $tag = 'al-bday-' . now()->format('Y-m-d');
        $this->info("Tag: {$tag}");
        $this->info("Subject: {$template->judul}");

        // Convert custom variables to Mailchimp merge tags
        $subject = $this->convertToMergeTags($template->judul);
        $htmlContent = $this->convertToMergeTags($template->konten);

        // Dry-run simulation
        if ($isDryRun) {
            $this->line('');
            $this->info('=== DRY RUN SIMULATION ===');
            $this->info('Subject (converted): ' . $subject);
            $this->line('');
            $this->info('Content preview (first 200 chars):');
            $this->line(substr(strip_tags($htmlContent), 0, 200) . '...');
            $this->line('');
            $this->info("Akan membuat campaign yang menargetkan tag '{$tag}'");
            $this->info('Akan mengirim ke semua kontak dengan tag ini');
            $this->info('Mailchimp akan mempersonalisasi menggunakan merge tags: *|AL_NAMA|*, *|AL_UMUR|*, *|AL_NIM|*');

            // Log dry-run
            DB::table('birthday_mailchimp_log')->insert([
                'type' => 'send',
                'campaign_id' => null,
                'recipient_count' => 0,
                'error_message' => 'DRY RUN: Would send campaign to tag ' . $tag,
                'created_at' => now(),
            ]);

            return 0;
        }

        // Kirim campaign ke Mailchimp
        $this->info('Membuat dan mengirim Mailchimp campaign...');

        try {
            $mailchimp = new MailchimpService();

            // Campaign akan dikirim hanya ke contacts dengan tag birthday (bukan semua audience)
            $result = $mailchimp->sendBirthdayCampaign($subject, $htmlContent, $tag);

            // Display results
            $this->line('');
            $this->info('=== SEND RESULTS ===');

            if ($result['success']) {
                $this->info("Campaign berhasil dikirim!");
                $this->info("Campaign ID: {$result['campaign_id']}");
                $this->info("Recipients: {$result['recipient_count']} contacts");

                // Log to database
                DB::table('birthday_mailchimp_log')->insert([
                    'type' => 'send',
                    'campaign_id' => $result['campaign_id'],
                    'recipient_count' => $result['recipient_count'],
                    'error_message' => null,
                    'created_at' => now(),
                ]);

                // Update config
                DB::table('birthday_mailchimp_config')->update([
                    'last_send_at' => now(),
                    'last_send_count' => $result['recipient_count'],
                    'last_campaign_id' => $result['campaign_id'],
                    'updated_at' => now(),
                ]);

                // Optional: Send admin notification
                if (config('birthday.notify_admin', false)) {
                    $this->notifyAdmin($result);
                }

                return 0;

            } else {
                $this->error("Campaign gagal: {$result['message']}");

                // Log error
                DB::table('birthday_mailchimp_log')->insert([
                    'type' => 'send',
                    'campaign_id' => $result['campaign_id'],
                    'recipient_count' => 0,
                    'error_message' => $result['message'],
                    'created_at' => now(),
                ]);

                Log::error('Birthday Mailchimp campaign failed', $result);

                return 1;
            }

        } catch (\Exception $e) {
            $errorMsg = $e->getMessage();
            $this->error("Campaign gagal: {$errorMsg}");

            // Log error
            DB::table('birthday_mailchimp_log')->insert([
                'type' => 'send',
                'campaign_id' => null,
                'recipient_count' => 0,
                'error_message' => $errorMsg,
                'created_at' => now(),
            ]);

            Log::error('Birthday Mailchimp campaign exception', [
                'error' => $errorMsg,
                'trace' => $e->getTraceAsString(),
            ]);

            return 1;
        }
    }

    /**
     * Convert custom variables to Mailchimp merge tags
     *
     * @param string $text
     * @return string
     */
    private function convertToMergeTags(string $text): string
    {
        $replacements = [
            '+nama_lengkap+' => '*|AL_NAMA|*',
            '+umur+' => '*|AL_UMUR|*',
            '+nim+' => '*|AL_NIM|*',
        ];

        return str_replace(
            array_keys($replacements),
            array_values($replacements),
            $text
        );
    }

    /**
     * Send admin notification (optional)
     *
     * @param array $result
     * @return void
     */
    private function notifyAdmin(array $result): void
    {
        $adminEmail = config('birthday.admin_email');

        if (empty($adminEmail)) {
            return;
        }

        try {
            \Illuminate\Support\Facades\Mail::raw(
                "Birthday campaign sent successfully!\n\n" .
                "Campaign ID: {$result['campaign_id']}\n" .
                "Recipients: {$result['recipient_count']} alumni\n" .
                "Date: " . now()->format('Y-m-d H:i:s'),
                function ($message) use ($adminEmail) {
                    $message->to($adminEmail)
                        ->subject('[Alumni System] Birthday Campaign Sent');
                }
            );

            $this->info('Notifikasi admin terkirim ke ' . $adminEmail);
        } catch (\Exception $e) {
            Log::warning('Failed to send admin notification: ' . $e->getMessage());
        }
    }
}
