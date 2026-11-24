@php
    $routeName = request()->route()?->getName() ?? '';
@endphp
<nav class="mp-mobile-nav" aria-label="Quick navigation">
    <a href="{{ route('marketplace.home') }}" class="{{ $routeName === 'marketplace.home' ? 'is-active' : '' }}">
        <i data-lucide="home" style="width:20px;height:20px;"></i>
        Home
    </a>
    <a href="{{ route('marketplace.categories.index') }}" class="{{ str_contains($routeName, 'categories') ? 'is-active' : '' }}">
        <i data-lucide="layout-grid" style="width:20px;height:20px;"></i>
        Categories
    </a>
    <a href="{{ route('marketplace.login') }}" class="{{ $routeName === 'marketplace.login' ? 'is-active' : '' }}">
        <i data-lucide="bookmark" style="width:20px;height:20px;"></i>
        Saved
    </a>
    <a href="{{ route('marketplace.login') }}" class="{{ str_contains($routeName, 'login') ? 'is-active' : '' }}">
        <i data-lucide="inbox" style="width:20px;height:20px;"></i>
        Inbox
    </a>
    <a href="{{ route('marketplace.login') }}" class="">
        <i data-lucide="user" style="width:20px;height:20px;"></i>
        Account
    </a>
</nav>