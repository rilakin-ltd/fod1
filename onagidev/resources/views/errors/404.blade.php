@php
    $host = request()->getHost();
    $routing = config('domains.routing_enabled');
    $marketplaceHost = config('domains.marketplace');
    $landingHost = config('domains.landing');
    $useMarketplace = $routing
        ? $host === $marketplaceHost
        : str_starts_with(trim(request()->path(), '/'), trim(config('domains.marketplace_path_prefix', 'marketplace'), '/'));
    $useLanding = $routing && $host === $landingHost;
    $homeUrl = $useLanding
        ? config('domains.landing_url')
        : ($useMarketplace ? config('domains.marketplace_url') : url('/'));
@endphp

@if ($useMarketplace)
    @extends('marketplace.layouts.app')

    @section('content')
        <section class="mp-empty" style="padding: 3rem 0; text-align: center;">
            <h1 style="font-size: 1.75rem; margin-bottom: 0.5rem;">Page not found</h1>
            <p style="margin-bottom: 1.25rem; opacity: 0.85;">This page does not exist or may have moved.</p>
            <a href="{{ $homeUrl }}" class="mp-btn mp-btn-primary">Back to marketplace home</a>
        </section>
    @endsection
@else
    <!DOCTYPE html>
    <html lang="en-KE">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Page not found</title>
        @include('partials.theme-init')
        @include('partials.brand-font')
        <style>
            body { font-family: system-ui, sans-serif; margin: 0; min-height: 100vh; display: grid; place-items: center; background: #081C15; color: #f8fafc; padding: 1.5rem; text-align: center; }
            a { color: #86efac; }
        </style>
    </head>
    <body>
        <div>
            <h1>Page not found</h1>
            <p>This page does not exist or may have moved.</p>
            <p><a href="{{ $homeUrl }}">Go to {{ $useLanding ? 'FOD home' : 'home' }}</a></p>
        </div>
    </body>
    </html>
@endif