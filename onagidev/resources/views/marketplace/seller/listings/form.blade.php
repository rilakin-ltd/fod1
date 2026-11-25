@extends('marketplace.seller.layout')

@php
    $offer = $listing->offer_type ?? \App\Enums\ListingOfferType::Product;
    $isService = $offer === \App\Enums\ListingOfferType::Service;
    $pageTitle = $isEdit
        ? ($isService ? 'Edit service listing' : 'Edit product listing')
        : ($isService ? 'Offer a service' : 'Post a product');
    $savedImages = $isEdit ? $listing->images->sortBy('sort_order')->values() : collect();
@endphp

@section('seller-content')
    <header class="mp-seller-header">
        <div>
            <h1 class="mp-page-title">{{ $pageTitle }}</h1>
            <p class="mp-breadcrumb">
                <a href="{{ route('marketplace.seller.dashboard') }}">Dashboard</a>
                ·
                <a href="{{ route('marketplace.seller.listings.index') }}">All listings</a>
            </p>
        </div>
        <span class="mp-offer-badge {{ $isService ? 'is-service' : 'is-product' }}">{{ $offer->label() }}</span>
    </header>

    @if (session('status'))
        <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
    @endif

    <div id="listing-draft-restored" class="mp-alert mp-alert-success" hidden role="status"></div>

    <form
        id="listing-form"
        method="post"
        action="{{ $isEdit ? route('marketplace.seller.listings.update', $listing) : route('marketplace.seller.listings.store') }}"
        enctype="multipart/form-data"
        class="mp-form-card"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <input type="hidden" name="offer_type" value="{{ old('offer_type', $offer->value) }}">

        <div class="mp-field">
            <label for="title">{{ $isService ? 'Service title' : 'Product title' }}</label>
            <input id="title" name="title" type="text" class="mp-input" value="{{ old('title', $listing->title) }}" required placeholder="{{ $isService ? 'e.g. Business consulting, graphic design…' : 'e.g. Samsung TV 43 inch' }}">
            @error('title')<p class="mp-field-error">{{ $message }}</p>@enderror
        </div>

        @if ($isService)
            <div class="mp-field">
                <label for="service_specialty">Specialty or focus</label>
                <input id="service_specialty" name="service_specialty" type="text" class="mp-input" value="{{ old('service_specialty', $listing->service_specialty) }}" required placeholder="e.g. MBA graduate, agronomy consultant, tax advisory">
                @error('service_specialty')<p class="mp-field-error">{{ $message }}</p>@enderror
            </div>
        @endif

        <div class="mp-field">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" class="mp-input" required>
                <option value="">Select category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $listing->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')<p class="mp-field-error">{{ $message }}</p>@enderror
        </div>

        <div class="mp-field">
            <label for="county_id">County</label>
            <select id="county_id" name="county_id" class="mp-input" required>
                <option value="">Select county</option>
                @foreach ($counties as $county)
                    <option value="{{ $county->id }}" @selected(old('county_id', $listing->county_id) == $county->id)>{{ $county->name }}</option>
                @endforeach
            </select>
            @error('county_id')<p class="mp-field-error">{{ $message }}</p>@enderror
        </div>

        <div class="mp-field">
            <label for="town">Town or area</label>
            <input id="town" name="town" type="text" class="mp-input" value="{{ old('town', $listing->town) }}" required>
            @error('town')<p class="mp-field-error">{{ $message }}</p>@enderror
        </div>

        <div class="mp-field">
            <label for="price_type">Price type</label>
            <select id="price_type" name="price_type" class="mp-input" required>
                @foreach (\App\Enums\PriceType::cases() as $type)
                    <option value="{{ $type->value }}" @selected(old('price_type', $listing->price_type?->value ?? 'fixed') === $type->value)>{{ $type->label() }}</option>
                @endforeach
            </select>
            @error('price_type')<p class="mp-field-error">{{ $message }}</p>@enderror
        </div>

        <div class="mp-field">
            <label for="price">Price (KES)</label>
            <input id="price" name="price" type="number" min="0" step="1" class="mp-input" value="{{ old('price', $listing->price) }}">
            @error('price')<p class="mp-field-error">{{ $message }}</p>@enderror
        </div>

        @unless ($isService)
            <div class="mp-field">
                <label for="condition">Condition</label>
                <select id="condition" name="condition" class="mp-input" required>
                    @foreach (\App\Enums\ListingCondition::cases() as $condition)
                        @continue($condition === \App\Enums\ListingCondition::NotApplicable)
                        <option value="{{ $condition->value }}" @selected(old('condition', $listing->condition?->value ?? 'used') === $condition->value)>{{ $condition->label() }}</option>
                    @endforeach
                </select>
                @error('condition')<p class="mp-field-error">{{ $message }}</p>@enderror
            </div>

            <div class="mp-field">
                <label for="stock_quantity">Quantity in stock</label>
                <input
                    id="stock_quantity"
                    name="stock_quantity"
                    type="number"
                    min="0"
                    step="1"
                    class="mp-input"
                    value="{{ old('stock_quantity', $listing->stock_quantity ?? 1) }}"
                    required
                    placeholder="e.g. 10"
                >
                <p class="mp-field-hint">How many units you can sell right now. Use 0 if temporarily unavailable.</p>
                @error('stock_quantity')<p class="mp-field-error">{{ $message }}</p>@enderror
            </div>
        @endunless

        <div class="mp-field">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="mp-input" rows="6" required placeholder="{{ $isService ? 'Describe your expertise, qualifications, availability, and what clients can expect.' : '' }}">{{ old('description', $listing->description) }}</textarea>
            @error('description')<p class="mp-field-error">{{ $message }}</p>@enderror
        </div>

        <div class="mp-field">
            <label for="images">{{ $isService ? 'Photos or portfolio (up to 5)' : 'Product images (up to 5)' }}</label>
            <p class="mp-field-hint" style="margin-top:0;margin-bottom:0.65rem;">
                JPEG, PNG or WebP. Tap the <strong>trash</strong> icon on any uploaded photo to remove it immediately. New selections preview below before you save.
            </p>

            <div class="mp-listing-image-gallery" id="listing-image-gallery" @if($savedImages->isEmpty()) hidden @endif>
                @foreach ($savedImages as $image)
                    <figure class="mp-listing-image-tile mp-listing-image-tile--saved">
                        <img src="{{ $image->url() }}" alt="Listing image" loading="lazy">
                        <span class="mp-listing-image-tag">Uploaded</span>
                        <button
                            type="submit"
                            class="mp-listing-image-remove"
                            form="delete-listing-image-{{ $image->id }}"
                            title="Remove image"
                            aria-label="Remove uploaded image"
                        >
                            <i data-lucide="trash-2" style="width:15px;height:15px;"></i>
                        </button>
                    </figure>
                @endforeach
                <div id="listing-image-preview-root" class="mp-listing-image-preview-root"></div>
            </div>

            <p id="listing-image-gallery-empty" class="mp-listing-image-empty" @if($savedImages->isNotEmpty()) hidden @endif>No images yet. Choose files below to add them.</p>

            <input id="images" name="images[]" type="file" accept="image/jpeg,image/png,image/webp" class="mp-input mp-file-input" multiple>
            @error('images')<p class="mp-field-error">{{ $message }}</p>@enderror
            @error('images.*')<p class="mp-field-error">{{ $message }}</p>@enderror
        </div>

        @error('listing')<p class="mp-field-error">{{ $message }}</p>@enderror

        <p id="listing-autosave-status" class="mp-field-hint mp-autosave-status" hidden></p>

        <div class="mp-form-actions">
            <button type="submit" name="submit" value="0" class="mp-btn mp-btn-outline">Save draft</button>
            <button type="submit" name="submit" value="1" class="mp-btn mp-btn-primary">Publish listing</button>
        </div>
    </form>

    @if ($isEdit)
        @foreach ($savedImages as $image)
            <form
                id="delete-listing-image-{{ $image->id }}"
                method="post"
                action="{{ route('marketplace.seller.listings.images.destroy', [$listing, $image]) }}"
                class="mp-hidden-form"
                onsubmit="return confirm('Remove this image from the listing?');"
            >
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    @endif
@endsection

@push('scripts')
    @include('marketplace.seller.listings.partials.image-preview-script')
    @include('marketplace.seller.listings.partials.form-autosave-script')
@endpush