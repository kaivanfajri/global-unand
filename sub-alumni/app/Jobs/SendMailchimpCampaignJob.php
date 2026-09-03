<?php

namespace App\Jobs;

use App\Jobs\Middleware\MailchimpRateLimited;
use App\Services\MailchimpService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Job untuk mengirim Mailchimp Campaign di background (email blasting & birthday).
 *
 * Menggantikan kode blocking di EmailBlastingController::sendViaMailchimp()
 * dan BirthdayCardController::manualSendMailchimp().
 *
 * Flow:
 *  - Email blasting biasa → sendCampaign() atau sendToFakultas()
 *  - Birthday campaign   → sendBirthdayCampaign() (jika $isBirthday = true)
 */
class SendMailchimpCampaignJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Jumlah percobaan ulang jika gagal (misal: Mailchimp API down sementara).
     */
    public int $tries = 3;

    /**
     * Backoff delay antar retry: 1 menit, 5 menit, 15 menit.
     */
    public array $backoff = [60, 300, 900];

    /**
     * Timeout untuk job ini (5 menit — birthday campaign bisa lama karena paginasi audience).
     * Dengan perbaikan di MailchimpService, ini hanya digunakan sebagai safety net.
     */
    public int $timeout = 300;

    /**
     * @param string      $subject        Subject email
     * @param string      $htmlContent    Konten HTML
     * @param string|null $fromName       Nama pengirim (null = pakai config)
     * @param array|null  $segmentOptions Opsi segmentasi Mailchimp
     * @param bool        $isBirthday     Jika true, gunakan sendBirthdayCampaign() dengan tag
     * @param string|null $birthdayTag    Tag birthday (misal: 'al-bday-2024-03-09')
     */
    public function __construct(
        protected string  $subject,
        protected string  $htmlContent,
        protected ?string $fromName      = null,
        protected ?array  $segmentOptions = null,
        protected bool    $isBirthday    = false,
        protected ?string $birthdayTag   = null,
    ) {}

    /**
     * Middleware rate limiting — 60 request per menit ke Mailchimp.
     */
    public function middleware(): array
    {
        return [new MailchimpRateLimited(60, 60)];
    }

    /**
     * Eksekusi pengiriman campaign.
     */
    public function handle(): void
    {
        Log::info('SendMailchimpCampaignJob: Mulai mengirim campaign', [
            'subject'    => $this->subject,
            'is_birthday' => $this->isBirthday,
            'has_segment' => !empty($this->segmentOptions),
        ]);

        $mc = new MailchimpService();

        if ($this->isBirthday) {
            // Birthday campaign — filter berdasarkan tag
            $result = $mc->sendBirthdayCampaign(
                $this->subject,
                $this->htmlContent,
                $this->birthdayTag
            );
        } elseif (!empty($this->segmentOptions)) {
            // Campaign dengan segmentasi (misal: per-fakultas)
            $result = $mc->sendCampaign(
                $this->subject,
                $this->htmlContent,
                $this->fromName,
                $this->segmentOptions
            );
        } else {
            // Campaign ke seluruh audience
            $result = $mc->sendCampaign(
                $this->subject,
                $this->htmlContent,
                $this->fromName
            );
        }

        if ($result['success']) {
            Log::info('SendMailchimpCampaignJob: Campaign berhasil dikirim', [
                'campaign_id'     => $result['campaign_id'] ?? null,
                'recipient_count' => $result['recipient_count'] ?? 'N/A',
            ]);

            // Catat ke birthday_mailchimp_log jika ini birthday campaign
            if ($this->isBirthday) {
                DB::table('birthday_mailchimp_log')->insert([
                    'type'            => 'send',
                    'campaign_id'     => $result['campaign_id'] ?? null,
                    'recipient_count' => is_numeric($result['recipient_count'] ?? null)
                        ? $result['recipient_count'] : 0,
                    'error_message'   => null,
                    'created_at'      => now(),
                ]);

                DB::table('birthday_mailchimp_config')->update([
                    'last_send_at'      => now(),
                    'last_send_count'   => is_numeric($result['recipient_count'] ?? null)
                        ? $result['recipient_count'] : 0,
                    'last_campaign_id'  => $result['campaign_id'] ?? null,
                    'updated_at'        => now(),
                ]);
            }
        } else {
            // Catat error ke birthday_mailchimp_log jika birthday
            if ($this->isBirthday) {
                DB::table('birthday_mailchimp_log')->insert([
                    'type'            => 'send',
                    'campaign_id'     => $result['campaign_id'] ?? null,
                    'recipient_count' => 0,
                    'error_message'   => $result['message'] ?? 'Unknown error',
                    'created_at'      => now(),
                ]);
            }

            // Lempar exception agar job bisa di-retry
            throw new \RuntimeException(
                'Mailchimp campaign gagal: ' . ($result['message'] ?? 'Unknown error')
            );
        }
    }

    /**
     * Tangani kegagalan permanen (setelah semua retry habis).
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('SendMailchimpCampaignJob: Job gagal permanen setelah semua retry', [
            'subject' => $this->subject,
            'error'   => $exception->getMessage(),
        ]);
    }
}
