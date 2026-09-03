<?php

return [
    'api_key' => env('MAILCHIMP_API_KEY', ''),
    'list_id' => env('MAILCHIMP_LIST_ID', ''),
    'test_list_id' => env('MAILCHIMP_TEST_LIST_ID', null), // TEST audience for development
    'server'  => env('MAILCHIMP_SERVER_PREFIX', 'us13'),
    'sync_limit' => env('MAILCHIMP_SYNC_LIMIT'),
    'from_address' => env('MAILCHIMP_FROM_ADDRESS', env('MAIL_FROM_ADDRESS')),
    'from_name' => env('MAILCHIMP_FROM_NAME', env('MAIL_FROM_NAME')),
];
