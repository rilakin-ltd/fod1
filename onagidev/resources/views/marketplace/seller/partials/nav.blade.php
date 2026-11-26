@php
    /** @var \App\Models\SellerProfile $seller */
    use App\Support\Marketplace\SellerAccess;
    $user = auth()->user();
    $unread = \App\Support\Marketplace\InboxStats::unreadCount($user);
    $shops = SellerAccess::accessibleProfiles($user);
    $isOwner = SellerAccess::isOwner($user, $seller);
@endphp
<aside class="mp-seller-nav" aria-label="Seller workspace">
    <div class="mp-seller-nav-profile">
        <p class="mp-seller-nav-eyebrow">Seller workspace</p>
        <p class="mp-seller-nav-name">{{ $seller->display_name }}</p>
        <p class="mp-seller-nav-meta">{{ $seller->seller_type->label() }} · {{ $seller->town }}</p>
        @if (! $isOwner)
            <span class="mp-seller-badge">Team member</span>
        @elseif ($seller->isServiceOriented())
            <span class="mp-seller-badge">Services enabled</span>
        @endif
    </div>

    @if ($shops->count() > 1)
        <form method="post" action="{{ route('marketplace.seller.workspace.switch') }}" class="mp-seller-workspace-switch">
            @csrf
            <label for="seller_profile_id" class="mp-seller-nav-eyebrow">Active shop</label>
            <select
                id="seller_profile_id"
                name="seller_profile_id"
                class="mp-input"
                onchange="this.form.submit()"
            >
                @foreach ($shops as $shop)
                    <option value="{{ $shop->id }}" @selected($shop->id === $seller->id)>{{ $shop->display_name }}</option>
                @endforeach
            </select>
        </form>
    @endif

    <nav class="mp-seller-nav-links">
        <a href="{{ route('marketplace.seller.dashboard') }}" class="{{ request()->routeIs('marketplace.seller.dashboard') ? 'is-active' : '' }}">Dashboard</a>
        <a href="{{ route('marketplace.seller.listings.index') }}" class="{{ request()->routeIs('marketplace.seller.listings.*') ? 'is-active' : '' }}">All listings</a>
        <a href="{{ route('marketplace.seller.listings.create') }}">Post a product</a>
        <a href="{{ route('marketplace.seller.listings.create', ['offer' => 'service']) }}">Offer a service</a>
        <a href="{{ route('marketplace.seller.branding.edit') }}" class="{{ request()->routeIs('marketplace.seller.branding.*') ? 'is-active' : '' }}">Shop branding</a>
        <a href="{{ route('marketplace.seller.team.index') }}" class="{{ request()->routeIs('marketplace.seller.team.*') ? 'is-active' : '' }}">Shop team</a>
        <a href="{{ route('marketplace.inbox.index') }}">
            Inbox
            @if ($unread > 0)
                <span class="mp-seller-nav-badge">{{ $unread }}</span>
            @endif
        </a>
        <a href="{{ route('marketplace.shops.show', $seller->slug) }}" target="_blank" rel="noopener">Public profile</a>
    </nav>
</aside>