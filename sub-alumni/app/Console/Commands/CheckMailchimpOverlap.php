<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Command untuk menganalisa overlap antara data alumni di DB
 * dengan subscriber yang sudah ada di Mailchimp (via CSV export).
 *
 * Tidak membutuhkan Mailchimp API — bekerja offline menggunakan file CSV.
 *
 * Usage:
 *   php artisan mailchimp:check-overlap
 *   php artisan mailchimp:check-overlap --csv="C:\Users\user\Downloads\subscribed_email_audience_export_769b8c24dd.csv"
 *   php artisan mailchimp:check-overlap --export-new   (simpan email baru ke file)
 *   php artisan mailchimp:check-overlap --export-invalid (simpan email invalid ke file)
 */
class CheckMailchimpOverlap extends Command
{
    protected $signature = 'mailchimp:check-overlap
        {--csv= : Path ke file CSV export dari Mailchimp (subscribed)}
        {--unsub-csv= : Path ke file CSV unsubscribed (opsional)}
        {--export-new : Simpan daftar email baru (belum di Mailchimp) ke storage/app/mailchimp_new_emails.txt}
        {--export-invalid : Simpan daftar email invalid dari DB ke storage/app/mailchimp_invalid_emails.txt}
        {--table=mahasiswas : Nama tabel alumni di database}
        {--email-col=email : Nama kolom email di tabel}';

    protected $description = 'Analisa overlap antara DB alumni dan CSV export Mailchimp tanpa memanggil API';

    // Pola email yang dianggap tidak valid
    private array $invalidPatterns = [
        '@example.com',      // placeholder
        '@example.org',
        '@test.com',
        '@localhost',
        'test@',
        'noreply@',
        'no-reply@',
        'admin@',
        '#',                 // ada yang nulis NIM di kolom email
        ' ',                 // ada spasi di dalam email
    ];

    // Email format yang sering ada di sistem kampus — perlu di-skip
    private array $skipDomains = [
        '@example.com',
        '@example.org',
    ];

    public function handle(): int
    {
        $this->info('');
        $this->info('╔══════════════════════════════════════════════════╗');
        $this->info('║     MAILCHIMP OVERLAP ANALYZER                   ║');
        $this->info('║     Analisa DB Alumni vs Mailchimp CSV Export    ║');
        $this->info('╚══════════════════════════════════════════════════╝');
        $this->info('');

        // ── 1. Load CSV Mailchimp ──────────────────────────────────────
        $csvPath   = $this->option('csv') ?? $this->askForCsvPath();
        $unsubPath = $this->option('unsub-csv');

        if (!file_exists($csvPath)) {
            $this->error("File CSV tidak ditemukan: {$csvPath}");
            return self::FAILURE;
        }

        $this->info("📂 Membaca CSV Mailchimp: {$csvPath}");
        [$mailchimpEmails, $mailchimpTags] = $this->loadMailchimpCsv($csvPath);

        $unsubEmails = [];
        if ($unsubPath && file_exists($unsubPath)) {
            $this->info("📂 Membaca CSV Unsubscribed: {$unsubPath}");
            [$unsubEmails] = $this->loadMailchimpCsv($unsubPath);
            $this->info("   → {$this->fmt(count($unsubEmails))} email unsubscribed ditemukan");
        }

        $mailchimpCount = count($mailchimpEmails);
        $this->info("   → {$this->fmt($mailchimpCount)} email subscribed ditemukan di Mailchimp");

        // ── 2. Load DB Alumni ──────────────────────────────────────────
        $table    = $this->option('table');
        $emailCol = $this->option('email-col');

        $this->info('');
        $this->info("🗄️  Membaca tabel [{$table}] dari database...");

        $dbEmails = DB::table($table)
            ->whereNotNull($emailCol)
            ->where($emailCol, '!=', '')
            ->pluck($emailCol)
            ->toArray();

        $totalDb = count($dbEmails);
        $this->info("   → {$this->fmt($totalDb)} total email ditemukan di DB (sebelum validasi)");

        // ── 3. Klasifikasi Email DB ────────────────────────────────────
        $this->info('');
        $this->info('🔍 Memvalidasi email di database...');
        $this->newLine();

        $validEmails        = [];
        $invalidEmails      = [];
        $invalidByReason    = [];

        foreach ($dbEmails as $raw) {
            $email = strtolower(trim($raw ?? ''));

            if (empty($email)) {
                $this->recordInvalid($invalidEmails, $invalidByReason, $raw, 'kosong');
                continue;
            }

            // Cek format via filter PHP
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->recordInvalid($invalidEmails, $invalidByReason, $email, 'format_tidak_valid');
                continue;
            }

            // Cek pola yang dilarang
            $invalidFound = false;
            foreach ($this->invalidPatterns as $pattern) {
                if (str_contains($email, strtolower($pattern))) {
                    $this->recordInvalid($invalidEmails, $invalidByReason, $email, "pola:{$pattern}");
                    $invalidFound = true;
                    break;
                }
            }

            if (!$invalidFound) {
                $validEmails[] = $email;
            }
        }

