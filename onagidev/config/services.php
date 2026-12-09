<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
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

    'google' => [
        'client_id' => trim((string) env('GOOGLE_CLIENT_ID', '')),
        'client_secret' => trim((string) env('GOOGLE_CLIENT_SECRET', '')),
        'redirect' => trim((string) env(
            'GOOGLE_REDIRECT_URI',
            (function (): string {
                $base = rtrim((string) env('APP_URL', 'http://localhost'), '/');
                $routing = filter_var(
                    env('DOMAIN_ROUTING', env('APP_ENV') === 'production' ? 'true' : 'false'),
                    FILTER_VALIDATE_BOOLEAN,
                );
                $path = $routing
                    ? '/auth/google/callback'
                    : '/'.trim((string) env('MARKETPLACE_PATH_PREFIX', 'marketplace'), '/').'/auth/google/callback';

                return $base.$path;
            })(),
        )),
    ],

];
