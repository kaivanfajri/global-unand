<?php

namespace App\Console\Commands;

use App\Services\MailchimpService;
use Illuminate\Console\Command;

class CleanupMailchimpInvalid extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mailchimp:cleanup-invalid 
                            {--confirm : Jalankan pengarsipan secara nyata}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Arsipkan email invalid di Mailchimp berdasarkan berkas CSV hasil audit';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $confirm = $this->option('confirm');
        $csvPath = storage_path('app/mailchimp_audit_invalid.csv');

        if (!file_exists($csvPath)) {
            $this->error("Berkas CSV audit tidak ditemukan di: {$csvPath}");
            $this->error("Jalankan `php artisan mailchimp:audit-invalid` terlebih dahulu.");
            return 1;
        }

        $this->info('Memulai pembersihan data invalid di Mailchimp...');
        if (!$confirm) {
            $this->warn('Menjalankan dalam MODE DRY-RUN (Simulasi). Tidak ada data nyata yang diubah.');
            $this->info('Gunakan flag --confirm untuk mengeksekusi secara nyata (e.g. php artisan mailchimp:cleanup-invalid --confirm)');
        } else {
            $this->warn('PERINGATAN: Menjalankan dalam MODE EKSEKUSI NYATA. Kontak akan diarsipkan.');
            if (!$this->confirm('Apakah Anda yakin ingin melanjutkan?', false)) {
                $this->error('Tindakan dibatalkan.');
                return 0;
            }
        }

        try {
            $mcService = new MailchimpService();
            $mc = $mcService->getMailChimp();
            $listId = $mcService->getListId();

            $file = fopen($csvPath, 'r');
            // Lewati baris header
            $header = fgetcsv($file);

            $processed = 0;
            $successCount = 0;
            $errorCount = 0;
            $notFoundCount = 0;

            $logPath = storage_path('app/mailchimp_cleanup_log.txt');
            $logFile = fopen($logPath, 'a');
            fwrite($logFile, "\n=== CLEANUP RUN: " . now()->toDateTimeString() . " (Confirm: " . ($confirm ? 'YES' : 'NO') . ") ===\n");

            while (($row = fgetcsv($file)) !== false) {
                if (count($row) < 2) {
                    continue;
                }

                $email = $row[0];
                $mailchimpId = $row[1];
                $processed++;

                $subscriberHash = md5(strtolower(trim($email)));

                // 1. Cek status di Mailchimp terlebih dahulu
                $member = $mc->get("lists/{$listId}/members/{$subscriberHash}", [
                    'fields' => 'id,status,email_address'
                ]);

                if (!$mc->success()) {
                    $notFoundCount++;
                    $msg = "{$email}: Tidak ditemukan di Mailchimp Audience.";
                    $this->comment($msg);
                    fwrite($logFile, "[NOT FOUND] {$msg}\n");
                    continue;
                }

                $status = $member['status'] ?? 'unknown';

                if ($status === 'archived') {
                    $this->comment("{$email}: Sudah berstatus archived sebelumnya.");
                    fwrite($logFile, "[ALREADY ARCHIVED] {$email}\n");
                    continue;
                }

                if (!$confirm) {
                    // Dry run
                    $this->info("[DRY-RUN] Akan mengarsipkan: {$email} (Status saat ini: {$status})");
                    fwrite($logFile, "[DRY-RUN] Will archive: {$email} (Status: {$status})\n");
                    $successCount++;
                } else {
                    // Real API execution - DELETE (mengarsipkan kontak di Mailchimp v3)
                    $mc->delete("lists/{$listId}/members/{$subscriberHash}");

                    if ($mc->success()) {
                        $successCount++;
                        $this->info("[SUCCESS] Berhasil mengarsipkan: {$email}");
                        fwrite($logFile, "[SUCCESS] Archived: {$email}\n");
                    } else {
                        $errorCount++;
                        $errorMsg = $mc->getLastError();
                        $this->error("[ERROR] Gagal mengarsipkan {$email}: {$errorMsg}");
                        fwrite($logFile, "[ERROR] Failed to archive {$email}: {$errorMsg}\n");
                    }

                    // Jeda 300ms untuk membatasi beban rate limit API Mailchimp
                    usleep(300000);
                }
            }

            fclose($file);
            fclose($logFile);

            $this->newLine();
            $this->info("=== PROSES CLEANUP SELESAI ===");
            $this->table(
                ['Metrik', 'Jumlah'],
                [
                    ['Total Email Diproses dari CSV', $processed],
                    ['Pengarsipan Berhasil' . (!$confirm ? ' (Simulasi)' : ''), $successCount],
                    ['Error/Gagal', $errorCount],
                    ['Tidak Ditemukan/Sudah Bersih', $notFoundCount],
                ]
            );

            $this->info("Catatan log lengkap disimpan di: {$logPath}");

        } catch (\Throwable $e) {
            $this->error("Terjadi kesalahan: " . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
