@php
    /** @var \App\Models\Listing|null $listing */
    $listing?->loadMissing('images', 'county');
    $productUrl = $listing ? route('marketplace.products.show', $listing->slug) : null;
    $cover = $listing?->images->sortBy('sort_order')->first()?->url() ?? $listing?->coverUrl();
@endphp
@if ($listing && $productUrl)
    <a href="{{ $productUrl }}" class="mp-thread-listing-preview">
        @if ($cover)
            <span class="mp-thread-listing-preview-media">
                <img src="{{ $cover }}" alt="" loading="lazy">
            </span>
        @endif
        <span class="mp-thread-listing-preview-body">
            <span class="mp-thread-listing-preview-eyebrow">Product enquiry</span>
            <span class="mp-thread-listing-preview-title">{{ $listing->title }}</span>
            <span class="mp-thread-listing-preview-price">{{ $listing->formattedPrice() }}</span>
            @if ($listing->metaLine())
                <span class="mp-thread-listing-preview-meta">{{ $listing->metaLine() }}</span>
            @endif
            <span class="mp-thread-listing-preview-link">{{ parse_url($productUrl, PHP_URL_HOST) ?? 'View product' }}</span>
        </span>
    </a>
@endif