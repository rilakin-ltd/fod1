@php
    /** @var \App\Models\Listing $listing */
    $variant = $variant ?? 'card';
    $hasDiscount = $listing->hasDiscount() && $listing->price_type !== \App\Enums\PriceType::Contact;
@endphp

<div class="mp-listing-price mp-listing-price--{{ $variant }}">
    @if ($hasDiscount)
        <div class="mp-listing-price-row">
            <span class="mp-listing-price-was">{{ $listing->formattedCompareAtPrice() }}</span>
            <span class="mp-listing-price-badge">-{{ $listing->discountPercent() }}%</span>
        </div>
        <p class="mp-listing-price-now">{{ $listing->formattedPrice() }}</p>
    @else
        <p class="mp-listing-price-now">{{ $listing->formattedPrice() }}</p>
    @endif
</div>