        $validCount   = count($validEmails);
        $invalidCount = count($invalidEmails);

        // ── 4. Cek Overlap ─────────────────────────────────────────────
        // Normalisasi email Mailchimp ke lowercase untuk perbandingan
        $mailchimpSet  = array_flip(array_map('strtolower', $mailchimpEmails));
        $unsubSet      = !empty($unsubEmails) ? array_flip(array_map('strtolower', $unsubEmails)) : [];

        $alreadyInMailchimp = [];
        $newEmails          = [];
        $alreadyUnsubbed    = [];

        foreach ($validEmails as $email) {
            if (isset($unsubSet[$email])) {
                $alreadyUnsubbed[] = $email;
            } elseif (isset($mailchimpSet[$email])) {
                $alreadyInMailchimp[] = $email;
            } else {
                $newEmails[] = $email;
            }
        }

        $alreadyCount = count($alreadyInMailchimp);
        $newCount     = count($newEmails);
        $unsubCount   = count($alreadyUnsubbed);

        // ── 5. Perhitungan Kapasitas ───────────────────────────────────
        $currentTotal    = $mailchimpCount + count($unsubEmails);
        $limitAkun       = 100000;
        $slotsRemaining  = $limitAkun - $mailchimpCount;
        $afterSync       = $mailchimpCount + $newCount;
        $afterSyncBuffer = $limitAkun - $afterSync;
        $overlapPct      = $mailchimpCount > 0 ? round(($alreadyCount / $validCount) * 100, 1) : 0;

        // ── 6. Tampilkan Hasil ─────────────────────────────────────────
        $this->info('');
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('📊 HASIL ANALISA EMAIL DATABASE');
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->line("  Total email di DB (raw)       : {$this->fmt($totalDb)}");
        $this->line("  ✅ Email VALID & bisa dipakai  : {$this->fmt($validCount)}");
        $this->line("  ❌ Email TIDAK VALID / skip    : {$this->fmt($invalidCount)}");

        if (!empty($invalidByReason)) {
            $this->newLine();
            $this->line('  Rincian email tidak valid:');
            arsort($invalidByReason);
            foreach ($invalidByReason as $reason => $count) {
                $this->line("    • {$reason}: {$this->fmt($count)}");
            }
        }

        $this->newLine();
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('📊 HASIL ANALISA OVERLAP vs MAILCHIMP');
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->line("  Subscriber Mailchimp saat ini  : {$this->fmt($mailchimpCount)}");
        $this->line("  Alumni DB yang sudah ada di MC : {$this->fmt($alreadyCount)} ({$overlapPct}% dari yg valid)");
        $this->line("  Alumni DB yang unsubscribed    : {$this->fmt($unsubCount)} ← JANGAN di-add ulang!");
        $this->line("  Alumni DB yang BARU (belum ada): {$this->fmt($newCount)} ← ini yang perlu di-sync");

        $this->newLine();
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('📊 PROYEKSI KAPASITAS SETELAH SYNC');
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->line("  Limit akun Mailchimp           : {$this->fmt($limitAkun)}");
        $this->line("  Subscriber sekarang            : {$this->fmt($mailchimpCount)}");
        $this->line("  Slot tersedia                  : {$this->fmt($slotsRemaining)}");
        $this->line("  Email baru yang akan di-sync   : {$this->fmt($newCount)}");

        $statusColor = $afterSync <= $limitAkun ? 'info' : 'error';
        $statusIcon  = $afterSync <= $limitAkun ? '✅' : '⛔';
        $this->{$statusColor}("  {$statusIcon} Total setelah sync          : {$this->fmt($afterSync)} / {$this->fmt($limitAkun)}");

        if ($afterSync <= $limitAkun) {
            $this->info("  ✅ Buffer tersisa              : {$this->fmt($afterSyncBuffer)} slot");
        } else {
            $this->error("  ⛔ MELEBIHI LIMIT! Perlu kurangi {$this->fmt($afterSync - $limitAkun)} email");
        }

        // ── 7. Analisa Tags ────────────────────────────────────────────
        if (!empty($mailchimpTags)) {
            $tagCounts = array_count_values($mailchimpTags);
            arsort($tagCounts);
            $this->newLine();
            $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            $this->info('🏷️  TAG YANG ADA DI MAILCHIMP SAAT INI');
            $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            foreach (array_slice($tagCounts, 0, 10) as $tag => $count) {
                $pct = round($count / $mailchimpCount * 100, 1);
                $bar = str_repeat('█', (int)($pct / 3));
                $this->line("  {$tag}: {$this->fmt($count)} ({$pct}%) {$bar}");
            }
            $noTag = $mailchimpCount - array_sum($tagCounts);
            if ($noTag > 0) {
                $this->line("  (tanpa tag): {$this->fmt($noTag)}");
            }
        }

