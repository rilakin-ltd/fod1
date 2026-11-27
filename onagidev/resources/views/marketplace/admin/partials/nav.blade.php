<aside class="mp-seller-nav mp-admin-nav" aria-label="Administration">
    <div class="mp-seller-nav-profile">
        <p class="mp-seller-nav-eyebrow">Platform admin</p>
        <p class="mp-seller-nav-name">{{ auth()->user()->name }}</p>
        <p class="mp-seller-nav-meta">Oversight &amp; catalogue</p>
        <span class="mp-seller-badge">Administrator</span>
    </div>

    <nav class="mp-seller-nav-links">
        <a href="{{ route('marketplace.admin.dashboard') }}" class="{{ request()->routeIs('marketplace.admin.dashboard') ? 'is-active' : '' }}">Overview</a>
        <a href="{{ route('marketplace.admin.listings.pending') }}" class="{{ request()->routeIs('marketplace.admin.listings.*') ? 'is-active' : '' }}">Pending listings</a>
        <a href="{{ route('marketplace.admin.categories.index') }}" class="{{ request()->routeIs('marketplace.admin.categories.*') ? 'is-active' : '' }}">Category catalogue</a>
        <a href="{{ route('marketplace.products.index') }}" target="_blank" rel="noopener">Browse marketplace</a>
        <a href="{{ route('marketplace.account') }}">Your account</a>
    </nav>
</aside>