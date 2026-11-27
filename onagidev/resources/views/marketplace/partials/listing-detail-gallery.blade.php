@php
    /** @var \App\Models\Listing $listing */
    $urls = $listing->images->sortBy('sort_order')->map(fn ($img) => $img->url())->values();
    $total = $urls->count();
@endphp

@if ($total === 0)
    <div class="mp-detail-gallery">No images yet</div>
@else
    <div
        class="mp-detail-gallery mp-listing-gallery"
        data-listing-gallery
        data-images='@json($urls)'
    >
        <img
            class="mp-listing-gallery-img"
            src="{{ $urls->first() }}"
            alt="{{ $listing->title }}"
        >
    </div>
    @if ($total > 1)
        <div class="mp-listing-gallery-controls mp-listing-gallery-controls--detail" data-listing-gallery-controls>
            <button type="button" class="mp-gallery-arrow" data-gallery-prev aria-label="Previous image">
                <i data-lucide="chevron-left" aria-hidden="true"></i>
            </button>
            <span class="mp-gallery-counter" data-gallery-counter>1 / {{ $total }}</span>
            <button type="button" class="mp-gallery-arrow" data-gallery-next aria-label="Next image">
                <i data-lucide="chevron-right" aria-hidden="true"></i>
            </button>
        </div>
    @endif
@endif