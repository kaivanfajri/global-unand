<?php

namespace App\Services;

use DrewM\MailChimp\MailChimp;
use Illuminate\Support\Facades\Log;

class MailchimpService
{
    protected MailChimp $mc;
    protected string $listId;

    public function __construct()
    {
        $apiKey = config('mailchimp.api_key');

        if (empty($apiKey)) {
            throw new \RuntimeException('Mailchimp API key belum dikonfigurasi. Silakan isi MAILCHIMP_API_KEY di file .env');
        }

        $this->mc = new MailChimp($apiKey);

        // Pilih audience berdasarkan environment (test untuk development, production untuk live)
        $isLocal = app()->environment('local');
        $testListId = config('mailchimp.test_list_id');

        if ($isLocal && !empty($testListId)) {
            $this->listId = $testListId;
            Log::info('Mailchimp: Using TEST audience', ['list_id' => $testListId]);
        } else {
            $this->listId = config('mailchimp.list_id');
            if ($isLocal) {
                Log::info('Mailchimp: Using production audience in local environment (TEST_LIST_ID not set)', ['list_id' => $this->listId]);
            }
        }

        if (empty($this->listId)) {
            throw new \RuntimeException('Mailchimp List/Audience ID belum dikonfigurasi. Silakan isi MAILCHIMP_LIST_ID di file .env');
        }
    }

    /**
     * Get DrewM\MailChimp instance
     */
    public function getMailChimp(): MailChimp
    {
        return $this->mc;
    }

    /**
     * Get Mailchimp List ID
     */
    public function getListId(): string
    {
        return $this->listId;
    }

    /**
     * Cek koneksi ke Mailchimp API
     */
    public function ping(): array
    {
        $result = $this->mc->get('/ping');
        if ($this->mc->success()) {
            return ['success' => true, 'message' => $result['health_status'] ?? 'OK'];
        }
        return ['success' => false, 'message' => $this->mc->getLastError()];
    }

