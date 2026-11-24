@extends('marketplace.layouts.app')

@php
    $pageTitle = $listing->title;
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container">
            <p class="mp-breadcrumb">
                <a href="{{ route('marketplace.home') }}">Home</a> /
                <a href="{{ route('marketplace.products.index') }}">Products</a> /
                {{ $listing->title }}
            </p>

            <div class="mp-detail">
                <div>
                    @if ($listing->images->isNotEmpty())
                        <div class="mp-detail-gallery" style="padding:0;overflow:hidden;">
                            <img src="{{ $listing->coverUrl() }}" alt="{{ $listing->title }}" style="width:100%;height:100%;object-fit:cover;">
                        </div>
                        @if ($listing->images->count() > 1)
                            <div style="display:flex;gap:0.5rem;margin-top:0.5rem;flex-wrap:wrap;">
                                @foreach ($listing->images as $image)
                                    <img src="{{ $image->url() }}" alt="" style="width:72px;height:72px;object-fit:cover;border-radius:8px;border:1px solid var(--mp-border);">
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div class="mp-detail-gallery">No product images</div>
                    @endif
                </div>
                <div>
                    <span class="mp-badge">{{ $listing->condition->label() }}</span>
                    <span class="mp-badge">{{ $listing->status->label() }}</span>
                    <h1 class="mp-page-title" style="margin-top:0.75rem;">{{ $listing->title }}</h1>
                    <p class="mp-price">{{ $listing->formattedPrice() }}</p>
                    <div class="mp-meta">
                        <span><i data-lucide="map-pin" style="width:14px;height:14px;vertical-align:-2px;"></i> {{ $listing->county?->name }}, {{ $listing->town }}</span>
                        <span>{{ number_format($listing->views_count) }} views</span>
                    </div>
                    <p style="color:var(--mp-slate);line-height:1.75;margin-bottom:1rem;white-space:pre-line;">{{ $listing->description }}</p>
                    <p style="font-weight:700;color:var(--mp-midnight);margin-bottom:0.35rem;">
                        <a href="{{ route('marketplace.shops.show', $listing->sellerProfile->slug) }}">{{ $listing->sellerProfile->display_name }}</a>
                    </p>
                    <p style="font-size:0.875rem;color:var(--mp-muted);margin-bottom:1.25rem;">{{ $listing->sellerProfile->seller_type->label() }}</p>
                    <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                        <a href="{{ route('marketplace.login') }}" class="mp-btn mp-btn-primary">Send enquiry</a>
                        @if ($listing->sellerProfile->show_public_phone && auth()->user()?->id)
                            <span class="mp-btn mp-btn-outline">Phone on file</span>
                        @else
                            <a href="{{ route('marketplace.login') }}" class="mp-btn mp-btn-outline">Show phone</a>
                        @endif
                        @if ($listing->sellerProfile->whatsapp)
                            <a href="https://wa.me/{{ preg_replace('/\D+/', '', $listing->sellerProfile->whatsapp) }}" class="mp-btn mp-btn-outline" target="_blank" rel="noopener">WhatsApp</a>
                        @endif
                    </div>
                    <div class="mp-safety">
                        Verify the seller and inspect the product before making payment. Transactions are arranged directly between buyers and sellers.
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection