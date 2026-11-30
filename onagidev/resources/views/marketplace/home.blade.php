@extends('marketplace.layouts.app')

@php
    use App\Support\Marketplace\MarketplaceSeo;

    $pageDescription = MarketplaceSeo::clip(
        'Browse products, machinery, farm supplies, and professional services from sellers in every Kenyan county. List free during the FODM launch.'
    );
    $canonicalUrl = route('marketplace.home', absolute: true);
    $structuredData = [
        MarketplaceSeo::websiteSchema(),
        MarketplaceSeo::organizationGraph(),
    ];
@endphp

@section('content')
    <section class="mp-hero" aria-labelledby="mp-home-hero-heading">
        <div class="mp-container">
            <h1 id="mp-home-hero-heading">{{ config('marketplace.tagline') }}</h1>
            <p class="mp-tagline">{{ config('marketplace.subtagline') }}</p>

            <p class="mp-hero-org" style="font-size:0.85rem;color:rgba(255,255,255,0.5);margin-bottom:1rem;">
                {{ config('marketplace.name') }}
            </p>

            <div class="mp-hero-search">
                <form action="{{ route('marketplace.products.index') }}" method="get" class="mp-hero-search-form">
                    <input
                        type="search"
                        name="q"
                        class="mp-input"
                        placeholder="What are you looking for?"
                        aria-label="Search products"
                        enterkeyhint="search"
                    >
                </form>
            </div>
        </div>
    </section>

    <section class="mp-section" aria-labelledby="mp-home-categories-heading">
        <div class="mp-container">
            <header class="mp-section-head">
                <h2 id="mp-home-categories-heading">Browse categories</h2>
                <a href="{{ route('marketplace.categories.index') }}">View all</a>
            </header>
            <nav class="mp-categories mp-categories--home-featured" aria-label="Featured categories">
                @foreach ($categories as $category)
                    <a href="{{ route('marketplace.categories.show', $category['slug']) }}" class="mp-category-card">
                        <i data-lucide="{{ $category['icon'] }}" style="width:22px;height:22px;"></i>
                        {{ $category['name'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </section>

    <section class="mp-section mp-section-alt" aria-labelledby="mp-home-recent-heading">
        <div class="mp-container">
            <header class="mp-section-head">
                <h2 id="mp-home-recent-heading">Recently listed products</h2>
                <a href="{{ route('marketplace.products.index') }}">View all</a>
            </header>
            @if ($recentListings->isEmpty())
                <p class="mp-empty" role="status">No listings yet.</p>
            @else
                <div class="mp-listings" role="list">
                    @foreach ($recentListings as $listing)
                        @include('marketplace.partials.listing-card', ['listing' => $listing])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="mp-section" aria-labelledby="mp-home-retailers-heading">
        <div class="mp-container">
            <header class="mp-section-head">
                <h2 id="mp-home-retailers-heading">Popular shops, retailers &amp; producers</h2>
                <a href="{{ route('marketplace.shops.index') }}">View all sellers</a>
            </header>
            <p class="mp-section-lead">Ranked by listings, product views, and star reviews.</p>
            @if ($popularRetailers->isEmpty())
                <div class="mp-empty">No product sellers to show yet.</div>
            @else
                <div class="mp-popular-sellers">
                    @foreach ($popularRetailers as $seller)
                        @include('marketplace.partials.popular-seller-card', ['seller' => $seller])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="mp-section mp-section-alt" aria-labelledby="mp-home-services-heading">
        <div class="mp-container">
            <header class="mp-section-head">
                <h2 id="mp-home-services-heading">Popular service providers</h2>
                <a href="{{ route('marketplace.shops.index') }}">View all sellers</a>
            </header>
            <p class="mp-section-lead">Consultants and service listings with the strongest engagement and ratings.</p>
            @if ($popularServiceProviders->isEmpty())
                <div class="mp-empty">No service providers to show yet.</div>
            @else
                <div class="mp-popular-sellers">
                    @foreach ($popularServiceProviders as $seller)
                        @include('marketplace.partials.popular-seller-card', ['seller' => $seller])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="mp-section" aria-labelledby="mp-home-cta-heading">
        <div class="mp-container">
            <aside class="mp-cta">
                <h2 id="mp-home-cta-heading">Have something to sell?</h2>
                <p>Create an account and list your products for free during our launch.</p>
                <a href="{{ route('marketplace.register') }}" class="mp-btn mp-btn-primary">Get started</a>
            </aside>
        </div>
    </section>
@endsection