    /**
     * Sync alumni ke Mailchimp audience dengan limit
     *
     * @param array $alumniList Array of alumni data
     * @param int $limit Maximum contacts to sync (0 = unlimited)
     * @param bool $includeBirthdayFields Include birthday-specific fields (UMUR)
     * @param string|null $tag Optional tag to apply to contacts
     * @param bool $dryRun Run in dry-run mode (no API calls)
     * @return array ['synced' => int, 'errors' => array, 'skipped' => int]
     */
    public function syncAlumni(array $alumniList, int $limit = 0, bool $includeBirthdayFields = false, ?string $tag = null, bool $dryRun = false): array
    {
        $synced = 0;
        $errors = [];
        $skipped = 0;
        $processed = 0;

        foreach ($alumniList as $mhs) {
            // Enforce limit
            if ($limit > 0 && $processed >= $limit) {
                $skipped = count($alumniList) - $processed;
                break;
            }

            $email = strtolower(trim($mhs['email'] ?? ''));

            if (empty($email)
                || !filter_var($email, FILTER_VALIDATE_EMAIL)
                || str_ends_with($email, '@example.com')
                || !$this->isValidTld($email)) {
                continue;
            }

            $subscriberHash = md5($email);

            // Normalisasi tahun masuk (misal "2009/2010" -> "2009")
            $tahunMasuk = $mhs['tahun_masuk'] ?? '';
            if (str_contains($tahunMasuk, '/')) {
                $tahunMasuk = explode('/', $tahunMasuk)[0];
            }
            $tahunMasuk = trim((string) $tahunMasuk);

            // Base merge fields (Kelompok B)
            $mergeFields = [
                'AL_NAMA'  => $mhs['nama_lengkap'] ?? '',
                'AL_NIM'   => $mhs['nim'] ?? '',
                'AL_FAK'   => $mhs['fakultas'] ?? '',
                'AL_ANGK'  => $tahunMasuk,
            ];

            // Tambahkan Kelompok A (Legacy/Umum) jika datanya ada di database
            if (isset($mhs['nama_lengkap']) && $mhs['nama_lengkap'] !== '') {
                $mergeFields['FULLNAME'] = $mhs['nama_lengkap'];
            }
            if (isset($mhs['nim']) && $mhs['nim'] !== '') {
                $mergeFields['NIM'] = $mhs['nim'];
            }
            if (isset($mhs['fakultas']) && $mhs['fakultas'] !== '') {
                $mergeFields['FAKULTAS'] = $mhs['fakultas'];
            }
            if ($tahunMasuk !== '') {
                $mergeFields['TAHUNMASUK'] = $tahunMasuk;
            }
            if (isset($mhs['program_studi']) && $mhs['program_studi'] !== '') {
                $mergeFields['PRODI'] = $mhs['program_studi'];
            }

            // Add birthday-specific fields if requested
            if ($includeBirthdayFields && isset($mhs['umur'])) {
                $mergeFields['AL_UMUR'] = (string) $mhs['umur'];
            }

            $payload = [
                'email_address' => $email,
                'status_if_new' => 'subscribed',
                'merge_fields'  => $mergeFields,
            ];

            // Uji coba (Dry Run)
            if ($dryRun) {
                if (app()->runningInConsole()) {
                    echo "\n[DRY-RUN] Syncing {$email}:\n";
                    echo "  Payload: " . json_encode($payload, JSON_PRETTY_PRINT) . "\n";
                }
                $synced++;
                $processed++;
                continue;
            }

            $result = $this->mc->put("lists/{$this->listId}/members/{$subscriberHash}", $payload);

            $processed++;

            if ($this->mc->success()) {
                $synced++;

                // Tambahkan tag jika diminta
                if (!empty($tag)) {
                    $tagResult = $this->mc->post("lists/{$this->listId}/members/{$subscriberHash}/tags", [
                        'tags' => [
                            ['name' => $tag, 'status' => 'active']
                        ]
                    ]);

                    if (!$this->mc->success()) {
                        Log::warning("Failed to add tag '{$tag}' for {$email}: " . $this->mc->getLastError());
                    }
                }
            } else {
                $errorMsg = $this->mc->getLastError();

                $lastResponse = $this->mc->getLastResponse();
                $detailError = $errorMsg;

                if (isset($lastResponse['errors']) && is_array($lastResponse['errors'])) {
                    $fieldErrors = [];
                    foreach ($lastResponse['errors'] as $err) {
                        $field = $err['field'] ?? 'unknown';
                        $message = $err['message'] ?? 'Unknown error';
                        $fieldErrors[] = "{$field}: {$message}";
                    }
                    if (!empty($fieldErrors)) {
                        $detailError = $errorMsg . ' (' . implode(', ', $fieldErrors) . ')';
                    }
                }

                $errors[] = "{$email}: {$detailError}";
                Log::warning("Mailchimp sync error for {$email}: {$detailError}", [
                    'response' => $lastResponse
                ]);

                // Stop jika error karena limit plan tercapai
                if (stripos($errorMsg, 'compliance') !== false || stripos($errorMsg, 'limit') !== false) {
                    $skipped = count($alumniList) - $processed;
                    break;
                }
            }
        }

        return [
            'synced'  => $synced,
            'errors'  => $errors,
            'skipped' => $skipped,
            'total'   => count($alumniList),
        ];
    }

    /**
     * Update UMUR field untuk contacts secara batch (annual sync)
     *
     * Menggunakan Mailchimp Batch Operations API untuk update 100 contacts sekaligus.
     *
     * @param array $alumniList Array alumni dengan email dan umur
     * @param int $batchNumber Nomor batch untuk tracking
     * @return array ['success' => int, 'failed' => int, 'batch_id' => string]
     */
    public function updateAgeBatch(array $alumniList, int $batchNumber): array
    {
        $operations = [];

        foreach ($alumniList as $alumni) {
            $email = strtolower(trim($alumni['email']));
            $subscriberHash = md5($email);

            $operations[] = [
                'method' => 'PATCH',
                'path' => "/lists/{$this->listId}/members/{$subscriberHash}",
                'body' => json_encode([
                    'merge_fields' => [
                        'AL_UMUR' => (string) $alumni['umur'],
                    ],
                ]),
            ];
        }

        $response = $this->mc->post('batches', [
            'operations' => $operations,
        ]);

        if (!$this->mc->success()) {
            $error = $this->mc->getLastError();
            Log::error("Mailchimp batch submission failed: {$error}");
            throw new \RuntimeException("Batch submission failed: {$error}");
        }

        $batchId = $response['id'] ?? null;

        if (empty($batchId)) {
            throw new \RuntimeException("Batch ID not returned from Mailchimp");
        }

        Log::info("Mailchimp batch {$batchId} submitted for batch number {$batchNumber}");

        // Langsung kembalikan batch_id — jangan tunggu di sini.
        // Polling status sebaiknya dilakukan via Artisan command atau cron job terpisah.
        // sleep() di dalam HTTP request / Queue job menyebabkan worker process terkunci.
        return [
            'success'  => 0,
            'failed'   => 0,
            'batch_id' => $batchId,
            'pending'  => true, // Tandai bahwa batch masih berjalan di Mailchimp
        ];
    }

