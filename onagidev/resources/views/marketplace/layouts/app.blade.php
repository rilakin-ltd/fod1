<!DOCTYPE html>
<html lang="en">
<head>
    @include('marketplace.partials.head')
</head>
<body class="mp-body">
    @include('marketplace.partials.header')

    <main class="mp-main" id="main">
        @yield('content')
    </main>

    @include('marketplace.partials.footer')
    @include('marketplace.partials.mobile-nav')

    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <script>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
    @include('marketplace.partials.password-toggle-script')
    @include('partials.theme-script')
    @stack('scripts')
</body>
</html>