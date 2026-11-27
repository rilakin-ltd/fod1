@php
    $hasDiscount = (bool) old('has_discount', $listing->hasDiscount());
    $isContact = old('price_type', $listing->price_type?->value ?? 'fixed') === 'contact';
@endphp

<div class="mp-field mp-discount-section" id="discount-section" @if ($isContact) hidden @endif>
    <label class="mp-checkbox-label">
        <input
            type="checkbox"
            name="has_discount"
            id="has_discount"
            value="1"
            class="mp-checkbox"
            @checked($hasDiscount)
        >
        <span>Discount</span>
    </label>
    <p class="mp-field-hint">Show the original price and sale price. Percentage off is calculated for you.</p>
</div>

<div class="mp-field" id="compare_at_price_wrap" @if (! $hasDiscount || $isContact) hidden @endif>
    <label for="compare_at_price">Was price (KES)</label>
    <input
        id="compare_at_price"
        name="compare_at_price"
        type="number"
        min="0"
        step="1"
        class="mp-input"
        value="{{ old('compare_at_price', $listing->compare_at_price) }}"
        placeholder="Price before discount"
    >
    @error('compare_at_price')<p class="mp-field-error">{{ $message }}</p>@enderror
</div>

<div class="mp-field">
    <label for="price" id="price-label">{{ $hasDiscount && ! $isContact ? 'New price (KES)' : 'Price (KES)' }}</label>
    <input id="price" name="price" type="number" min="0" step="1" class="mp-input" value="{{ old('price', $listing->price) }}">
    @error('price')<p class="mp-field-error">{{ $message }}</p>@enderror
</div>

<p class="mp-discount-percent" id="discount_percent_display" @if (! $hasDiscount || $isContact) hidden @endif aria-live="polite"></p>