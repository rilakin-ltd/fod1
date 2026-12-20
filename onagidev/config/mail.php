<?php

$smtpShared = [
    'transport' => 'smtp',
    'scheme' => env('MAIL_SCHEME'),
    'url' => env('MAIL_URL'),
    'host' => env('MAIL_HOST', '127.0.0.1'),
    'port' => env('MAIL_PORT', 2525),
    'encryption' => env('MAIL_ENCRYPTION', 'tls'),
    'timeout' => null,
    'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url((string) env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
];

return [

    /*
    |--------------------------------------------------------------------------
    | Default Mailer
    |--------------------------------------------------------------------------
    */

    'default' => env('MAIL_MAILER', 'log'),

    /*
    |--------------------------------------------------------------------------
    | Mailer Configurations
    |--------------------------------------------------------------------------
    |
    | Shared MAIL_HOST / MAIL_PORT; per-mailbox SMTP logins via smtp_otp,
    | smtp_notification, and the default smtp mailer (MAIL_USERNAME).
    |
    */

    'mailers' => [

        'smtp' => array_merge($smtpShared, [
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
        ]),

        'smtp_otp' => array_merge($smtpShared, [
            'username' => env('MAIL_OTP_ADDRESS'),
            'password' => env('MAIL_OTP_PASSWORD', env('MAIL_PASSWORD')),
        ]),

        'smtp_notification' => array_merge($smtpShared, [
            'username' => env('MAIL_NOTIFICATION_ADDRESS', env('MAIL_USERNAME')),
            'password' => env('MAIL_NOTIFICATION_PASSWORD', env('MAIL_PASSWORD')),
        ]),

        'smtp_inquiry' => array_merge($smtpShared, [
            'username' => env('MAIL_INQUIRY_ADDRESS'),
            'password' => env('MAIL_INQUIRY_PASSWORD', env('MAIL_PASSWORD')),
        ]),

        'ses' => [
            'transport' => 'ses',
        ],

        'postmark' => [
            'transport' => 'postmark',
        ],

        'resend' => [
            'transport' => 'resend',
        ],

        'sendmail' => [
            'transport' => 'sendmail',
            'path' => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs -i'),
        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'array' => [
            'transport' => 'array',
        ],

        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'smtp',
                'log',
            ],
            'retry_after' => 60,
        ],

        'roundrobin' => [
            'transport' => 'roundrobin',
            'mailers' => [
                'ses',
                'postmark',
            ],
            'retry_after' => 60,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Mailbox identities (From headers + which mailer to use)
    |--------------------------------------------------------------------------
    */

    'identities' => [
        'otp' => [
            'mailer' => 'smtp_otp',
            'address' => env('MAIL_OTP_ADDRESS', 'otp@onagidev.net'),
            'name' => env('MAIL_OTP_NAME', 'LunaMart'),
        ],
        'notification' => [
            'mailer' => 'smtp_notification',
            'address' => env('MAIL_NOTIFICATION_ADDRESS', 'notifications@onagidev.net'),
            'name' => env('MAIL_NOTIFICATION_NAME', 'LunaMart'),
        ],
        'inquiry' => [
            'mailer' => 'smtp_inquiry',
            'address' => env('MAIL_INQUIRY_ADDRESS', 'inquiry@onagidev.net'),
            'name' => env('MAIL_INQUIRY_NAME', 'LunaMart Enquiries'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Global "From" Address
    |--------------------------------------------------------------------------
    */

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', env('APP_NAME', 'Laravel')),
    ],

];