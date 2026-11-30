@extends('marketplace.layouts.app')

@section('content')
    <section class="mp-hero">
        <div class="mp-container">
            <h1>{{ config('marketplace.tagline') }}</h1>
            <p class="mp-tagline">Find products, equipment and businesses across Kenya.</p>

            <p class="mp-hero-org" style="font-size:0.85rem;color:rgba(255,255,255,0.5);margin-bottom:1rem;">
                {{ config('marketplace.name') }}
            </p>

            <div class="mp-hero-search">
                <form action="{{ route('marketplace.products.index') }}" method="get" style="display:flex;flex:1;flex-direction:column;gap:0.65rem;width:100%;">
                    <input type="search" name="q" class="mp-input" placeholder="What are you looking for?" aria-label="Search">
                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:0.75rem;justify-content:space-between;">
                        <span class="mp-location-pill">
                            <i data-lucide="map-pin" style="width:16px;height:16px;"></i>
                            All locations in Kenya
                        </span>
                        <button type="submit" class="mp-btn mp-btn-primary">Search</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section class="mp-section">
        <div class="mp-container">
            <div class="mp-section-head">
                <h2>Browse categories</h2>
                <a href="{{ route('marketplace.categories.index') }}">View all</a>
            </div>
            <div class="mp-categories mp-categories--home-featured">
                @foreach ($categories as $category)
                    <a href="{{ route('marketplace.categories.show', $category['slug']) }}" class="mp-category-card">
                        <i data-lucide="{{ $category['icon'] }}" style="width:22px;height:22px;"></i>
                        {{ $category['name'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mp-section mp-section-alt">
        <div class="mp-container">
            <div class="mp-section-head">
                <h2>Recently listed products</h2>
                <a href="{{ route('marketplace.products.index') }}">View all</a>
            </div>
            @if ($recentListings->isEmpty())
                <div class="mp-empty">No listings yet.</div>
            @else
                <div class="mp-listings">
                    @foreach ($recentListings as $listing)
                        @include('marketplace.partials.listing-card', ['listing' => $listing])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="mp-section">
        <div class="mp-container">
            <div class="mp-section-head">
                <h2>Popular shops, retailers &amp; producers</h2>
                <a href="{{ route('marketplace.shops.index') }}">View all sellers</a>
            </div>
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

    <section class="mp-section mp-section-alt">
        <div class="mp-container">
            <div class="mp-section-head">
                <h2>Popular service providers</h2>
                <a href="{{ route('marketplace.shops.index') }}">View all sellers</a>
            </div>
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

    <section class="mp-section">
        <div class="mp-container">
            <div class="mp-cta">
                <h3>Have something to sell?</h3>
                <p>Create an account and list your products for free during our launch.</p>
                <a href="{{ route('marketplace.register') }}" class="mp-btn mp-btn-primary">Get started</a>
            </div>
        </div>
    </section>
@endsection