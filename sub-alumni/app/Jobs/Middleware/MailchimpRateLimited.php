<?php

namespace App\Jobs\Middleware;

use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Middleware Queue untuk membatasi kecepatan request ke Mailchimp API.
 *
 * Mailchimp API Rate Limit: maks 10 koneksi simultan & ~120 req/menit.
 * Middleware ini membatasi ke 60 request per menit (50% dari limit) untuk keamanan.
 *
 * Menggunakan Cache-based token bucket (kompatibel dengan semua cache driver:
 * file, database, redis, dll). Tidak memerlukan Redis.
 *
 * Referensi: Laravel Docs — Queue Job Middleware
 */
class MailchimpRateLimited
{
    /**
     * Berapa banyak job yang diizinkan dalam satu periode (window).
     */
    protected int $maxAttempts;

    /**
     * Durasi window dalam detik.
     */
    protected int $decaySeconds;

    public function __construct(int $maxAttempts = 60, int $decaySeconds = 60)
    {
        $this->maxAttempts  = $maxAttempts;
        $this->decaySeconds = $decaySeconds;
    }

    /**
     * Proses job yang masuk antrian, terapkan rate limiting.
     *
     * Implementasi token bucket sederhana berbasis Cache:
     * - Simpan counter request per window waktu
     * - Jika melebihi limit, release job ke queue (coba lagi 10 detik)
     * - Jika belum melebihi, jalankan job
     *
     * @param  object   $job
     * @param  Closure  $next
     */
    public function handle(object $job, Closure $next): void
    {
        $key      = 'mailchimp-rate-limit';
        $timerKey = 'mailchimp-rate-limit-timer';

        // Ambil waktu awal window; jika belum ada atau sudah expired, reset
        $windowStart = Cache::get($timerKey);
        $now         = time();

        if ($windowStart === null || ($now - $windowStart) >= $this->decaySeconds) {
            // Window baru — reset counter dan timer
            Cache::put($timerKey, $now, $this->decaySeconds);
            Cache::put($key, 0, $this->decaySeconds);
            $windowStart = $now;
        }

        // Ambil counter saat ini
        $currentCount = (int) Cache::get($key, 0);

        if ($currentCount >= $this->maxAttempts) {
            // Rate limit tercapai — kembalikan ke queue, coba lagi 10 detik
            $remaining = $this->decaySeconds - ($now - $windowStart);
            Log::debug("MailchimpRateLimited: Rate limit reached ({$currentCount}/{$this->maxAttempts}), releasing job for {$remaining}s");
            $job->release(max(10, $remaining));
            return;
        }

        // Increment counter dan jalankan job
        Cache::increment($key);
        $next($job);
    }
}