    /**
     * Kirim test email ke satu alamat email tertentu
     * Menggunakan Mailchimp Transactional atau langsung subscribe + campaign test
     *
     * @param string $testEmail Email tujuan test
     * @param string $subject Subject email
     * @param string $htmlContent Konten HTML
     * @return array ['success' => bool, 'message' => string]
     */
    public function sendTestEmail(string $testEmail, string $subject, string $htmlContent): array
    {
        // 1. Pastikan test email terdaftar di audience
        $subscriberHash = md5(strtolower($testEmail));

        $this->mc->put("lists/{$this->listId}/members/{$subscriberHash}", [
            'email_address' => $testEmail,
            'status_if_new' => 'subscribed',
            'merge_fields'  => [
                'AL_NAMA' => 'Test User',
            ],
        ]);

        if (!$this->mc->success()) {
            return [
                'success' => false,
                'message' => 'Gagal mendaftarkan email test ke audience: ' . $this->mc->getLastError(),
            ];
        }

        // 2. Buat campaign
        $campaign = $this->mc->post('campaigns', [
            'type'       => 'regular',
            'recipients' => [
                'list_id'      => $this->listId,
                'segment_opts' => [
                    'match'      => 'all',
                    'conditions' => [[
                        'condition_type' => 'EmailAddress',
                        'field'          => 'EMAIL',
                        'op'             => 'is',
                        'value'          => $testEmail,
                    ]],
                ],
            ],
            'settings' => [
                'subject_line' => "[TEST] {$subject}",
                'from_name'    => config('mailchimp.from_name', config('app.name', 'Alumni')),
                'reply_to'     => config('mailchimp.from_address', config('mail.from.address', 'noreply@example.com')),
            ],
        ]);

        if (!$this->mc->success()) {
            return [
                'success' => false,
                'message' => 'Gagal membuat campaign test: ' . $this->mc->getLastError(),
            ];
        }

        $campaignId = $campaign['id'];

        // 3. Set konten
        $this->mc->put("campaigns/{$campaignId}/content", [
            'html' => $this->wrapHtmlContent("[TEST] {$subject}", $htmlContent),
        ]);

        if (!$this->mc->success()) {
            $this->mc->delete("campaigns/{$campaignId}");
            return [
                'success' => false,
                'message' => 'Gagal mengatur konten: ' . $this->mc->getLastError(),
            ];
        }

        // 4. Kirim
        $this->mc->post("campaigns/{$campaignId}/actions/send");

        if (!$this->mc->success()) {
            return [
                'success' => false,
                'message' => 'Gagal mengirim test: ' . $this->mc->getLastError(),
            ];
        }

        return [
            'success' => true,
            'message' => "Test email berhasil dikirim ke {$testEmail}!",
        ];
    }

    /**
     * Buat dan kirim campaign
     *
     * @param string $subject Subject email
     * @param string $htmlContent Konten HTML
     * @param string|null $fromName Nama pengirim (default: APP_NAME)
     * @param array|null $segmentOptions Opsi segmentasi Mailchimp
     * @return array ['success' => bool, 'message' => string, 'campaign_id' => string|null]
     */
    public function sendCampaign(string $subject, string $htmlContent, ?string $fromName = null, ?array $segmentOptions = null): array
    {
        // 1. Buat campaign
        $recipientConfig = [
            'list_id' => $this->listId,
        ];

        if ($segmentOptions) {
            $recipientConfig['segment_opts'] = $segmentOptions;
        }

        $campaignData = [
            'type'       => 'regular',
            'recipients' => $recipientConfig,
            'settings'   => [
                'subject_line' => $subject,
                'from_name'    => $fromName ?? config('mailchimp.from_name', config('app.name', 'Alumni')),
                'reply_to'     => config('mailchimp.from_address', config('mail.from.address', 'noreply@example.com')),
            ],
        ];

        // Buat campaign
        $campaign = $this->mc->post('campaigns', $campaignData);

        if (!$this->mc->success()) {
            \Illuminate\Support\Facades\Log::error('Mailchimp Campaign Error:', ['error' => $this->mc->getLastError(), 'response' => $this->mc->getLastResponse()]);
            return [
                'success'     => false,
                'message'     => 'Gagal membuat campaign: ' . $this->mc->getLastError(),
                'campaign_id' => null,
            ];
        }

        $campaignId = $campaign['id'];
        $recipientCount = $campaign['recipients']['recipient_count'] ?? 0;

        // 2. Set konten HTML
        $this->mc->put("campaigns/{$campaignId}/content", [
            'html' => $this->wrapHtmlContent($subject, $htmlContent),
        ]);

        if (!$this->mc->success()) {
            $this->mc->delete("campaigns/{$campaignId}");
            return [
                'success'         => false,
                'message'         => 'Gagal mengatur konten campaign: ' . $this->mc->getLastError(),
                'campaign_id'     => null,
                'recipient_count' => 0,
            ];
        }

        // 3. Kirim campaign
        $this->mc->post("campaigns/{$campaignId}/actions/send");

        if (!$this->mc->success()) {
            return [
                'success'         => false,
                'message'         => 'Gagal mengirim campaign: ' . $this->mc->getLastError(),
                'campaign_id'     => $campaignId,
                'recipient_count' => 0,
            ];
        }

        return [
            'success'         => true,
            'message'         => 'Campaign berhasil dikirim!',
            'campaign_id'     => $campaignId,
            'recipient_count' => $recipientCount,
        ];
    }

