@php
    use App\Support\Marketplace\MarketplaceSeo;

    $mpName = (string) config('marketplace.short_name', 'LunaMart');
    $siteName = (string) config('marketplace.seo.site_name', config('marketplace.name'));
    $title = ($pageTitle ?? null)
        ? MarketplaceSeo::title($pageTitle)
        : (string) config('marketplace.seo.default_title');
    $description = MarketplaceSeo::clip(
        $pageDescription ?? (string) config('marketplace.seo.default_description'),
        165
    );
    $canonical = $canonicalUrl ?? url()->current();
    $robots = $pageRobots ?? (string) config('marketplace.seo.robots', 'index, follow');
    $ogType = $ogType ?? 'website';
    $ogImage = isset($ogImage)
        ? MarketplaceSeo::absoluteUrl($ogImage)
        : MarketplaceSeo::defaultImage();
    $ogImageAlt = $ogImageAlt ?? (string) config('marketplace.seo.og_image_alt', config('marketplace.tagline'));
    $ogImageWidth = (int) ($ogImageWidth ?? config('marketplace.seo.og_image_width', 1200));
    $ogImageHeight = (int) ($ogImageHeight ?? config('marketplace.seo.og_image_height', 630));
    $ogLocale = str_replace('_', '-', (string) config('marketplace.seo.locale', 'en_KE'));
    $twitterSite = (string) config('marketplace.seo.twitter_site', '');
@endphp
<meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
@include('partials.theme-init')
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $canonical }}">
<link rel="icon" href="{{ MarketplaceSeo::publicAsset(config('marketplace.favicon'), 'images/lunamart-favicon-32.png') }}" type="image/png" sizes="32x32">
<link rel="icon" href="{{ MarketplaceSeo::publicAsset(config('marketplace.favicon_16'), 'images/lunamart-favicon-16.png') }}" type="image/png" sizes="16x16">
<link rel="apple-touch-icon" href="{{ MarketplaceSeo::publicAsset(config('marketplace.favicon_apple'), 'images/apple-touch-icon.png') }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:secure_url" content="{{ $ogImage }}">
<meta property="og:image:width" content="{{ $ogImageWidth }}">
<meta property="og:image:height" content="{{ $ogImageHeight }}">
<meta property="og:image:alt" content="{{ $ogImageAlt }}">
<meta property="og:locale" content="{{ $ogLocale }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $ogImage }}">
<meta name="twitter:image:alt" content="{{ $ogImageAlt }}">
@if ($twitterSite !== '')
    <meta name="twitter:site" content="{{ $twitterSite }}">
@endif
@include('partials.brand-font')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<meta name="theme-color" content="#f8fafd">
@include('marketplace.partials.structured-data')
@include('marketplace.partials.styles')
@include('partials.theme-styles')
@stack('head')