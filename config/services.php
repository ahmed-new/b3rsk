<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location of third party service credentials used by the application.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'cartat' => [
        'base_url' => env('CARTAT_API_URL', 'https://api.cartat.net'),
        'api_key' => env('CARTAT_API_KEY'),
        'endpoint' => env('CARTAT_SEND_MESSAGE_ENDPOINT', '/message/text'),
        'timeout' => (int) env('CARTAT_TIMEOUT', 30),
        'connect_timeout' => (int) env('CARTAT_CONNECT_TIMEOUT', 10),
        'retry_times' => (int) env('CARTAT_RETRY_TIMES', 1),
        'retry_sleep' => (int) env('CARTAT_RETRY_SLEEP_MS', 500),
    ],

    'otp' => [
        'expiry_minutes' => (int) env('OTP_EXPIRY_MINUTES', 10),
    ],

];
