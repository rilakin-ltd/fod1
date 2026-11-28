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

            @if (session('status'))
                <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
            @endif

            <div class="mp-detail">
                <div class="mp-detail-gallery-wrap">
                    @include('marketplace.partials.listing-detail-gallery', ['listing' => $listing])
                </div>
                <div>
                    @if ($listing->isService())
                        <span class="mp-badge mp-offer-badge is-service">Service</span>
                        @if ($listing->service_specialty)
                            <span class="mp-badge">{{ $listing->service_specialty }}</span>
                        @endif
                    @else
                        <span class="mp-badge">{{ $listing->condition->label() }}</span>
                        @if ($listing->stock_quantity !== null)
                            <span class="mp-badge {{ $listing->stock_quantity === 0 ? 'mp-badge--warn' : '' }}">
                                {{ $listing->stockLabel() }}
                            </span>
                        @endif
                    @endif
                    <span class="mp-badge">{{ $listing->status->label() }}</span>
                    <h1 class="mp-page-title" style="margin-top:0.75rem;">{{ $listing->title }}</h1>
                    @include('marketplace.partials.listing-price', ['listing' => $listing, 'variant' => 'detail'])
                    <div class="mp-meta">
                        <span><i data-lucide="map-pin" style="width:14px;height:14px;vertical-align:-2px;"></i> {{ $listing->county?->name }}, {{ $listing->town }}</span>
                        <span>{{ number_format($listing->views_count) }} views</span>
                    </div>
                    <p style="color:var(--mp-slate);line-height:1.75;margin-bottom:1rem;white-space:pre-line;">{{ $listing->description }}</p>
                    <p style="font-weight:700;color:var(--mp-text-strong, var(--mp-midnight));margin-bottom:0.35rem;">
                        <a href="{{ route('marketplace.shops.show', $listing->sellerProfile->slug) }}">{{ $listing->sellerProfile->display_name }}</a>
                    </p>
                    <p style="font-size:0.875rem;color:var(--mp-muted);margin-bottom:1.25rem;">{{ $listing->sellerProfile->seller_type->label() }}</p>

                    @include('marketplace.partials.listing-save-actions', [
                        'listing' => $listing,
                        'isLiked' => $isLiked,
                        'isBookmarked' => $isBookmarked,
                        'isOwner' => $isOwner,
                        'shareUrl' => route('marketplace.products.show', $listing->slug, absolute: true),
                        'shareTitle' => $listing->title,
                        'shareText' => $listing->title.' on FODM',
                    ])

                    @php
                        $whatsappProductUrl = $listing->sellerProfile->whatsappUrlForListing($listing);
                        $hasContactOptions = ! $isOwner && (
                            $whatsappProductUrl
                            || ($sellerOffersPhone ?? false)
                        );
                    @endphp
                    @if ($hasContactOptions)
                        <div class="mp-product-contact-actions mp-product-contact-actions--stacked">
                            @if ($whatsappProductUrl)
                                @include('marketplace.partials.whatsapp-contact-link', [
                                    'href' => $whatsappProductUrl,
                                ])
                            @endif
                            <button type="button" class="mp-btn mp-btn-outline mp-btn-contact-picker" data-mp-contact-open>
                                <i data-lucide="phone" style="width:18px;height:18px;"></i>
                                Contact
                            </button>
                        </div>
                        @include('marketplace.partials.contact-seller-modal', [
                            'whatsappUrl' => $whatsappProductUrl,
                            'phone' => $sellerPhoneForViewer ?? null,
                            'showPhoneSignIn' => ! auth()->check() && ($sellerOffersPhone ?? false),
                            'loginUrl' => route('marketplace.login'),
                            'sellerName' => $listing->sellerProfile->display_name,
                        ])
                    @endif

                    @auth
                        @if ($isOwner)
                            <p style="color:var(--mp-muted);font-size:0.9rem;">This is your listing.</p>
                        @else
                            @include('marketplace.partials.listing-enquiry-compose', [
                                'action' => route('marketplace.products.enquiry', $listing->slug),
                            ])
                        @endif
                    @else
                        <a href="{{ route('marketplace.login') }}" class="mp-btn mp-btn-primary">Sign in to send enquiry</a>
                    @endauth

                    <div class="mp-safety">
                        Verify the seller and inspect the product before making payment. Transactions are arranged directly between buyers and sellers.
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @include('marketplace.partials.contact-seller-modal-script')
@endpush