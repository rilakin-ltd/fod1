<header class="mp-header">
    <div class="mp-container mp-header-inner">
        <a href="{{ route('marketplace.home') }}" class="mp-brand">
            <strong>{{ config('marketplace.nav.title') }}</strong>
            <span>{{ config('marketplace.nav.subtitle') }}</span>
        </a>

        <div class="mp-header-search">
            <form action="{{ route('marketplace.products.index') }}" method="get" role="search">
                <input
                    type="search"
                    name="q"
                    class="mp-input"
                    placeholder="What are you looking for?"
                    value="{{ request('q') }}"
                    aria-label="Search products"
                >
                <button type="submit" class="mp-btn mp-btn-primary">Search</button>
            </form>
        </div>

        <div class="mp-header-actions">
            @auth
                <a href="{{ route('marketplace.inbox.index') }}" class="mp-header-nav-link mp-btn-with-icon mp-header-inbox-link">
                    <i data-lucide="inbox" class="mp-btn-icon" aria-hidden="true"></i>
                    <span>Inbox</span>
                    <span class="mp-inbox-nav-badge-slot" data-mp-inbox-badge-slot="header">
                        @include('marketplace.partials.inbox-unread-badge')
                    </span>
                </a>
                <a href="{{ route('marketplace.account') }}" class="mp-header-nav-link mp-btn-with-icon">
                    <i data-lucide="user" class="mp-btn-icon" aria-hidden="true"></i>
                    <span>Account</span>
                </a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('marketplace.admin.dashboard') }}" class="mp-header-nav-link">Admin</a>
                @elseif (auth()->user()->hasSellerAccess())
                    <a href="{{ route('marketplace.seller.dashboard') }}" class="mp-header-nav-link">Dashboard</a>
                @endif
            @else
                <a href="{{ route('marketplace.login') }}" class="mp-header-nav-link mp-btn mp-btn-primary mp-nav-cta">Sign in</a>
            @endauth
            @include('partials.theme-toggle')
        </div>
    </div>
</header>