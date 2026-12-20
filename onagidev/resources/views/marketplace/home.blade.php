@extends('marketplace.layouts.app')

@php
    use App\Support\Marketplace\MarketplaceSeo;

    $pageDescription = MarketplaceSeo::clip(
        'Browse products, machinery, farm supplies, and professional services from sellers in every Kenyan county. List free during the LunaMart launch.'
    );
    $canonicalUrl = MarketplaceSeo::marketplaceRoute('marketplace.home');
    $ogImage = MarketplaceSeo::defaultImage();
    $ogImageAlt = (string) config('marketplace.seo.og_image_alt');
    $structuredData = [
        MarketplaceSeo::websiteSchema(),
        MarketplaceSeo::organizationGraph(),
        MarketplaceSeo::webPageSchema(
            (string) config('marketplace.seo.default_title'),
            (string) config('marketplace.seo.default_description'),
            $canonicalUrl,
        ),
    ];
@endphp

@section('content')
    @php
        $heroListing = $recentListings->first();
        if ($heroListing) {
            $heroListing->loadMissing(['images', 'sellerProfile']);
            $heroUrls = $heroListing->images->sortBy('sort_order')->map(fn ($img) => $img->url());
            $heroCover = $heroUrls->first() ?? $heroListing->coverUrl();
        }
    @endphp
    <section class="mp-hero mp-hero--trust" aria-labelledby="mp-home-hero-heading">
        <div class="mp-container mp-hero-grid">
            <div class="mp-hero-content">
                <h1 id="mp-home-hero-heading">
                    Shop with <em>total confidence.</em>
                </h1>
                <p class="mp-tagline">
                    {{ config('marketplace.name') }} connects buyers and sellers across Kenya.
                    Listings, messaging, and reviews - with clear safety guidance at every step.
                </p>
                <div class="mp-hero-actions">
                    <a href="{{ route('marketplace.products.index') }}" class="mp-btn mp-btn-primary mp-btn-hero">Start shopping securely</a>
                    <a href="{{ route('marketplace.pages.show', 'safety') }}" class="mp-btn mp-btn-outline mp-btn-hero">How protection works</a>
                </div>
                <p class="mp-hero-trust" role="note">
                    <span class="mp-hero-trust-stars" aria-hidden="true">
                        @for ($i = 0; $i < 5; $i++)
                            <i data-lucide="star" class="mp-hero-trust-star"></i>
                        @endfor
                    </span>
                    <span>Trusted marketplace · buyer-seller contact on your terms</span>
                </p>
            </div>
            @if ($heroListing && $heroCover)
                <aside class="mp-hero-visual" aria-label="Featured listing">
                    <div class="mp-hero-floating-pill mp-hero-floating-pill--1">
                        <span class="mp-hero-pill-dot" aria-hidden="true"></span>
                        Direct seller contact
                    </div>
                    <div class="mp-hero-floating-pill mp-hero-floating-pill--2">
                        <i data-lucide="shield-check" class="mp-hero-pill-icon" aria-hidden="true"></i>
                        Safety centre guides
                    </div>
                    <a href="{{ route('marketplace.products.show', $heroListing->slug) }}" class="mp-hero-card">
                        <div class="mp-hero-card-img">
                            <img src="{{ $heroCover }}" alt="{{ $heroListing->title }}" loading="eager" decoding="async">
                        </div>
                        <div class="mp-hero-card-row">
                            <div>
                                <div class="mp-hero-card-title">{{ $heroListing->title }}</div>
                                <div class="mp-hero-card-meta">
                                    @if ($heroListing->sellerProfile?->display_name)
                                        {{ $heroListing->sellerProfile->display_name }} · Listed on {{ config('marketplace.short_name') }}
                                    @else
                                        {{ $heroListing->metaLine() }}
                                    @endif
                                </div>
                            </div>
                            <div class="mp-hero-card-price">{{ $heroListing->formattedPrice() }}</div>
                        </div>
                    </a>
                </aside>
            @endif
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
            <aside class="mp-cta mp-cta--band">
                <h2 id="mp-home-cta-heading">Have something to sell?</h2>
                <p>Create an account and list your products for free during our launch.</p>
                <a href="{{ route('marketplace.register') }}" class="mp-btn mp-btn-primary mp-btn-hero">Get started</a>
            </aside>
        </div>
    </section>
@endsection