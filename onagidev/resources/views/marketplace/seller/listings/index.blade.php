@extends('marketplace.seller.layout')

@php
    $pageTitle = 'My listings';
@endphp

@section('seller-content')
    <header class="mp-seller-header">
        <div>
            <h1 class="mp-page-title">All listings</h1>
            <p class="mp-breadcrumb">{{ $activeCount }} / {{ $maxActive }} active · products and services</p>
        </div>
        <div class="mp-seller-header-actions">
            <a href="{{ route('marketplace.seller.listings.create') }}" class="mp-btn mp-btn-outline">Post product</a>
            <a href="{{ route('marketplace.seller.listings.create', ['offer' => 'service']) }}" class="mp-btn mp-btn-primary">Offer service</a>
        </div>
    </header>

    @if (session('status'))
        <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
    @endif

    <div class="mp-listing-filters">
        <a href="{{ route('marketplace.seller.listings.index') }}" class="{{ $filterOffer === '' ? 'is-active' : '' }}">All</a>
        <a href="{{ route('marketplace.seller.listings.index', ['offer' => 'product']) }}" class="{{ $filterOffer === 'product' ? 'is-active' : '' }}">Products</a>
        <a href="{{ route('marketplace.seller.listings.index', ['offer' => 'service']) }}" class="{{ $filterOffer === 'service' ? 'is-active' : '' }}">Services</a>
    </div>

    @if ($listings->isEmpty())
        <div class="mp-empty">You have no listings yet. Post a product or offer a service from your dashboard.</div>
    @else
        <div class="mp-seller-listing-rows">
            @foreach ($listings as $listing)
                <article class="mp-seller-listing-row">
                    <div>
                        <div class="mp-seller-listing-row-title">
                            <strong>{{ $listing->title }}</strong>
                            <span class="mp-offer-badge {{ $listing->isService() ? 'is-service' : 'is-product' }}">{{ $listing->offer_type->label() }}</span>
                        </div>
                        <p class="mp-dashboard-list-meta">
                            {{ $listing->catalogueCategoryBreadcrumb() ?: $listing->catalogueCategoryName() }} · {{ $listing->status->label() }} · {{ $listing->formattedPrice() }}
                            @if (! $listing->isService() && $listing->stock_quantity !== null)
                                · {{ $listing->stockLabel() }}
                            @endif
                        </p>
                        @if ($listing->rejection_reason)
                            <p class="mp-field-error" style="margin-top:0.35rem;">{{ $listing->rejection_reason }}</p>
                        @endif
                    </div>
                    <div class="mp-seller-listing-row-actions">
                        <a
                            href="{{ route('marketplace.seller.listings.edit', $listing) }}"
                            class="mp-icon-btn"
                            title="Edit listing"
                            aria-label="Edit {{ $listing->title }}"
                        >
                            <i data-lucide="square-pen" style="width:18px;height:18px;" aria-hidden="true"></i>
                        </a>
                        @if ($listing->status !== \App\Enums\ListingStatus::Published)
                            <form method="post" action="{{ route('marketplace.seller.listings.submit', $listing) }}">
                                @csrf
                                <button type="submit" class="mp-btn mp-btn-primary">Publish</button>
                            </form>
                        @endif
                        @if ($listing->status === \App\Enums\ListingStatus::Published)
                            <form method="post" action="{{ route('marketplace.seller.listings.sold', $listing) }}">
                                @csrf
                                <button type="submit" class="mp-btn mp-btn-outline">Mark sold</button>
                            </form>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
        <div style="margin-top:1.25rem;">{{ $listings->links() }}</div>
    @endif
@endsection