        // ── 8. Rekomendasi ─────────────────────────────────────────────
        $this->newLine();
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('💡 REKOMENDASI TINDAKAN');
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->line("  1. Sync {$this->fmt($alreadyCount)} email yang sudah ada → UPDATE TAG saja (upsert)");
        $this->line("  2. Sync {$this->fmt($newCount)} email baru → ADD ke Mailchimp via Queue Job");
        $this->line("  3. SKIP {$this->fmt($unsubCount)} email unsubscribed → jangan sentuh sama sekali");
        $this->line("  4. SKIP {$this->fmt($invalidCount)} email invalid → bersihkan dari DB jika perlu");

        // ── 9. Export file jika diminta ────────────────────────────────
        if ($this->option('export-new') && !empty($newEmails)) {
            $path = storage_path('app/mailchimp_new_emails.txt');
            file_put_contents($path, implode("\n", $newEmails));
            $this->newLine();
            $this->info("💾 Daftar {$this->fmt($newCount)} email baru disimpan ke: {$path}");
        }

        if ($this->option('export-invalid') && !empty($invalidEmails)) {
            $path = storage_path('app/mailchimp_invalid_emails.txt');
            file_put_contents($path, implode("\n", array_map(
                fn($e) => $e['email'] . ' [' . $e['reason'] . ']',
                $invalidEmails
            )));
            $this->newLine();
            $this->info("💾 Daftar {$this->fmt($invalidCount)} email invalid disimpan ke: {$path}");
        }

        $this->newLine();
        $this->info('✅ Analisa selesai!');
        $this->newLine();

        return self::SUCCESS;
    }

    /**
     * Minta path CSV dari user jika tidak disertakan di argumen.
     */
    private function askForCsvPath(): string
    {
        $default = 'C:\\Users\\user\\Downloads\\subscribed_email_audience_export_769b8c24dd.csv';

        return $this->ask(
            "Masukkan path ke file CSV Mailchimp (subscribed export)",
            $default
        );
    }

    /**
     * Baca CSV Mailchimp dan kembalikan [emails[], tags[]].
     * Kolom pertama = Email Address, kolom terakhir = TAGS.
     */
    private function loadMailchimpCsv(string $path): array
    {
        $emails = [];
        $tags   = [];

        $handle = fopen($path, 'r');
        if (!$handle) {
            $this->error("Gagal membuka file: {$path}");
            return [[], []];
        }

        $header     = null;
        $emailIndex = 0;
        $tagIndex   = null;
        $lineCount  = 0;

        while (($row = fgetcsv($handle, 0, ',', '"')) !== false) {
            $lineCount++;

            // Baris pertama = header
            if ($header === null) {
                $header = array_map('trim', $row);
                // Cari index kolom email dan tags
                $emailIndex = array_search('Email Address', $header) ?? 0;
                $tagIndex   = array_search('TAGS', $header);
                continue;
            }

            $email = strtolower(trim($row[$emailIndex] ?? ''));
            if (empty($email)) continue;

            // Skip email mahasiswa aktif (format NIM@student.unand.ac.id)
            // Tetap masuk hitungan Mailchimp tapi bukan alumni
            $emails[] = $email;

            // Parse tags (bisa multiple, dipisah koma, dibungkus double-quote ganda)
            if ($tagIndex !== null && isset($row[$tagIndex]) && !empty(trim($row[$tagIndex]))) {
                $rawTag  = trim($row[$tagIndex], '"');
                $tagList = array_map(fn($t) => trim($t, '" '), explode(',', $rawTag));
                foreach ($tagList as $tag) {
                    if (!empty($tag)) {
                        $tags[] = $tag;
                    }
                }
            }

            // Progress setiap 10k baris
            if ($lineCount % 10000 === 0) {
                $this->line("   ... {$this->fmt($lineCount)} baris dibaca");
            }
        }

        fclose($handle);
        return [$emails, $tags];
    }

    /**
     * Catat email yang tidak valid beserta alasannya.
     */
    private function recordInvalid(array &$list, array &$byReason, string $email, string $reason): void
    {
        $list[] = ['email' => $email, 'reason' => $reason];

        // Kelompokkan alasan untuk summary
        $key = match (true) {
            $reason === 'kosong'                => 'kosong / null',
            $reason === 'format_tidak_valid'    => 'format tidak valid (bukan email)',
            str_contains($reason, '@example')   => '@example.com (placeholder)',
            str_contains($reason, 'spasi')      => 'mengandung spasi',
            str_contains($reason, '#')          => 'mengandung karakter #',
            str_starts_with($reason, 'pola:')   => 'pola tidak valid: ' . substr($reason, 5),
            default                              => $reason,
        };

        $byReason[$key] = ($byReason[$key] ?? 0) + 1;
    }

    /**
     * Format angka dengan separator ribuan.
     */
    private function fmt(int $num): string
    {
        return number_format($num, 0, ',', '.');
    }
}
