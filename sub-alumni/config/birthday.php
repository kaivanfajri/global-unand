<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Mailchimp Integration
    |--------------------------------------------------------------------------
    |
    | Enable/disable Mailchimp integration for birthday emails.
    | When disabled, system will use SMTP fallback from birthday_template.
    |
    */
    'mailchimp_enabled' => env('BIRTHDAY_MAILCHIMP_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Dry Run Mode (Safety)
    |--------------------------------------------------------------------------
    |
    | When enabled, commands will run in simulation mode without making
    | actual API calls to Mailchimp. Useful for development and testing.
    |
    | DEFAULT: true (untuk safety - production harus set false explicitly)
    |
    */
    'mailchimp_dry_run' => env('BIRTHDAY_MAILCHIMP_DRY_RUN', true),

    /*
    |--------------------------------------------------------------------------
    | Sync & Send Times
    |--------------------------------------------------------------------------
    |
    | Configure when the daily CRON jobs should run:
    | - sync_time: When to sync birthday alumni to Mailchimp (format: HH:MM)
    | - send_time: When to send birthday campaign (format: HH:MM)
    |
    */
    'sync_time' => env('BIRTHDAY_SYNC_TIME', '00:05'),
    'send_time' => env('BIRTHDAY_SEND_TIME', '08:00'),

    /*
    |--------------------------------------------------------------------------
    | Admin Notifications (Optional)
    |--------------------------------------------------------------------------
    |
    | Enable email notifications to admin when birthday campaigns are sent.
    |
    */
    'notify_admin' => env('BIRTHDAY_NOTIFY_ADMIN', false),
    'admin_email' => env('BIRTHDAY_ADMIN_EMAIL', 'admin@example.com'),
];