    /**
     * Kirim campaign ke fakultas tertentu
     */
    public function sendToFakultas(string $subject, string $htmlContent, string $fakultas, ?string $fromName = null): array
    {
        return $this->sendCampaign($subject, $htmlContent, $fromName, [
            'match'      => 'all',
            'conditions' => [[
                'condition_type' => 'TextMerge',
                'field'          => 'AL_FAK',
                'op'             => 'is',
                'value'          => $fakultas,
            ]],
        ]);
    }

    /**
     * Kirim birthday campaign ke alumni dengan tag tertentu
     *
     * Method ini menggunakan shared audience strategy dengan filter berbasis tag.
     * Proses: Scan seluruh audience dengan pagination (batch 1000), filter member berdasarkan tag,
     * buat static segment dari member yang cocok, lalu kirim campaign hanya ke segment tersebut.
     * 
     * Implementasi pagination memastikan tidak ada member yang terlewat pada audience besar (35k+).
     *
     * @param string $subject Subject email (sudah dikonversi ke merge tags)
     * @param string $htmlContent Konten HTML (sudah dikonversi ke merge tags)
     * @param string $tag Tag untuk segmentasi (default: al-bday-YYYY-MM-DD)
     * @return array ['success' => bool, 'message' => string, 'campaign_id' => string|null, 'recipient_count' => int]
     */
    public function sendBirthdayCampaign(string $subject, string $htmlContent, ?string $tag = null): array
    {
        // Default tag adalah al-bday-today
        if (empty($tag)) {
            $tag = 'al-bday-' . date('Y-m-d');
        }

        try {
            Log::info("sendBirthdayCampaign: Mengirim campaign dengan tag filter: {$tag}");

            // Segmentasi berdasarkan Tag — memastikan campaign hanya terkirim
            // ke alumni yang sudah di-tag saat proses sync (contoh: al-bday-2026-05-09).
            // Fitur ini membutuhkan Mailchimp Essentials Plan atau lebih tinggi.
            $segmentOptions = [
                'match'      => 'all',
                'conditions' => [[
                    'condition_type' => 'Tag',
                    'field'          => 'tag',
                    'op'             => 'is',
                    'value'          => $tag,
                ]],
            ];

            $result = $this->sendCampaign($subject, $htmlContent, null, $segmentOptions);

            if ($result['success']) {
                Log::info("sendBirthdayCampaign: Campaign berhasil dikirim", [
                    'campaign_id' => $result['campaign_id'] ?? null,
                    'tag' => $tag,
                ]);
                // recipient_count sudah diisi oleh sendCampaign dari response Mailchimp
                return $result;
            }

            // Jika tag-based segment gagal, coba fallback via static segment (pagination scan)
            Log::warning('sendBirthdayCampaign: Tag-based segment gagal, mencoba fallback...', [
                'error' => $result['message'] ?? 'Unknown',
            ]);
            return $this->sendBirthdayCampaignFallback($subject, $htmlContent, $tag);

        } catch (\Exception $e) {
            $errorMsg = $e->getMessage();
            Log::error("sendBirthdayCampaign exception: {$errorMsg}");

            return [
                'success' => false,
                'message' => "Exception: {$errorMsg}",
                'campaign_id' => null,
                'recipient_count' => 0,
            ];
        }
    }

