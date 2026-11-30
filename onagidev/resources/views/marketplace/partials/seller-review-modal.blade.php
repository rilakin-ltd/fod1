@php
    /** @var \App\Models\SellerProfile $shop */
    $canReview = auth()->check() && auth()->id() !== $shop->user_id;
@endphp
<div
    class="mp-review-modal mp-overlay-root"
    id="mp-seller-review-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="mp-seller-review-modal-title"
    hidden
>
    <div class="mp-review-modal-backdrop mp-overlay-backdrop" data-review-modal-close></div>
    <div class="mp-review-modal-panel mp-overlay-panel">
        <header class="mp-review-modal-header">
            <h2 id="mp-seller-review-modal-title" class="mp-review-modal-title">
                @if ($canReview && ($viewerShopReview ?? null))
                    Update your review
                @else
                    Rate this seller
                @endif
            </h2>
            <button type="button" class="mp-review-modal-close" data-review-modal-close aria-label="Close">&times;</button>
        </header>

        @if ($canReview)
            @include('marketplace.partials.seller-review-form', [
                'shop' => $shop,
                'viewerShopReview' => $viewerShopReview ?? null,
                'inModal' => true,
            ])
        @else
            <div class="mp-review-modal-guest">
                <p class="mp-review-modal-guest-text">Sign in to share 1–5 stars and an optional comment about your experience as a customer.</p>
                <a href="{{ route('marketplace.login') }}" class="mp-btn mp-btn-primary mp-btn-block">Sign in to review</a>
            </div>
        @endif
    </div>
</div>

@once
    @push('scripts')
        @include('marketplace.partials.seller-review-modal-script')
    @endpush
@endonce