@extends('marketplace.layouts.app')

@php
    $pageTitle = $listing['title'];
    $symbol = config('marketplace.currency_symbol');
    $priceLabel = ($listing['price_type'] ?? 'fixed') === 'negotiable'
        ? $symbol . ' ' . number_format($listing['price']) . ' · Negotiable'
        : $symbol . ' ' . number_format($listing['price']);
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container">
            <p class="mp-breadcrumb">
                <a href="{{ route('marketplace.home') }}">Home</a> /
                <a href="{{ route('marketplace.products.index') }}">Products</a> /
                {{ $listing['title'] }}
            </p>

            <div class="mp-detail">
                <div class="mp-detail-gallery">Product image placeholder</div>
                <div>
                    <span class="mp-badge">{{ ucfirst($listing['condition']) }}</span>
                    <span class="mp-badge">Available</span>
                    <h1 class="mp-page-title" style="margin-top:0.75rem;">{{ $listing['title'] }}</h1>
                    <p class="mp-price">{{ $priceLabel }}</p>
                    <div class="mp-meta">
                        <span><i data-lucide="map-pin" style="width:14px;height:14px;vertical-align:-2px;"></i> {{ $listing['county'] }}, {{ $listing['town'] }}</span>
                        <span>248 views (sample)</span>
                    </div>
                    <p style="color:var(--mp-slate);line-height:1.75;margin-bottom:1rem;">
                        Sample listing description. Full attributes and enquiry messaging will appear in Phase 2 and 3.
                    </p>
                    <p style="font-weight:700;color:var(--mp-midnight);margin-bottom:0.35rem;">
                        <a href="{{ route('marketplace.shops.show', $listing['shop_slug']) }}">{{ $listing['shop_name'] }}</a>
                    </p>
                    <p style="font-size:0.875rem;color:var(--mp-muted);margin-bottom:1.25rem;">Business seller</p>
                    <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                        <a href="{{ route('marketplace.login') }}" class="mp-btn mp-btn-primary">Send enquiry</a>
                        <a href="{{ route('marketplace.login') }}" class="mp-btn mp-btn-outline">Show phone</a>
                        <a href="{{ route('marketplace.login') }}" class="mp-btn mp-btn-outline">WhatsApp</a>
                    </div>
                    <div class="mp-safety">
                        Verify the seller and inspect the product before making payment. Transactions are arranged directly between buyers and sellers.
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection