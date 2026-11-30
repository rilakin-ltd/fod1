@php
    /** @var \App\Models\Listing $listing */
    $productUrl = route('marketplace.products.show', $listing->slug);
    $listing->loadMissing('images');
    $urls = $listing->images->sortBy('sort_order')->map(fn ($img) => $img->url())->values();
    $totalImages = $urls->count();
    $cover = $urls->first() ?? $listing->coverUrl();
@endphp
<article class="mp-listing-card" role="listitem">
    <div class="mp-listing-card-media-wrap">
        <a href="{{ $productUrl }}" class="mp-listing-card-media-link">
            <div
                class="mp-listing-card-media mp-listing-gallery"
                @if ($totalImages > 0) data-listing-gallery data-images='@json($urls)' @endif
            >
                @if ($cover)
                    <img class="mp-listing-gallery-img" src="{{ $cover }}" alt="{{ $listing->title }}" loading="lazy" decoding="async">
                @else
                    <span>No image</span>
                @endif
            </div>
        </a>
        @if ($totalImages > 1)
            <div class="mp-listing-gallery-controls mp-listing-card-gallery-controls" data-listing-gallery-controls>
                <button type="button" class="mp-gallery-arrow" data-gallery-prev aria-label="Previous image">
                    <i data-lucide="chevron-left" aria-hidden="true"></i>
                </button>
                <span class="mp-gallery-counter" data-gallery-counter>1 / {{ $totalImages }}</span>
                <button type="button" class="mp-gallery-arrow" data-gallery-next aria-label="Next image">
                    <i data-lucide="chevron-right" aria-hidden="true"></i>
                </button>
            </div>
        @endif
    </div>
    <a href="{{ $productUrl }}" class="mp-listing-card-link">
        <div class="mp-listing-card-body">
            <h3>{{ $listing->title }}</h3>
            @include('marketplace.partials.listing-price', ['listing' => $listing, 'variant' => 'card'])
            <p class="mp-listing-card-meta">{{ $listing->metaLine() }}</p>
            <p class="mp-listing-card-seller">{{ $listing->sellerProfile?->display_name }}</p>
        </div>
    </a>
</article>