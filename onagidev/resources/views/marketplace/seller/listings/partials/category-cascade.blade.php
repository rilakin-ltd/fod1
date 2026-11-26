@php
    $picker = $categoryPicker ?? [];
    $initialChain = $picker['initialChain'] ?? [];
    $initialCategoryId = $picker['initialCategoryId'] ?? '';
@endphp
<div class="mp-field mp-category-cascade" id="category-cascade" data-listing-type="{{ $picker['listingType'] ?? 'product' }}">
    <label>Category</label>
    <p class="mp-field-hint" style="margin-top:0;margin-bottom:0.75rem;">
        Choose your category step by step. Each dropdown narrows the next. If nothing fits, pick <strong>Other (specify)</strong> at the lowest level and describe your item.
    </p>

    <input type="hidden" name="category_id" id="category_id" value="{{ $initialCategoryId }}" required>

    <div class="mp-category-cascade-levels" id="category-cascade-levels" aria-live="polite"></div>

    <p id="category-cascade-summary" class="mp-category-cascade-summary" hidden></p>

    <div id="category-other-detail-wrap" class="mp-field mp-category-other-detail" hidden>
        <label for="listing_attributes_other_category_detail">Describe your category</label>
        <input
            type="text"
            id="listing_attributes_other_category_detail"
            name="listing_attributes[other_category_detail]"
            class="mp-input"
            maxlength="100"
            value="{{ $picker['initialOtherDetail'] ?? '' }}"
            placeholder="e.g. Electric scooter, custom fabrication…"
            autocomplete="off"
        >
        <p class="mp-field-hint">Required when you choose &ldquo;Other (specify)&rdquo;. Plain text only (max 100 characters).</p>
        @error('listing_attributes.other_category_detail')<p class="mp-field-error">{{ $message }}</p>@enderror
    </div>

    @error('category_id')<p class="mp-field-error">{{ $message }}</p>@enderror
</div>