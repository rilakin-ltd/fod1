@php
    /** @var \App\Models\SellerProfile $seller */
    $unread = \App\Support\Marketplace\InboxStats::unreadCount(auth()->user());
@endphp
<aside class="mp-seller-nav" aria-label="Seller workspace">
    <div class="mp-seller-nav-profile">
        <p class="mp-seller-nav-eyebrow">Seller workspace</p>
        <p class="mp-seller-nav-name">{{ $seller->display_name }}</p>
        <p class="mp-seller-nav-meta">{{ $seller->seller_type->label() }} · {{ $seller->town }}</p>
        @if ($seller->isServiceOriented())
            <span class="mp-seller-badge">Services enabled</span>
        @endif
    </div>
    <nav class="mp-seller-nav-links">
        <a href="{{ route('marketplace.seller.dashboard') }}" class="{{ request()->routeIs('marketplace.seller.dashboard') ? 'is-active' : '' }}">Dashboard</a>
        <a href="{{ route('marketplace.seller.branding.edit') }}" class="{{ request()->routeIs('marketplace.seller.branding.*') ? 'is-active' : '' }}">Shop branding</a>
        <a href="{{ route('marketplace.seller.listings.index') }}" class="{{ request()->routeIs('marketplace.seller.listings.*') ? 'is-active' : '' }}">All listings</a>
        <a href="{{ route('marketplace.seller.listings.create') }}">Post a product</a>
        <a href="{{ route('marketplace.seller.listings.create', ['offer' => 'service']) }}">Offer a service</a>
        <a href="{{ route('marketplace.inbox.index') }}">
            Inbox
            @if ($unread > 0)
                <span class="mp-seller-nav-badge">{{ $unread }}</span>
            @endif
        </a>
        <a href="{{ route('marketplace.shops.show', $seller->slug) }}" target="_blank" rel="noopener">Public profile</a>
    </nav>
</aside>