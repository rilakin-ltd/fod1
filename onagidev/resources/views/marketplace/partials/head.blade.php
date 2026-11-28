@php
    $mpName = config('marketplace.short_name');
    $title = ($pageTitle ?? null) ? $pageTitle . ' | ' . $mpName : config('marketplace.seo.default_title');
    $description = $pageDescription ?? config('marketplace.seo.default_description');
    $canonical = $canonicalUrl ?? url()->current();
@endphp
<meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
@include('partials.theme-init')
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<meta name="robots" content="{{ config('marketplace.seo.robots') }}">
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ $canonical }}">
@include('partials.brand-font')
<meta name="theme-color" content="#1B4332">
@include('marketplace.partials.styles')
@include('partials.theme-styles')
@stack('head')