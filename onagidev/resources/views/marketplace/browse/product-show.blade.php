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
                        <div class="mp-detail-gallery">No images yet</div>
                    @endif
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
                    <p class="mp-price">{{ $listing->formattedPrice() }}</p>
                    <div class="mp-meta">
                        <span><i data-lucide="map-pin" style="width:14px;height:14px;vertical-align:-2px;"></i> {{ $listing->county?->name }}, {{ $listing->town }}</span>
                        <span>{{ number_format($listing->views_count) }} views</span>
                    </div>
                    <p style="color:var(--mp-slate);line-height:1.75;margin-bottom:1rem;white-space:pre-line;">{{ $listing->description }}</p>
                    <p style="font-weight:700;color:var(--mp-text-strong, var(--mp-midnight));margin-bottom:0.35rem;">
                        <a href="{{ route('marketplace.shops.show', $listing->sellerProfile->slug) }}">{{ $listing->sellerProfile->display_name }}</a>
                    </p>
                    <p style="font-size:0.875rem;color:var(--mp-muted);margin-bottom:1.25rem;">{{ $listing->sellerProfile->seller_type->label() }}</p>

                    <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-bottom:1.25rem;">
                        @auth
                            @unless ($isOwner)
                                <form method="post" action="{{ route('marketplace.favourites.toggle', $listing) }}">
                                    @csrf
                                    <button type="submit" class="mp-btn mp-btn-outline">
                                        {{ $isFavourited ? 'Saved' : 'Save product' }}
                                    </button>
                                </form>
                            @endunless
                        @else
                            <a href="{{ route('marketplace.login') }}" class="mp-btn mp-btn-outline">Save product</a>
                        @endauth

                        @if ($listing->sellerProfile->whatsapp)
                            <a href="https://wa.me/{{ preg_replace('/\D+/', '', $listing->sellerProfile->whatsapp) }}" class="mp-btn mp-btn-outline" target="_blank" rel="noopener">WhatsApp</a>
                        @endif

                        @auth
                            @if ($sellerPhone)
                                <a href="tel:{{ $sellerPhone }}" class="mp-btn mp-btn-outline">{{ $sellerPhone }}</a>
                            @endif
                        @else
                            <a href="{{ route('marketplace.login') }}" class="mp-btn mp-btn-outline">Sign in to show phone</a>
                        @endauth
                    </div>

                    @auth
                        @if ($isOwner)
                            <p style="color:var(--mp-muted);font-size:0.9rem;">This is your listing.</p>
                        @else
                            <form method="post" action="{{ route('marketplace.products.enquiry', $listing->slug) }}" class="mp-form-card">
                                @csrf
                                <h2 style="font-size:1rem;font-weight:800;margin-bottom:0.75rem;color:var(--mp-text-strong, var(--mp-midnight));">Send enquiry</h2>
                                <div class="mp-field">
                                    <label for="body">Message to seller</label>
                                    <textarea id="body" name="body" class="mp-input" rows="4" required placeholder="Is this item still available?">{{ old('body') }}</textarea>
                                    @error('body')<p class="mp-field-error">{{ $message }}</p>@enderror
                                    @error('message')<p class="mp-field-error">{{ $message }}</p>@enderror
                                </div>
                                <button type="submit" class="mp-btn mp-btn-primary">Send enquiry</button>
                            </form>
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