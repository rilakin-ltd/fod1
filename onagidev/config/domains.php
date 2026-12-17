<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Domain routing (production)
    |--------------------------------------------------------------------------
    |
    | When enabled, the landing site is served on LANDING_DOMAIN (apex) and the
    | marketplace on MARKETPLACE_DOMAIN (e.g. lunamart.onagidev.net). When disabled (local
    | XAMPP / single host), landing stays at / and marketplace under the path
    | prefix below.
    |
    */

    // When true: landing on LANDING_DOMAIN, marketplace on MARKETPLACE_DOMAIN (no /marketplace prefix).
    // When false (local XAMPP): site root redirects to MARKETPLACE_PATH_PREFIX; landing routes are not loaded.
    'routing_enabled' => filter_var(
        env('DOMAIN_ROUTING', env('APP_ENV') === 'production' ? 'true' : 'false'),
        FILTER_VALIDATE_BOOLEAN
    ),

    'landing' => env('LANDING_DOMAIN', 'onagidev.net'),

    'marketplace' => env('MARKETPLACE_DOMAIN', 'lunamart.onagidev.net'),

    'landing_url' => env('LANDING_URL', 'https://onagidev.net'),

    'marketplace_url' => env('MARKETPLACE_URL', 'https://lunamart.onagidev.net'),

    'marketplace_path_prefix' => env('MARKETPLACE_PATH_PREFIX', 'marketplace'),

];