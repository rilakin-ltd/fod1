@php
    $seoConfig = config('seo');
    $pageKey = $seoPage ?? 'home';
    $page = $seoConfig['pages'][$pageKey] ?? $seoConfig['pages']['home'];
    $org = $seoConfig['organization'];

    $siteName = $seoConfig['site_name'];
    $title = $page['title'];
    $description = $page['description'];
    $keywords = $page['keywords'] ?? '';
    $canonical = url($page['canonical'] ?? '/');
    $robots = $page['robots'] ?? 'index, follow';
    $ogType = $page['og_type'] ?? 'website';
    $ogImage = asset($page['image'] ?? $seoConfig['default_image']);
    $locale = str_replace('_', '-', $seoConfig['locale'] ?? 'en-KE');
    $themeColor = $seoConfig['theme_color'] ?? '#0f172a';
    $schemaTypes = $page['schema'] ?? ['organization', 'webpage'];

    $schemaGraph = [];

    $schemaGraph[] = [
        '@type' => 'Organization',
        '@id' => url('/') . '#organization',
        'name' => $org['name'],
        'alternateName' => $org['alternate_name'],
        'url' => url('/'),
        'logo' => asset($seoConfig['default_image']),
        'image' => $ogImage,
        'description' => $org['description'],
        'foundingDate' => $org['founding_date'],
        'foundingLocation' => [
            '@type' => 'Place',
            'name' => $org['founding_location'],
        ],
        'areaServed' => array_map(fn ($area) => ['@type' => 'AdministrativeArea', 'name' => $area], $org['area_served']),
        'sameAs' => array_filter([
            config('seo.site_url'),
        ]),
    ];

    if (in_array('website', $schemaTypes, true)) {
        $schemaGraph[] = [
            '@type' => 'WebSite',
            '@id' => url('/') . '#website',
            'url' => url('/'),
            'name' => $siteName,
            'description' => $org['description'],
            'publisher' => ['@id' => url('/') . '#organization'],
            'inLanguage' => $locale,
        ];
    }

    if (in_array('breadcrumb', $schemaTypes, true)) {
        $schemaGraph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $canonical . '#breadcrumb',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Home',
                    'item' => url('/'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => 'Who We Are',
                    'item' => url('/about'),
                ],
            ],
        ];
    }

    $webPageType = in_array('aboutpage', $schemaTypes, true) ? 'AboutPage' : 'WebPage';
    $webPage = [
        '@type' => $webPageType,
        '@id' => $canonical . '#webpage',
        'url' => $canonical,
        'name' => $title,
        'description' => $description,
        'about' => ['@id' => url('/') . '#organization'],
        'inLanguage' => $locale,
    ];

    if (in_array('website', $schemaTypes, true)) {
        $webPage['isPartOf'] = ['@id' => url('/') . '#website'];
    }

    $schemaGraph[] = $webPage;

    $jsonLd = [
        '@context' => 'https://schema.org',
        '@graph' => $schemaGraph,
    ];
@endphp

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
@if($keywords)
<meta name="keywords" content="{{ $keywords }}">
@endif
<meta name="author" content="{{ $siteName }}">
<meta name="robots" content="{{ $robots }}">
<meta name="googlebot" content="{{ $robots }}">
<meta name="theme-color" content="{{ $themeColor }}">
<link rel="canonical" href="{{ $canonical }}">

<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">

<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:alt" content="{{ $siteName }}: community socioeconomic empowerment in Nyanza, Kenya">
<meta property="og:locale" content="{{ $seoConfig['locale'] }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $ogImage }}">
<meta name="twitter:image:alt" content="{{ $siteName }}: community socioeconomic empowerment in Nyanza, Kenya">

@if($pageKey === 'home')
<link rel="preload" as="image" href="/{{ ltrim($page['image'] ?? $seoConfig['default_image'], '/') }}" fetchpriority="high">
@endif

<script type="application/ld+json"{!! $cspScriptAttr ?? '' !!}>{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
