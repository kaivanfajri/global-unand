<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Birthday Mailchimp Integration - Automated CRON jobs

        // Update UMUR field untuk semua contacts (sekali per tahun, 1 Januari pukul 00:00)
        $schedule->command('age:update-annual')
            ->yearly()
            ->yearlyOn(1, 1, '00:00')
            ->when(fn() => config('birthday.mailchimp_enabled', false))
            ->onSuccess(fn() => \Log::info('Annual age sync completed successfully'))
            ->onFailure(fn() => \Log::error('Annual age sync FAILED - will retry hourly'));

        // Retry mechanism untuk annual sync yang gagal (aktif 7 hari pertama Januari)
        $schedule->command('age:update-annual --resume')
            ->hourly()
            ->when(function () {
                if (!config('birthday.mailchimp_enabled', false)) {
                    return false;
                }

                $now = now();
                $isEarlyJanuary = $now->month === 1 && $now->day <= 7;

                if (!$isEarlyJanuary) {
                    return false;
                }

                $progress = \DB::table('age_sync_progress')
                    ->where('year', $now->year)
                    ->whereIn('status', ['failed', 'in_progress'])
                    ->exists();

                return $progress;
            });

        // Sync birthday alumni ke Mailchimp setiap hari
        $schedule->command('birthday:sync-mailchimp')
            ->dailyAt(config('birthday.sync_time', '00:05'))
            ->when(fn() => config('birthday.mailchimp_enabled', false))
            ->onSuccess(fn() => \Log::info('Birthday Mailchimp sync completed successfully'))
            ->onFailure(fn() => \Log::error('Birthday Mailchimp sync FAILED'));

        // Kirim birthday campaign via Mailchimp setiap hari
        $schedule->command('birthday:send-mailchimp')
            ->dailyAt(config('birthday.send_time', '08:00'))
            ->when(fn() => config('birthday.mailchimp_enabled', false))
            ->onSuccess(fn() => \Log::info('Birthday Mailchimp campaign sent successfully'))
            ->onFailure(fn() => \Log::error('Birthday Mailchimp campaign FAILED'));
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
