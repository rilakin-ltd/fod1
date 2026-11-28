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
    <a href="{{ auth()->check() ? route('marketplace.saved.index') : route('marketplace.login') }}" class="{{ str_contains($routeName, 'saved') ? 'is-active' : '' }}">
        <i data-lucide="bookmark" style="width:20px;height:20px;"></i>
        Library
    </a>
    <a href="{{ auth()->check() ? route('marketplace.inbox.index') : route('marketplace.login') }}" class="mp-mobile-nav-inbox {{ str_contains($routeName, 'inbox') ? 'is-active' : '' }}">
        <span class="mp-mobile-nav-icon-wrap mp-inbox-nav-badge-slot" data-mp-inbox-badge-slot="mobile">
            <i data-lucide="inbox" style="width:20px;height:20px;"></i>
            @auth
                @include('marketplace.partials.inbox-unread-badge', ['badgeClass' => 'mp-inbox-unread-badge--mobile'])
            @endauth
        </span>
        Inbox
    </a>
    <a href="{{ auth()->check() ? route('marketplace.account') : route('marketplace.login') }}" class="{{ str_contains($routeName, 'account') ? 'is-active' : '' }}">
        <i data-lucide="user" style="width:20px;height:20px;"></i>
        Account
    </a>
</nav>