<?php

return [

    'name' => 'LunaMart',
    'short_name' => 'LunaMart',
    'nav' => [
        'logo' => 'images/lunamart-logo.png',
        'logo_height' => 42,
    ],
    'favicon' => 'images/lunamart-favicon-32.png',
    'favicon_16' => 'images/lunamart-favicon-16.png',
    'favicon_apple' => 'images/apple-touch-icon.png',
    'tagline' => 'Your market, your terms.',
    'subtagline' => 'Connecting People, Products and Opportunities.',
    'locale' => 'en_KE',
    'currency' => 'KES',
    'currency_symbol' => 'KSh',

    'otp_from_address' => env('MAIL_OTP_ADDRESS', env('MARKETPLACE_OTP_FROM_ADDRESS', 'otp@onagidev.net')),
    'otp_from_name' => env('MAIL_OTP_NAME', env('MARKETPLACE_OTP_FROM_NAME', 'LunaMart')),
    'otp_ttl_minutes' => (int) env('MARKETPLACE_OTP_TTL_MINUTES', 30),
    'otp_max_failed_attempts' => (int) env('MARKETPLACE_OTP_MAX_FAILED_ATTEMPTS', 5),

    'notification_from_address' => env('MAIL_NOTIFICATION_ADDRESS', env('MARKETPLACE_NOTIFICATION_FROM_ADDRESS', 'notifications@onagidev.net')),
    'notification_from_name' => env('MAIL_NOTIFICATION_NAME', env('MARKETPLACE_NOTIFICATION_FROM_NAME', 'LunaMart')),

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
    | Source: VotePulse IEBC tables - https://votepulse.co.ke/kenya-elections/counties
    | Regenerate: python scripts/scrape_kenya_locations.py
    | Validate: php artisan marketplace:validate-kenya-locations
    */

    'kenya_locations_path' => resource_path('data/kenya-counties-constituencies.json'),

    'geocoding_user_agent' => env(
        'MARKETPLACE_GEOCODING_USER_AGENT',
        'LunaMart Marketplace (Kenya; contact=admin@onagidev.net)'
    ),

    'phone_flag_cdn' => env('MARKETPLACE_PHONE_FLAG_CDN', 'https://flagcdn.com/w40'),

    'seo' => [
        'site_name' => 'LunaMart',
        'locale' => 'en_KE',
        'default_title' => 'LunaMart | Your market, your terms.',
        'default_description' => 'Find products, equipment, services and businesses across Kenya. Buy and sell with independent sellers on LunaMart.',
        'default_image' => 'images/lunamart-og.jpg',
        'logo_image' => 'images/lunamart-logo-512.png',
        'logo_width' => 512,
        'logo_height' => 512,
        'og_image_width' => 1200,
        'og_image_height' => 630,
        'og_image_alt' => 'LunaMart marketplace - Your market, your terms.',
        'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
        'twitter_site' => env('MARKETPLACE_TWITTER_SITE', ''),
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
            'title' => 'About LunaMart',
            'heading' => 'About the Marketplace',
            'body' => [
                'LunaMart is a subscription-based classified platform where independent sellers advertise products and connect with buyers across Kenya.',
                'LunaMart does not process product payments or delivery. Buyers and sellers arrange transactions directly. The platform focuses on discovery, visibility, and secure enquiry messaging.',
                'LunaMart is an initiative linked to the Forum for Onagi Development (FOD) community empowerment movement.',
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
                'Never share banking PINs or passwords. Product payments happen outside LunaMart.',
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
            'updated' => '28 November 2026',
            'body' => [
                'These Terms and Conditions ("Terms") govern your use of LunaMart operated under the Forum for Onagi Development (FOD). By registering as a seller or using the platform, you agree to these Terms.',
                'Eligibility. You must be at least 18 years old and able to enter a binding contract under Kenyan law. Business sellers must have authority to bind the business they represent.',
                'Your account. You are responsible for your login credentials and for all activity under your account. Provide accurate seller profile, location, and listing information and keep it up to date.',
                'Listings and conduct. You may list only lawful products and services permitted in Kenya. Do not post misleading prices, counterfeit goods, stolen property, illegal services, hate speech, or content that infringes others\' rights. LunaMart may moderate, reject, or remove listings and suspend accounts that breach these Terms or applicable law.',
                'Transactions. LunaMart is a classified and enquiry platform. We do not process product payments, escrow, or delivery between buyers and sellers unless we explicitly state otherwise in writing. You transact at your own risk; verify buyers or sellers before payment or handover.',
                'Fees. Subscription or listing fees may apply as shown on the Subscription plans page. During pilot phases, free tiers may apply subject to change with reasonable notice.',
                'Intellectual property. You retain rights in your listing content. You grant LunaMart a non-exclusive licence to display, promote, and cache your content to operate the marketplace.',
                'Privacy. Our Privacy Policy explains how we handle personal data. Public visibility settings on your profile (such as phone or email) control what visitors see when you enable them.',
                'Limitation of liability. To the fullest extent permitted by law, LunaMart and FOD are not liable for indirect losses, user disputes, or offline transactions. The platform is provided "as is" during pilot and launch phases.',
                'Governing law. These Terms are governed by the laws of Kenya. Disputes should first be raised via platform contact channels.',
                'Changes. We may update these Terms. Material changes will be reflected on this page with an updated date. Continued use after changes constitutes acceptance.',
                'Contact. For marketplace legal or policy questions, email support@onagidev.net.',
            ],
        ],
        'privacy' => [
            'title' => 'Privacy Policy',
            'heading' => 'Privacy Policy',
            'updated' => '28 November 2026',
            'body' => [
                'This Privacy Policy describes how LunaMart collects, uses, and shares personal information when you use the marketplace.',
                'Data we collect. Account data (name, email, phone), seller profile (business name, location, optional WhatsApp and website, visibility preferences), listings (descriptions, photos, prices, locations), messages sent through the enquiry inbox, and technical data (device, browser, IP address, logs) needed for security and operation.',
                'How we use data. To create and manage your account, publish listings, route enquiries, show optional public contact details you enable, improve the service, prevent fraud, and comply with law.',
                'What may be public. Your display name, shop profile, listings, and any contact fields you mark as public (such as phone number on listings or email on your shop) may be visible to visitors. Messages are visible to conversation participants.',
                'Legal bases. We process data to perform our contract with you, for legitimate interests (security, analytics, moderation), and where required by law. Where consent applies (for example optional marketing in future), you may withdraw consent.',
                'Sharing. We do not sell personal data. We may share data with hosting providers, email and messaging infrastructure, and authorities when required by law. Buyers and sellers see information needed to complete enquiries.',
                'Retention. We keep account and listing data while your account is active and for a reasonable period after deletion for backups, disputes, and legal obligations.',
                'Security. We use technical and organisational measures to protect data. No online service is completely secure; protect your password and report suspicious access.',
                'Your rights. Subject to Kenyan law (including the Data Protection Act, 2019), you may request access, correction, or deletion of your personal data by contacting support@onagidev.net.',
                'Cookies. We use essential cookies and similar technologies for login sessions and preferences (such as theme). Additional analytics may be added with notice on this page.',
                'Children. LunaMart is not directed at children under 18.',
                'Changes. We may update this policy. The "Last updated" date on this page will change when we do.',
                'Contact. Data protection enquiries: support@onagidev.net.',
            ],
        ],
        'faqs' => [
            'title' => 'FAQs',
            'heading' => 'Frequently Asked Questions',
            'body' => [
                'Is buying free? Yes. Browsing and enquiries are free for buyers.',
                'Does LunaMart handle product payments? No. Payments are arranged between buyer and seller.',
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