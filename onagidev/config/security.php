<?php

return [

    'csp' => [
        'enabled' => env('SECURITY_CSP_ENABLED', true),
        'report_only' => env('SECURITY_CSP_REPORT_ONLY', false),
    ],

    'turnstile' => [
        'enabled' => env('TURNSTILE_ENABLED', false),
        'site_key' => env('TURNSTILE_SITE_KEY', ''),
        'secret_key' => env('TURNSTILE_SECRET_KEY', ''),
        'register_after_failures' => (int) env('TURNSTILE_REGISTER_AFTER_FAILURES', 2),
        'register_always' => env('TURNSTILE_REGISTER_ALWAYS', false),
    ],

    'edge' => [
        'trust_proxies' => env('TRUSTED_PROXIES', '*'),
        'global_requests_per_minute' => (int) env('EDGE_GLOBAL_RPM', 240),
        'enabled' => env('EDGE_RATE_LIMIT_ENABLED', true),
    ],

    'pen_test' => [
        'cadence_months' => (int) env('SECURITY_PEN_TEST_MONTHS', 12),
        'vendor' => env('SECURITY_PEN_TEST_VENDOR', ''),
        'last_completed_at' => env('SECURITY_PEN_TEST_LAST_AT', ''),
        'next_due_at' => env('SECURITY_PEN_TEST_NEXT_DUE', ''),
    ],

];