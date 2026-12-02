<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', config('marketplace.seo.locale', 'en-KE')) }}">
<head>
    @include('marketplace.partials.head')
    @include('marketplace.partials.page-transitions')
</head>
<body class="mp-body @if (request()->routeIs('marketplace.products.index')) mp-products-browse @endif @if (request()->routeIs('marketplace.login', 'marketplace.register', 'marketplace.verify-email')) mp-body--auth @endif">
    @include('marketplace.partials.header')

    <main class="mp-main" id="main">
        <div class="mp-page-shell">
            @yield('content')
        </div>
    </main>

    @unless (request()->routeIs([
        'marketplace.account',
        'marketplace.account.*',
        'marketplace.inbox.*',
        'marketplace.seller.*',
        'marketplace.admin.*',
        'marketplace.saved.index',
    ]))
        @include('marketplace.partials.footer')
    @endunless
    @include('marketplace.partials.mobile-nav')
    @include('marketplace.partials.overlay-motion-script')
    @include('marketplace.partials.share-sheet')

    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <script{!! $cspScriptAttr ?? '' !!}>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
    @include('marketplace.partials.password-toggle-script')
    @include('marketplace.partials.inbox-nav-unread-script')
    @include('partials.theme-script')
    @include('marketplace.partials.listing-gallery-script')
    @stack('scripts')
    <script{!! $cspScriptAttr ?? '' !!}>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
</body>
</html>