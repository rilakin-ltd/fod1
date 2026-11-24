<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Domain routing (production)
    |--------------------------------------------------------------------------
    |
    | When enabled, the landing site is served on LANDING_DOMAIN (e.g. www)
    | and the marketplace on MARKETPLACE_DOMAIN (apex). When disabled (local
    | XAMPP / single host), landing stays at / and marketplace under the path
    | prefix below.
    |
    */

    // Default off in local/testing so XAMPP can use /marketplace without vhosts.
    'routing_enabled' => env('DOMAIN_ROUTING', env('APP_ENV') === 'production'),

    'landing' => env('LANDING_DOMAIN', 'www.onagidev.net'),

    'marketplace' => env('MARKETPLACE_DOMAIN', 'onagidev.net'),

    'landing_url' => env('LANDING_URL', 'https://www.onagidev.net'),

    'marketplace_url' => env('MARKETPLACE_URL', 'https://onagidev.net'),

    'marketplace_path_prefix' => env('MARKETPLACE_PATH_PREFIX', 'marketplace'),

];