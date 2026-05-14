<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Xendit Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration untuk Xendit Payment Gateway
    |
    */

    'environment' => env('XENDIT_ENVIRONMENT', 'sandbox'), // sandbox atau production

    'api_key' => env('XENDIT_API_KEY', ''),

    'public_key' => env('XENDIT_PUBLIC_KEY', ''),

    'webhook_token' => env('XENDIT_WEBHOOK_TOKEN', ''),

    /*
    |--------------------------------------------------------------------------
    | Demo Mode
    |--------------------------------------------------------------------------
    |
    | Jika true, API credentials (api_key, public_key, webhook_token) akan
    | di-lock setelah pertama kali diinput dan tidak bisa diubah lagi.
    | Set false untuk development/penggunaan normal.
    |
    */
    'demo_mode' => env('XENDIT_DEMO_MODE', false),

    'callback_url' => env('XENDIT_CALLBACK_URL', ''),

    'success_redirect_url' => env('XENDIT_SUCCESS_REDIRECT_URL', ''),

    'failure_redirect_url' => env('XENDIT_FAILURE_REDIRECT_URL', ''),
];
