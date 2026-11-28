@php
    /** @var iterable<\App\Models\SellerReview> $shopReviews */
@endphp
@if ($shopReviews->count() === 0)
    <p class="mp-muted-copy">No customer reviews yet.</p>
@else
    <ul class="mp-seller-reviews-list">
        @foreach ($shopReviews as $review)
            <li class="mp-seller-review-item">
                <div class="mp-seller-review-item-header">
                    @include('marketplace.partials.star-rating', ['rating' => $review->rating, 'size' => 'sm'])
                    <span class="mp-seller-review-item-author">{{ $review->reviewer?->name ?? 'Customer' }}</span>
                    <span class="mp-seller-review-item-date">{{ $review->created_at->diffForHumans() }}</span>
                </div>
                @if (trim((string) $review->comment) !== '')
                    <p class="mp-seller-review-item-comment">{{ $review->comment }}</p>
                @endif
            </li>
        @endforeach
    </ul>
@endif