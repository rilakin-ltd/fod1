<?php

return [

    'site_name' => 'Forum for Onagi Development',
    'site_name_short' => 'FOD',
    'site_url' => env('LANDING_URL', 'https://www.onagidev.net'),
    'locale' => 'en_KE',
    'theme_color' => '#0f172a',
    'default_image' => 'landingpage/imgs/brian-kungu-rmvuk5sWP7c-unsplash.jpg',

    'organization' => [
        'name' => 'Forum for Onagi Development',
        'alternate_name' => 'FOD',
        'legal_name' => 'Forum for Onagi Development & Rilakin International Limited',
        'description' => 'A community-oriented socioeconomic empowerment movement galvanizing the Onagi people across Nyanza counties and the global diaspora.',
        'founding_date' => '2017-12-22',
        'founding_location' => 'Enigma Resort, Kisumu, Kenya',
        'area_served' => [
            'Kisumu County',
            'Siaya County',
            'Migori County',
            'Homa Bay County',
            'Kenya Diaspora',
        ],
    ],

    'pages' => [

        'home' => [
            'title' => 'Forum for Onagi Development (FOD) | Buy Nyanza, Build Nyanza',
            'description' => 'FOD is a non-political community movement empowering the Onagi people across Kisumu, Siaya, Migori, Homa Bay and the diaspora. Explore our vision, dual-track capital model, sector clusters, county opportunities, and Members\' Welfare Fund.',
            'keywords' => 'Forum for Onagi Development, FOD, Onagi, Buy Nyanza Build Nyanza, Onagi First, Nyanza economic empowerment, Rilakin International, community development Kenya, Galamoro, welfare fund, Lake Region',
            'canonical' => '/',
            'og_type' => 'website',
            'image' => 'landingpage/imgs/brian-kungu-rmvuk5sWP7c-unsplash.jpg',
            'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
            'schema' => ['organization', 'website', 'webpage'],
            'priority' => 1.0,
            'changefreq' => 'weekly',
        ],

        'about' => [
            'title' => 'Who We Are | Forum for Onagi Development (FOD)',
            'description' => 'Discover FOD\'s adopted Galamoro vision, genesis story, FOD-Rilakin partnership, dual-track capital model, five pillars of development, governance structure, and legal registration roadmap for the Onagi community.',
            'keywords' => 'FOD about, Who We Are Onagi, Galamoro 2017, FOD Rilakin partnership, Onagi community governance, progressive inclusive resilient, Enigma Resort Kisumu, Onagi diaspora',
            'canonical' => '/about',
            'og_type' => 'article',
            'image' => 'landingpage/imgs/patrick-mcgregor-mSK1a8akc5I-unsplash.jpg',
            'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
            'schema' => ['organization', 'website', 'breadcrumb', 'aboutpage'],
            'priority' => 0.9,
            'changefreq' => 'monthly',
        ],

    ],

];
