@extends('marketplace.layouts.app')

@php
    use App\Support\Marketplace\MarketplaceSeo;

    $shopUser = $shop->user;
    $shopLabel = $shop->isServiceOriented() ? 'Service provider' : 'Shop';
    $pageTitle = $shop->display_name.' - '.$shopLabel.' in Kenya';
    $pageDescription = MarketplaceSeo::clip(
        $shop->description
            ?: $shop->display_name.' offers '.(int) ($shop->published_listings_count ?? 0).' listings'
                .($shop->county?->name ? ' in '.$shop->county->name.' County' : ' across Kenya')
                .'. '.$shop->seller_type->label().' on '.config('marketplace.short_name').'.'
    );
    $canonicalUrl = route('marketplace.shops.show', $shop->slug, absolute: true);
    $ogImage = $shop->publicCoverUrl() ?: $shop->publicAvatarUrl() ?: MarketplaceSeo::defaultImage();

    $breadcrumbItems = [
        ['name' => 'Home', 'url' => route('marketplace.home')],
        ['name' => 'Sellers', 'url' => route('marketplace.shops.index')],
        ['name' => $shop->display_name],
    ];
    $structuredData = [
        MarketplaceSeo::breadcrumbSchema($breadcrumbItems),
        MarketplaceSeo::sellerProfileSchema($shop),
    ];
    if ((int) request()->query('page', 1) === 1 && $listings->isNotEmpty()) {
        $structuredData[] = MarketplaceSeo::itemListFromListings(
            $listings,
            'Listings from '.$shop->display_name
        );
    }
    $avgRating = $shop->averageRating();
    $reviewCount = (int) ($shop->reviews_count ?? 0);
    $starsDisplay = $avgRating !== null && $reviewCount > 0 ? (float) $avgRating : 0.0;
    $canShowReviewCta = ! auth()->check() || auth()->id() !== $shop->user_id;
    $reviewCtaLabel = ($viewerShopReview ?? null) ? 'Edit review' : 'Review';
@endphp

@section('content')
    <section class="mp-section mp-shop-page" aria-labelledby="mp-shop-title">
        <div class="mp-container">
            @include('marketplace.partials.breadcrumb-nav', ['items' => $breadcrumbItems])

            @if ($shopUser)
                @include('marketplace.partials.profile-header', [
                    'profileUser' => $shopUser,
                    'sellerProfile' => $shop,
                    'displayName' => $shop->display_name,
                    'subtitle' => $shop->seller_type->label() . ' · ' . $shop->town . ', ' . ($shop->county?->name ?? '') . ', Kenya',
                    'averageRating' => null,
                    'reviewCount' => 0,
                    'headingId' => 'mp-shop-title',
                ])
            @else
                <h1 class="mp-page-title" id="mp-shop-title">{{ $shop->display_name }}</h1>
                <p style="color:var(--mp-muted);margin-bottom:0.75rem;">{{ $shop->town }}, {{ $shop->county?->name }}, Kenya</p>
            @endif

            <div class="mp-shop-stats-toolbar">
                <dl class="mp-shop-stats-bar">
                    <div>
                        <dt>Listings</dt>
                        <dd>{{ (int) ($shop->published_listings_count ?? 0) }}</dd>
                    </div>
                    <div>
                        <dt>Product views</dt>
                        <dd>{{ number_format((int) ($shop->total_views_sum ?? 0)) }}</dd>
                    </div>
                    <div>
                        <dt>Enquiries</dt>
                        <dd>{{ (int) ($shop->enquiries_count ?? 0) }}</dd>
                    </div>
                    <div class="mp-shop-stats-rating-cell">
                        <dt>Customer rating</dt>
                        <dd>
                            <div class="mp-shop-rating-inline">
                                @include('marketplace.partials.star-rating', [
                                    'rating' => $starsDisplay,
                                    'size' => 'sm',
                                    'label' => $reviewCount > 0
                                        ? number_format($starsDisplay, 1).' out of 5'
                                        : 'Not rated yet',
                                ])
                                @if ($canShowReviewCta)
                                    <button type="button" class="mp-shop-review-cta" data-mp-review-open>
                                        {{ $reviewCtaLabel }}
                                    </button>
                                @endif
                            </div>
                        </dd>
                    </div>
                </dl>
                <div class="mp-shop-stats-share">
                    @include('marketplace.partials.share-trigger', [
                        'url' => route('marketplace.shops.show', $shop->slug, absolute: true),
                        'title' => $shop->display_name,
                        'text' => $shop->display_name.' on '.config('marketplace.short_name'),
                        'class' => 'mp-save-btn mp-shop-stats-share-btn',
                        'iconOnly' => false,
                    ])
                </div>
            </div>

            @include('marketplace.partials.seller-review-modal', [
                'shop' => $shop,
                'viewerShopReview' => $viewerShopReview ?? null,
            ])

            @if ($shop->usesPhysicalPremises() && $shop->formattedPhysicalPremises())
                <div class="mp-shop-premises">
                    <strong>Location:</strong>
                    {{ $shop->formattedPhysicalPremises() }}
                    @if ($shop->building_address && $shop->building_name)
                        <span style="display:block;color:var(--mp-muted);margin-top:0.25rem;font-size:0.85rem;">{{ $shop->building_address }}</span>
                    @endif
                    @if ($shop->mapUrl())
                        <span style="display:block;margin-top:0.35rem;">
                            <a href="{{ $shop->mapUrl() }}" target="_blank" rel="noopener noreferrer">View on map</a>
                        </span>
                    @endif
                </div>
            @endif

            @if ($shop->description)
                <section aria-labelledby="mp-shop-about-heading" style="margin-bottom:1.5rem;max-width:720px;">
                    <h2 id="mp-shop-about-heading" class="mp-section-inline-title">About {{ $shop->display_name }}</h2>
                    <p style="line-height:1.75;color:var(--mp-slate);">{{ $shop->description }}</p>
                </section>
            @endif

            @if ($listings->isEmpty())
                <p class="mp-empty" role="status">This shop has no published listings yet.</p>
            @else
                <section aria-labelledby="mp-shop-listings-heading" style="margin-top:2rem;">
                    <h2 id="mp-shop-listings-heading" class="mp-section-inline-title">Listings</h2>
                    <div class="mp-listings" role="list">
                    @foreach ($listings as $listing)
                        @include('marketplace.partials.listing-card', ['listing' => $listing])
                    @endforeach
                </div>
                    <nav class="mp-pagination-wrap" aria-label="Shop listings pagination">
                        {{ $listings->links() }}
                    </nav>
                </section>
            @endif
        </div>
    </section>
@endsection