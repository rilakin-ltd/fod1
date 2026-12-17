@php
    /** @var \App\Models\SellerProfile $shop */
    /** @var \App\Models\SellerReview|null $viewerShopReview */
    $existing = $viewerShopReview;
    $inModal = $inModal ?? false;
@endphp
<form method="post" action="{{ route('marketplace.shops.reviews.store', $shop) }}" class="mp-seller-review-form {{ $inModal ? 'mp-seller-review-form--modal' : 'mp-form-card' }}">
    @csrf
    @unless ($inModal)
        <h2 class="mp-seller-review-form-title">{{ $existing ? 'Update your review' : 'Rate this seller' }}</h2>
        <p class="mp-field-hint">Share 1-5 stars based on your experience as a customer.</p>
    @else
        <p class="mp-field-hint mp-seller-review-form-hint">Share 1–5 stars based on your experience as a customer.</p>
    @endunless

    <fieldset class="mp-star-picker">
        <legend class="mp-sr-only">Your rating</legend>
        @for ($i = 5; $i >= 1; $i--)
            <label class="mp-star-picker-option">
                <input type="radio" name="rating" value="{{ $i }}" {{ (int) old('rating', $existing?->rating ?? 0) === $i ? 'checked' : '' }} required>
                <span class="mp-star-picker-label">
                    <span class="mp-star-picker-value">{{ $i }}</span>
                    <i data-lucide="star" class="mp-star-picker-star" aria-hidden="true"></i>
                </span>
            </label>
        @endfor
    </fieldset>
    @error('rating')<p class="mp-field-error">{{ $message }}</p>@enderror

    <label class="mp-label" for="sellerReviewComment">Comment (optional)</label>
    <textarea
        id="sellerReviewComment"
        name="comment"
        class="mp-input"
        rows="3"
        maxlength="2000"
        placeholder="What went well? Would you recommend them?"
    >{{ old('comment', $existing?->comment) }}</textarea>
    @error('comment')<p class="mp-field-error">{{ $message }}</p>@enderror

    <button type="submit" class="mp-btn mp-btn-primary">{{ $existing ? 'Update review' : 'Submit review' }}</button>
</form>