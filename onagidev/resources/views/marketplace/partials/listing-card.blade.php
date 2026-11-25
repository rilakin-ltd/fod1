@php
    /** @var \App\Models\Listing $listing */
    $cover = $listing->coverUrl();
@endphp
<article class="mp-listing-card">
    <a href="{{ route('marketplace.products.show', $listing->slug) }}" class="mp-listing-card-link">
        <div class="mp-listing-card-media">
            @if ($cover)
                <img src="{{ $cover }}" alt="">
            @else
                <span>No image</span>
            @endif
        </div>
        <div class="mp-listing-card-body">
            <h3>{{ $listing->title }}</h3>
            <p class="mp-listing-card-price">{{ $listing->formattedPrice() }}</p>
            <p class="mp-listing-card-meta">{{ $listing->metaLine() }}</p>
            <p class="mp-listing-card-seller">{{ $listing->sellerProfile?->display_name }}</p>
        </div>
    </a>
</article>

<style>
    .mp-listing-card {
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        overflow: hidden;
        box-shadow: var(--mp-shadow);
        transition: box-shadow 0.2s, transform 0.2s;
    }
    .mp-listing-card:hover {
        box-shadow: var(--mp-shadow-md);
        transform: translateY(-2px);
    }
    .mp-listing-card-link {
        display: block;
        color: inherit;
        text-decoration: none;
    }
    .mp-listing-card-link:hover { text-decoration: none; }
    .mp-listing-card-media {
        aspect-ratio: 4/3;
        background: var(--mp-input-bg, #f1f5f9);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--mp-muted);
        font-size: 0.8rem;
    }
    .mp-listing-card-media img { width: 100%; height: 100%; object-fit: cover; }
    .mp-listing-card-body { padding: 0.9rem 1rem 1.1rem; }
    .mp-listing-card-body h3 {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--mp-text-strong, var(--mp-midnight));
        margin-bottom: 0.35rem;
        line-height: 1.35;
    }
    .mp-listing-card-price {
        font-weight: 800;
        color: var(--mp-accent, var(--mp-emerald-dark));
        font-size: 0.95rem;
    }
    .mp-listing-card-meta,
    .mp-listing-card-seller {
        font-size: 0.8rem;
        color: var(--mp-muted);
        margin-top: 0.25rem;
    }
</style>