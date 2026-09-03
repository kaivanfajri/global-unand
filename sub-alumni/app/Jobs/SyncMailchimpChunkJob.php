<?php

namespace App\Jobs;

use App\Jobs\Middleware\MailchimpRateLimited;
use App\Services\MailchimpService;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Job untuk mensinkronkan SATU CHUNK alumni (maks 500 kontak) ke Mailchimp.
 *
 * Digunakan bersama Bus::batch() dari LoadMailchimpSyncJob.
 * Memakai MailchimpRateLimited middleware agar tidak kena 429 Too Many Requests.
 */
class SyncMailchimpChunkJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Jumlah maksimal percobaan ulang jika job gagal.
     */
    public int $tries = 3;

    /**
     * Delay antar percobaan ulang: 30 detik, 60 detik, 120 detik.
     */
    public array $backoff = [30, 60, 120];

    /**
     * Timeout per job (2 menit cukup untuk 500 kontak dengan rate limiting).
     */
    public int $timeout = 120;

    /**
     * @param array $chunk Array data alumni (maks 500 item)
     * @param bool  $includeBirthdayFields Sertakan field UMUR (untuk birthday sync)
     * @param string|null $tag Tag Mailchimp opsional (misal: 'al-bday-2024-03-09')
     */
    public function __construct(
        protected array   $chunk,
        protected bool    $includeBirthdayFields = false,
        protected ?string $tag = null,
    ) {}

    /**
     * Middleware queue untuk rate limiting Mailchimp API.
     */
    public function middleware(): array
    {
        return [new MailchimpRateLimited(60, 60)];
    }

    /**
     * Eksekusi job.
     */
    public function handle(): void
    {
        // Batalkan jika batch di-cancel dari luar
        if ($this->batch()?->cancelled()) {
            return;
        }

        $chunkSize = count($this->chunk);
        Log::info("SyncMailchimpChunkJob: Memproses {$chunkSize} kontak", [
            'batch_id'  => $this->batch()?->id,
            'has_tag'   => !empty($this->tag),
            'birthday'  => $this->includeBirthdayFields,
        ]);

        $mc     = new MailchimpService();
        $result = $mc->syncAlumni(
            $this->chunk,
            0,                          // limit=0 karena kita sudah handle chunking di luar
            $this->includeBirthdayFields,
            $this->tag
        );

        Log::info("SyncMailchimpChunkJob: Selesai — {$result['synced']} synced, " . count($result['errors']) . " errors", [
            'batch_id' => $this->batch()?->id,
        ]);

        // Catat ke birthday_mailchimp_log jika ini birthday sync
        if ($this->includeBirthdayFields) {
            DB::table('birthday_mailchimp_log')->insert([
                'type'          => 'sync',
                'synced_count'  => $result['synced'],
                'error_count'   => count($result['errors']),
                'error_message' => !empty($result['errors'])
                    ? implode('; ', array_slice($result['errors'], 0, 3))
                    : null,
                'created_at'    => now(),
            ]);

            DB::table('birthday_mailchimp_config')->update([
                'last_sync_at'    => now(),
                'last_sync_count' => $result['synced'],
                'updated_at'      => now(),
            ]);
        }

        if (!empty($result['errors'])) {
            // Log error per chunk tapi jangan gagalkan batch — lanjut ke chunk berikutnya
            Log::warning('SyncMailchimpChunkJob: Ada error saat sync', [
                'errors' => array_slice($result['errors'], 0, 5),
                'total_errors' => count($result['errors']),
            ]);
        }
    }

    /**
     * Tangani job yang gagal setelah semua percobaan habis.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('SyncMailchimpChunkJob: Job gagal permanen', [
            'error'    => $exception->getMessage(),
            'batch_id' => $this->batch()?->id,
            'chunk_size' => count($this->chunk),
        ]);
    }
}