    /**
     * Fallback: Scan member dengan pagination lalu buat static segment.
     *
     * Digunakan hanya jika tag-based condition di sendBirthdayCampaign() gagal.
     * Method ini lebih lambat (~53 API calls untuk 53k audience) tapi lebih kompatibel.
     */
    private function sendBirthdayCampaignFallback(string $subject, string $htmlContent, string $tag): array
    {
        Log::info("sendBirthdayCampaignFallback: Scanning members with tag '{$tag}' via pagination");

        $taggedMembers = [];
        $offset = 0;
        $batchSize = 1000;
        $totalProcessed = 0;

        // Pagination loop - fetch ALL members in audience
        do {
            $response = $this->mc->get("lists/{$this->listId}/members", [
                'count' => $batchSize,
                'offset' => $offset,
                'status' => 'subscribed',
                'fields' => 'members.id,members.email_address,members.tags,total_items',
            ]);

            if (!$this->mc->success()) {
                $error = $this->mc->getLastError();
                Log::error("Failed to fetch members at offset {$offset}: {$error}");
                return [
                    'success' => false,
                    'message' => "Failed to fetch members: {$error}",
                    'campaign_id' => null,
                    'recipient_count' => 0,
                ];
            }

            $members = $response['members'] ?? [];
            $totalItems = $response['total_items'] ?? 0;

            // Filter members by tag in current batch
            foreach ($members as $member) {
                $memberTags = $member['tags'] ?? [];
                foreach ($memberTags as $memberTag) {
                    if ($memberTag['name'] === $tag) {
                        $taggedMembers[] = $member['email_address'];
                        break;
                    }
                }
            }

            $totalProcessed += count($members);
            $offset += $batchSize;

            Log::info("Processed {$totalProcessed}/{$totalItems} members, found " . count($taggedMembers) . " with tag '{$tag}' so far");

            // Stop if no more members in this batch or reached total
            if (count($members) < $batchSize || $totalProcessed >= $totalItems) {
                break;
            }

        } while (true);

        $recipientCount = count($taggedMembers);

        Log::info("Scan complete: Found {$recipientCount} members with tag '{$tag}' out of {$totalProcessed} total members");

        if ($recipientCount === 0) {
            return [
                'success' => false,
                'message' => "No recipients found with tag '{$tag}'",
                'campaign_id' => null,
                'recipient_count' => 0,
            ];
        }

        // Create static segment with tagged members
        $segmentName = "Birthday " . date('Y-m-d H:i:s');

        $segmentResponse = $this->mc->post("lists/{$this->listId}/segments", [
            'name' => $segmentName,
            'static_segment' => $taggedMembers,
        ]);

        if (!$this->mc->success()) {
            $error = $this->mc->getLastError();
            Log::error("Failed to create segment: {$error}");
            return [
                'success' => false,
                'message' => "Failed to create segment: {$error}",
                'campaign_id' => null,
                'recipient_count' => $recipientCount,
            ];
        }

        $segmentId = $segmentResponse['id'] ?? null;

        if (empty($segmentId)) {
            return [
                'success' => false,
                'message' => 'Segment ID not returned from Mailchimp',
                'campaign_id' => null,
                'recipient_count' => $recipientCount,
            ];
        }

        Log::info("Created segment {$segmentId} with {$recipientCount} members");

        // Send campaign to segment using saved_segment_id
        $segmentOptions = [
            'saved_segment_id' => (int) $segmentId,
        ];

        $result = $this->sendCampaign($subject, $htmlContent, null, $segmentOptions);
        $result['recipient_count'] = $recipientCount;

        return $result;
    }

    /**
     * Bungkus konten HTML dengan template email dasar
     */
    private function wrapHtmlContent(string $title, string $body): string
    {
        $appName = config('app.name', 'Alumni');

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        h1 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        img { max-width: 100%; height: auto; }
    </style>
</head>
<body>
    <h1>{$title}</h1>
    {$body}
    <hr style="margin-top: 30px; border: none; border-top: 1px solid #eee;">
    <p style="font-size: 12px; color: #999;">Email ini dikirim oleh {$appName}</p>
</body>
</html>
HTML;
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
        
        $validTlds = [
            'com', 'net', 'org', 'edu', 'gov', 'mil', 'info', 'biz', 'io', 'co', 'me', 'tv', 'cc', 'fm', 'us', 'uk', 'ca', 'de', 'fr', 'jp', 'au', 'sg', 'my', 'id', 'co.id', 'ac.id', 'go.id', 'mil.id', 'sch.id', 'or.id', 'web.id', 'my.id', 'net.id', 'art.id', 'co.uk', 'co.jp', 'co.nz', 'co.za', 'cn', 'tw', 'hk', 'th', 'ph', 'vn', 'in', 'nl', 'ch'
        ];

        foreach ($validTlds as $tld) {
            if (str_ends_with($domain, '.' . $tld)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Cek apakah Mailchimp sudah dikonfigurasi
     */
    public static function isConfigured(): bool
    {
        return !empty(config('mailchimp.api_key')) && !empty(config('mailchimp.list_id'));
    }
}
