<?php

namespace App\Console\Commands;

use App\Services\MailchimpService;
use Illuminate\Console\Command;

class AuditMailchimpInvalid extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mailchimp:audit-invalid {--count=1000 : Jumlah member yang di-fetch per request}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scan member Mailchimp via API, identifikasi email dengan TLD invalid dan anomali tahun angkatan';

    /**
     * List TLD valid untuk penyaringan
     */
    protected array $validTlds = [
        'com', 'net', 'org', 'edu', 'gov', 'mil', 'info', 'biz', 'io', 'co', 'me', 'tv', 'cc', 'fm', 'us', 'uk', 'ca', 'de', 'fr', 'jp', 'au', 'sg', 'my', 'id', 'co.id', 'ac.id', 'go.id', 'mil.id', 'sch.id', 'or.id', 'web.id', 'my.id', 'net.id', 'art.id', 'co.uk', 'co.jp', 'co.nz', 'co.za', 'cn', 'tw', 'hk', 'th', 'ph', 'vn', 'in', 'nl', 'ch'
    ];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai audit data Mailchimp...');

        try {
            $mcService = new MailchimpService();
            $mc = $mcService->getMailChimp();
            $listId = $mcService->getListId();

            $batchSize = (int) $this->option('count');
            $offset = 0;
            $totalProcessed = 0;

            $invalidEmails = [];
            $anomalyYears = [];

            // Buat header CSV
            $invalidCsvPath = storage_path('app/mailchimp_audit_invalid.csv');
            $tahunCsvPath = storage_path('app/mailchimp_audit_invalid_tahun.csv');

            $invalidFile = fopen($invalidCsvPath, 'w');
            $tahunFile = fopen($tahunCsvPath, 'w');

            // Tulis header
            fputcsv($invalidFile, ['Email', 'Mailchimp ID', 'Status', 'Tags']);
            fputcsv($tahunFile, ['Email', 'Mailchimp ID', 'Alumni Angkatan', 'Tags']);

            $this->info("Mengambil data member dari Mailchimp Audience (List ID: {$listId})...");

            do {
                $response = $mc->get("lists/{$listId}/members", [
                    'count' => $batchSize,
                    'offset' => $offset,
                    'status' => 'subscribed',
                    'fields' => 'members.id,members.email_address,members.merge_fields,members.status,members.tags,total_items',
                ]);

                if (!$mc->success()) {
                    $error = $mc->getLastError();
                    $this->error("Gagal mengambil data member pada offset {$offset}: {$error}");
                    fclose($invalidFile);
                    fclose($tahunFile);
                    return 1;
                }

                $members = $response['members'] ?? [];
                $totalItems = $response['total_items'] ?? 0;

                if (count($members) === 0) {
                    break;
                }

                foreach ($members as $member) {
                    $email = $member['email_address'];
                    $id = $member['id'];
                    $status = $member['status'] ?? 'unknown';
                    $mergeFields = $member['merge_fields'] ?? [];
                    $tagsList = array_map(fn($t) => $t['name'], $member['tags'] ?? []);
                    $tagsStr = implode(', ', $tagsList);

                    // 1. Validasi TLD Email
                    if (!$this->isValidTld($email)) {
                        fputcsv($invalidFile, [$email, $id, $status, $tagsStr]);
                        $invalidEmails[] = $email;
                    }

                    // 2. Cek anomali tahun angkatan (AL_ANGK)
                    $angkatan = $mergeFields['AL_ANGK'] ?? '';
                    if ($this->isAnomalyYear($angkatan)) {
                        fputcsv($tahunFile, [$email, $id, $angkatan, $tagsStr]);
                        $anomalyYears[] = [
                            'email' => $email,
                            'angkatan' => $angkatan
                        ];
                    }
                }

                $totalProcessed += count($members);
                $this->comment("Telah memproses {$totalProcessed}/{$totalItems} member...");
                
                $offset += $batchSize;

                // Stop if no more members in this batch or reached total
                if (count($members) < $batchSize || $totalProcessed >= $totalItems) {
                    break;
                }

            } while (true);

            fclose($invalidFile);
            fclose($tahunFile);

            $this->newLine();
            $this->info("=== HASIL AUDIT SELESAI ===");
            $this->table(
                ['Metrik', 'Jumlah'],
                [
                    ['Total Member Diproses', $totalProcessed],
                    ['Email dengan TLD Invalid', count($invalidEmails)],
                    ['Anomali Tahun Angkatan', count($anomalyYears)],
                ]
            );

            $this->info("File laporan invalid email disimpan di: {$invalidCsvPath}");
            $this->info("File laporan anomali tahun disimpan di: {$tahunCsvPath}");

            // Tampilkan beberapa sampel jika ada
            if (count($invalidEmails) > 0) {
                $this->newLine();
                $this->warn("Sampel Email TLD Invalid (max 5):");
                foreach (array_slice($invalidEmails, 0, 5) as $sample) {
                    $this->line(" - {$sample}");
                }
            }

            if (count($anomalyYears) > 0) {
                $this->newLine();
                $this->warn("Sampel Anomali Tahun Angkatan (max 5):");
                foreach (array_slice($anomalyYears, 0, 5) as $sample) {
                    $this->line(" - {$sample['email']}: {$sample['angkatan']}");
                }
            }

        } catch (\Throwable $e) {
            $this->error("Terjadi kesalahan: " . $e->getMessage());
            return 1;
        }

        return 0;
    }

    /**
     * Cek apakah email memiliki TLD yang terdaftar di allowlist
     */
    protected function isValidTld(string $email): bool
    {
        $email = strtolower(trim($email));
        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return false;
        }

        $domain = $parts[1];
        
        foreach ($this->validTlds as $tld) {
            if (str_ends_with($domain, '.' . $tld)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Cek apakah format tahun angkatan berformat XXXX/YYYY (misal: 2009/2010)
     */
    protected function isAnomalyYear($year): bool
    {
        if (empty($year)) {
            return false;
        }
        $year = trim((string)$year);
        return (bool) preg_match('/^\d{4}\/\d{4}$/', $year);
    }
}
