<?php

namespace App\Console\Commands;

use App\Services\MailchimpService;
use Illuminate\Console\Command;

class FixMailchimpYears extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mailchimp:fix-tahun 
                            {--confirm : Jalankan perbaikan secara nyata}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Perbaiki anomali tahun angkatan (AL_ANGK) di Mailchimp berdasarkan berkas CSV hasil audit';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $confirm = $this->option('confirm');
        $csvPath = storage_path('app/mailchimp_audit_invalid_tahun.csv');

        if (!file_exists($csvPath)) {
            $this->error("Berkas CSV audit tahun tidak ditemukan di: {$csvPath}");
            $this->error("Jalankan `php artisan mailchimp:audit-invalid` terlebih dahulu.");
            return 1;
        }

        $this->info('Memulai perbaikan anomali tahun angkatan di Mailchimp...');
        if (!$confirm) {
            $this->warn('Menjalankan dalam MODE DRY-RUN (Simulasi). Tidak ada data nyata yang diubah.');
            $this->info('Gunakan flag --confirm untuk mengeksekusi secara nyata (e.g. php artisan mailchimp:fix-tahun --confirm)');
        } else {
            $this->warn('PERINGATAN: Menjalankan dalam MODE EKSEKUSI NYATA. Data angkatan di Mailchimp akan diperbarui.');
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
            $skippedCount = 0;

            $logPath = storage_path('app/mailchimp_year_fix_log.txt');
            $logFile = fopen($logPath, 'a');
            fwrite($logFile, "\n=== YEAR FIX RUN: " . now()->toDateTimeString() . " (Confirm: " . ($confirm ? 'YES' : 'NO') . ") ===\n");

            while (($row = fgetcsv($file)) !== false) {
                if (count($row) < 3) {
                    continue;
                }

                $email = $row[0];
                $mailchimpId = $row[1];
                $rawYear = $row[2];
                $processed++;

                $subscriberHash = md5(strtolower(trim($email)));

                // Normalisasi tahun
                $cleanYear = $rawYear;
                if (str_contains($cleanYear, '/')) {
                    $cleanYear = explode('/', $cleanYear)[0];
                }
                $cleanYear = trim((string)$cleanYear);

                if (empty($cleanYear) || $cleanYear === $rawYear) {
                    $skippedCount++;
                    $this->comment("{$email}: Skip, tahun sudah sesuai ({$rawYear})");
                    continue;
                }

                if (!$confirm) {
                    // Dry run
                    $this->info("[DRY-RUN] Akan memperbarui: {$email} (Tahun: {$rawYear} -> {$cleanYear})");
                    fwrite($logFile, "[DRY-RUN] Will update: {$email} ({$rawYear} -> {$cleanYear})\n");
                    $successCount++;
                } else {
                    // Real API execution - PATCH
                    $mc->patch("lists/{$listId}/members/{$subscriberHash}", [
                        'merge_fields' => [
                            'AL_ANGK' => $cleanYear
                        ]
                    ]);

                    if ($mc->success()) {
                        $successCount++;
                        $this->info("[SUCCESS] Berhasil memperbarui: {$email} ({$rawYear} -> {$cleanYear})");
                        fwrite($logFile, "[SUCCESS] Updated: {$email} ({$rawYear} -> {$cleanYear})\n");
                    } else {
                        $errorCount++;
                        $errorMsg = $mc->getLastError();
                        $this->error("[ERROR] Gagal memperbarui {$email}: {$errorMsg}");
                        fwrite($logFile, "[ERROR] Failed to update {$email}: {$errorMsg}\n");
                    }

                    // Jeda 300ms untuk membatasi beban rate limit API Mailchimp
                    usleep(300000);
                }
            }

            fclose($file);
            fclose($logFile);

            $this->newLine();
            $this->info("=== PROSES PERBAIKAN SELESAI ===");
            $this->table(
                ['Metrik', 'Jumlah'],
                [
                    ['Total Email Diproses dari CSV', $processed],
                    ['Perbaikan Berhasil' . (!$confirm ? ' (Simulasi)' : ''), $successCount],
                    ['Error/Gagal', $errorCount],
                    ['Dilewati (Skip)', $skippedCount],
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
