@php
    $symbol = config('marketplace.currency_symbol');
    $priceLabel = match ($listing['price_type'] ?? 'fixed') {
        'negotiable' => 'Negotiable',
        'contact' => 'Contact for price',
        default => $symbol . ' ' . number_format($listing['price']),
    };
@endphp
<article class="mp-listing-card">
    <a href="{{ route('marketplace.products.show', $listing['slug']) }}" class="mp-listing-card-link">
        <div class="mp-listing-card-media">
            @if (!empty($listing['image']))
                <img src="{{ $listing['image'] }}" alt="">
            @else
                <span>No image</span>
            @endif
        </div>
        <div class="mp-listing-card-body">
            <h3>{{ $listing['title'] }}</h3>
            <p class="mp-listing-card-price">{{ $priceLabel }}</p>
            <p class="mp-listing-card-meta">{{ $listing['county'] }} · {{ ucfirst($listing['condition']) }}</p>
            <p class="mp-listing-card-seller">{{ $listing['shop_name'] }}</p>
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
        background: #f1f5f9;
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
        color: var(--mp-midnight);
        margin-bottom: 0.35rem;
        line-height: 1.35;
    }
    .mp-listing-card-price {
        font-weight: 800;
        color: var(--mp-emerald-dark);
        font-size: 0.95rem;
    }
    .mp-listing-card-meta,
    .mp-listing-card-seller {
        font-size: 0.8rem;
        color: var(--mp-muted);
        margin-top: 0.25rem;
    }
</style>