@extends('marketplace.layouts.app')

@php
    $pageTitle = $shop->display_name;
    $shopUser = $shop->user;
    $avgRating = $shop->averageRating();
    $reviewCount = (int) ($shop->reviews_count ?? 0);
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
                    'averageRating' => $avgRating,
                    'reviewCount' => $reviewCount,
                ])
            @else
                <h1 class="mp-page-title">{{ $shop->display_name }}</h1>
                <p style="color:var(--mp-muted);margin-bottom:0.75rem;">{{ $shop->town }}, {{ $shop->county?->name }}, Kenya</p>
            @endif

            <div class="mp-save-actions mp-shop-share-row">
                @include('marketplace.partials.share-trigger', [
                    'url' => route('marketplace.shops.show', $shop->slug, absolute: true),
                    'title' => $shop->display_name,
                    'text' => $shop->display_name.' on FODM Marketplace',
                ])
            </div>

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
                <div>
                    <dt>Customer rating</dt>
                    <dd>
                        @if ($avgRating !== null && $reviewCount > 0)
                            @include('marketplace.partials.star-rating', ['rating' => $avgRating, 'size' => 'sm'])
                            <span>{{ number_format($avgRating, 1) }} ({{ $reviewCount }})</span>
                        @else
                            <span>Not rated yet</span>
                        @endif
                    </dd>
                </div>
            </dl>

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

            <div class="mp-shop-reviews-section">
                <h2 class="mp-section-inline-title">Customer reviews</h2>
                @auth
                    @if (auth()->id() !== $shop->user_id)
                        @include('marketplace.partials.seller-review-form', [
                            'shop' => $shop,
                            'viewerShopReview' => $viewerShopReview,
                        ])
                    @endif
                @else
                    <p class="mp-muted-copy"><a href="{{ route('marketplace.login') }}">Sign in</a> to leave a star review.</p>
                @endauth
                @include('marketplace.partials.seller-reviews-list', ['shopReviews' => $shopReviews])
            </div>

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