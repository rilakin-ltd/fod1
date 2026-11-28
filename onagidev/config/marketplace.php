<?php

return [

    'name' => 'Forum of Onagi Development Marketplace',
    'short_name' => 'FODM',
    'nav' => [
        'title' => 'Marketplace',
        'subtitle' => 'Forum of Onagi Development',
    ],
    'tagline' => 'Discover. Connect. Trade.',
    'subtagline' => 'Connecting People, Products and Opportunities.',
    'locale' => 'en_KE',
    'currency' => 'KES',
    'currency_symbol' => 'KSh',

    'organization' => [
        'parent' => 'Forum for Onagi Development',
        'parent_short' => 'FOD',
    ],

    /*
    |--------------------------------------------------------------------------
    | Launch / subscription settings (admin-configurable later)
    |--------------------------------------------------------------------------
    */

    'inbox' => [
        /** Fallback polling interval (ms) when WebSockets are not used. */
        'poll_interval_ms' => (int) env('MARKETPLACE_INBOX_POLL_MS', 2000),
        /** Users with last_seen_at within this window show as online. */
        'presence_online_seconds' => (int) env('MARKETPLACE_INBOX_PRESENCE_SECONDS', 120),
        /** Typing indicator cache TTL (seconds). */
        'typing_ttl_seconds' => 5,
    ],

    'settings' => [
        'subscription_enforcement' => false,
        'free_trial_enabled' => true,
        'max_free_listings' => 20,
        'payment_collection' => false,
        'listing_moderation' => false,
        'seller_verification' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Category catalogue (JSON source of truth)
    |--------------------------------------------------------------------------
    | Deploy: php artisan marketplace:validate-category-catalogue --warm-cache
    | File: resources/data/fodm-marketplace-categories.json
    */

    'category_catalogue_path' => resource_path('data/fodm-marketplace-categories.json'),

    /*
    |--------------------------------------------------------------------------
    | Kenya counties & constituencies (JSON)
    |--------------------------------------------------------------------------
    | Source: VotePulse IEBC tables — https://votepulse.co.ke/kenya-elections/counties
    | Regenerate: python scripts/scrape_kenya_locations.py
    | Validate: php artisan marketplace:validate-kenya-locations
    */

    'kenya_locations_path' => resource_path('data/kenya-counties-constituencies.json'),

    'geocoding_user_agent' => env(
        'MARKETPLACE_GEOCODING_USER_AGENT',
        'FODM Marketplace (Kenya; contact=admin@onagidev.net)'
    ),

    'seo' => [
        'default_title' => 'FODM Marketplace | Discover. Connect. Trade.',
        'default_description' => 'Find products, equipment and businesses across Kenya. List for free during our launch phase. Forum of Onagi Development Marketplace.',
        'robots' => 'index, follow',
    ],

    'categories' => [
        ['slug' => 'electronics', 'name' => 'Electronics', 'icon' => 'cpu'],
        ['slug' => 'machinery', 'name' => 'Machinery', 'icon' => 'cog'],
        ['slug' => 'education', 'name' => 'Education', 'icon' => 'book-open'],
        ['slug' => 'furniture', 'name' => 'Furniture', 'icon' => 'sofa'],
        ['slug' => 'agriculture', 'name' => 'Agriculture', 'icon' => 'sprout'],
        ['slug' => 'hardware', 'name' => 'Hardware', 'icon' => 'hammer'],
        ['slug' => 'fashion', 'name' => 'Fashion', 'icon' => 'shirt'],
        ['slug' => 'automotive', 'name' => 'Automotive', 'icon' => 'car'],
        [
            'slug' => 'services-professionals',
            'name' => 'Services & professionals',
            'icon' => 'briefcase',
            'children' => [
                ['slug' => 'consultants', 'name' => 'Consultants', 'icon' => 'user-check'],
                ['slug' => 'graduates-careers', 'name' => 'Graduates & careers', 'icon' => 'graduation-cap'],
                ['slug' => 'business-services', 'name' => 'Business services', 'icon' => 'building-2'],
                ['slug' => 'tutoring-training', 'name' => 'Tutoring & training', 'icon' => 'book-open'],
                ['slug' => 'health-wellness', 'name' => 'Health & wellness', 'icon' => 'heart-pulse'],
                ['slug' => 'creative-media', 'name' => 'Creative & media', 'icon' => 'palette'],
                ['slug' => 'home-services', 'name' => 'Home & maintenance', 'icon' => 'wrench'],
            ],
        ],
    ],

    'static_pages' => [
        'about' => [
            'title' => 'About FODM',
            'heading' => 'About the Marketplace',
            'body' => [
                'The Forum of Onagi Development Marketplace (FODM) is a subscription-based classified platform where independent sellers advertise products and connect with buyers across Kenya.',
                'FODM does not process product payments or delivery. Buyers and sellers arrange transactions directly. The platform focuses on discovery, visibility, and secure enquiry messaging.',
                'FODM is an initiative linked to the Forum for Onagi Development (FOD) community empowerment movement.',
            ],
        ],
        'how-it-works' => [
            'title' => 'How It Works',
            'heading' => 'How It Works',
            'body' => [
                'Buyers browse and search listings for free, save favourites, and send enquiries to sellers.',
                'Sellers register, complete a business profile, choose a subscription plan (free during launch), and publish product listings with photos and location details.',
                'Listings may be reviewed before publication. Sellers manage enquiries from their dashboard and mark items as sold when appropriate.',
            ],
        ],
        'safety' => [
            'title' => 'Safety Centre',
            'heading' => 'Safe Trading Guidelines',
            'body' => [
                'Verify the seller and inspect products before payment.',
                'Prefer meeting in public places for handover when buying in person.',
                'Never share banking PINs or passwords. Product payments happen outside FODM.',
                'Report suspicious listings or messages using the report tools on each listing.',
            ],
        ],
        'contact' => [
            'title' => 'Contact',
            'heading' => 'Platform Support',
            'body' => [
                'For marketplace support, email support@onagidev.net (placeholder until live support is configured).',
                'For FOD community information, visit the main FOD website.',
            ],
        ],
        'terms' => [
            'title' => 'Terms & Conditions',
            'heading' => 'Terms and Conditions',
            'body' => [
                'Full terms will be published before paid subscriptions go live. By using FODM you agree to list only lawful products and provide accurate information.',
                'FODM may remove listings that violate policy or Kenyan law.',
            ],
        ],
        'privacy' => [
            'title' => 'Privacy Policy',
            'heading' => 'Privacy Policy',
            'body' => [
                'We collect account, profile, and listing data to operate the marketplace. Contact details you mark as public may be shown to visitors.',
                'A detailed privacy policy will be published before general launch.',
            ],
        ],
        'faqs' => [
            'title' => 'FAQs',
            'heading' => 'Frequently Asked Questions',
            'body' => [
                'Is buying free? Yes. Browsing and enquiries are free for buyers.',
                'Does FODM handle product payments? No. Payments are arranged between buyer and seller.',
                'How do sellers pay? Subscription fees for listing access (M-Pesa when enabled), not per-sale commission.',
                'Who can sell? During pilot, sellers across Kenya may register subject to moderation policy.',
            ],
        ],
        'plans' => [
            'title' => 'Subscription Plans',
            'heading' => 'Seller Membership',
            'body' => [
                'During the free testing phase, new sellers can publish up to the configured free listing limit without payment.',
                'Paid tiers (Basic, Business, Enterprise) will activate after pilot review. Pricing is indicative and subject to change.',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Reserved URL segments (public shop slug cannot match these)
    |--------------------------------------------------------------------------
    */
    'reserved_path_segments' => [
        'products',
        'categories',
        'locations',
        'shops',
        'page',
        'register',
        'login',
        'logout',
        'auth',
        'account',
        'seller',
        'sell',
        'saved',
        'inbox',
        'admin',
    ],

];