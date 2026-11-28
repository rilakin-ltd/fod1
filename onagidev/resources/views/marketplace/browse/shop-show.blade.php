@extends('marketplace.layouts.app')

@php
    $pageTitle = $shop->display_name;
    $shopUser = $shop->user;
    $avgRating = $shop->averageRating();
    $reviewCount = (int) ($shop->reviews_count ?? 0);
    $starsDisplay = $avgRating !== null && $reviewCount > 0 ? (float) $avgRating : 0.0;
    $canShowReviewCta = ! auth()->check() || auth()->id() !== $shop->user_id;
    $reviewCtaLabel = ($viewerShopReview ?? null) ? 'Edit review' : 'Review';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container">
            <p class="mp-breadcrumb">
                <a href="{{ route('marketplace.home') }}">Home</a> /
                <a href="{{ route('marketplace.shops.index') }}">All sellers</a> /
                {{ $shop->display_name }}
            </p>

            @if ($shopUser)
                @include('marketplace.partials.profile-header', [
                    'profileUser' => $shopUser,
                    'sellerProfile' => $shop,
                    'displayName' => $shop->display_name,
                    'subtitle' => $shop->seller_type->label() . ' · ' . $shop->town . ', ' . ($shop->county?->name ?? '') . ', Kenya',
                    'averageRating' => null,
                    'reviewCount' => 0,
                ])
            @else
                <h1 class="mp-page-title">{{ $shop->display_name }}</h1>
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
                        'text' => $shop->display_name.' on FODM Marketplace',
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
                <p style="margin-bottom:1.5rem;line-height:1.75;max-width:720px;color:var(--mp-slate);">{{ $shop->description }}</p>
            @endif


            @if ($listings->isEmpty())
                <div class="mp-empty">This shop has no published listings yet.</div>
            @else
                <h2 class="mp-section-inline-title" style="margin-top:2rem;">Listings</h2>
                <div class="mp-listings">
                    @foreach ($listings as $listing)
                        @include('marketplace.partials.listing-card', ['listing' => $listing])
                    @endforeach
                </div>
                <div class="mp-pagination-wrap">
                    {{ $listings->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection