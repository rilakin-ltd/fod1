@php
    $landingUrl = rtrim(config('domains.landing_url'), '/');
@endphp
<footer class="mp-footer">
    <div class="mp-container">
        <div class="mp-footer-grid">
            <div>
                <h4>Marketplace</h4>
                <ul>
                    <li><a href="{{ route('marketplace.home') }}">Home</a></li>
                    <li><a href="{{ route('marketplace.products.index') }}">All products</a></li>
                    <li><a href="{{ route('marketplace.categories.index') }}">Categories</a></li>
                    <li><a href="{{ route('marketplace.shops.index') }}">Shops</a></li>
                    <li><a href="{{ route('marketplace.locations.index') }}">Locations</a></li>
                </ul>
            </div>
            <div>
                <h4>Sellers</h4>
                <ul>
                    <li><a href="{{ route('marketplace.sell') }}">Post a product</a></li>
                    <li><a href="{{ route('marketplace.pages.show', 'plans') }}">Subscription plans</a></li>
                    <li><a href="{{ route('marketplace.pages.show', 'how-it-works') }}">How it works</a></li>
                </ul>
            </div>
            <div>
                <h4>Information</h4>
                <ul>
                    <li><a href="{{ route('marketplace.pages.show', 'about') }}">About {{ config('marketplace.short_name') }}</a></li>
                    <li><a href="{{ $landingUrl }}">FOD website</a></li>
                    <li><a href="{{ route('marketplace.pages.show', 'safety') }}">Safety centre</a></li>
                    <li><a href="{{ route('marketplace.pages.show', 'contact') }}">Contact</a></li>
                    <li><a href="{{ route('marketplace.pages.show', 'terms') }}">Terms</a></li>
                    <li><a href="{{ route('marketplace.pages.show', 'privacy') }}">Privacy</a></li>
                </ul>
            </div>
        </div>
        <p class="mp-footer-copy">
            &copy; {{ date('Y') }} {{ config('marketplace.name') }}.
            Product transactions are arranged directly between buyers and sellers.
        </p>
    </div>
</footer>