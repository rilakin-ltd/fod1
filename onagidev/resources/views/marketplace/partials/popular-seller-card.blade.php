@php
    /** @var \App\Models\SellerProfile $seller */
    $avg = $seller->averageRating();
    $views = (int) ($seller->total_views_sum ?? 0);
    $listings = (int) ($seller->published_listings_count ?? 0);
    $reviews = (int) ($seller->reviews_count ?? 0);
@endphp
<a href="{{ $seller->storefrontUrl() }}" class="mp-popular-seller-card">
    <span class="mp-popular-seller-avatar">
        @if ($seller->publicAvatarUrl())
            <img src="{{ $seller->publicAvatarUrl() }}" alt="{{ $seller->display_name }}" loading="lazy" decoding="async">
        @else
            <span class="mp-popular-seller-initials">{{ $seller->publicAvatarInitials() }}</span>
        @endif
    </span>
    <span class="mp-popular-seller-body">
        <strong class="mp-popular-seller-name">{{ $seller->display_name }}</strong>
        <span class="mp-popular-seller-type">{{ $seller->seller_type->label() }}</span>
        @if ($avg !== null && $reviews > 0)
            <span class="mp-popular-seller-rating">
                @include('marketplace.partials.star-rating', ['rating' => $avg, 'size' => 'sm'])
                <span class="mp-popular-seller-rating-meta">{{ number_format($avg, 1) }} ({{ $reviews }})</span>
            </span>
        @else
            <span class="mp-popular-seller-rating-meta">No reviews yet</span>
        @endif
        <span class="mp-popular-seller-stats">
            <span>{{ $listings }} {{ $listings === 1 ? 'listing' : 'listings' }}</span>
            <span>·</span>
            <span>{{ number_format($views) }} views</span>
        </span>
    </span>
</a>