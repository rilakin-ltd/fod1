<header class="mp-header">
    <div class="mp-container mp-header-inner">
        <a href="{{ route('marketplace.home') }}" class="mp-brand">
            <strong>{{ config('marketplace.short_name') }}</strong>
            <span>{{ config('marketplace.organization.parent_short') }} Marketplace</span>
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
                <a href="{{ route('marketplace.saved.index') }}" class="mp-btn mp-btn-outline">Library</a>
                <a href="{{ route('marketplace.inbox.index') }}" class="mp-btn mp-btn-outline">
                    Inbox
                    @if (!empty($inboxUnreadCount) && $inboxUnreadCount > 0)
                        ({{ $inboxUnreadCount }})
                    @endif
                </a>
                <a href="{{ route('marketplace.account') }}" class="mp-btn mp-btn-outline">Account</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('marketplace.admin.dashboard') }}" class="mp-btn mp-btn-outline">Admin</a>
                @elseif (auth()->user()->hasSellerAccess())
                    <a href="{{ route('marketplace.seller.dashboard') }}" class="mp-btn mp-btn-outline">Dashboard</a>
                @endif
            @else
                <a href="{{ route('marketplace.login') }}" class="mp-btn mp-btn-outline">Sign in</a>
            @endauth
            @include('partials.theme-toggle')
            <a href="{{ route('marketplace.sell') }}" class="mp-btn mp-btn-primary">
                <i data-lucide="plus" style="width:16px;height:16px;"></i>
                {{ auth()->check() && auth()->user()->hasSellerAccess() ? 'Sell' : 'Start selling' }}
            </a>
        </div>
    </div>
</header>