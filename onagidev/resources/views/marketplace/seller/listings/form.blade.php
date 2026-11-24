@extends('marketplace.layouts.app')

@php
    $pageTitle = $isEdit ? 'Edit listing' : 'Post a product';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container" style="max-width:720px;">
            <h1 class="mp-page-title">{{ $isEdit ? 'Edit listing' : 'Post a product' }}</h1>
            <p class="mp-breadcrumb">
                <a href="{{ route('marketplace.seller.listings.index') }}">My listings</a>
                / {{ $isEdit ? 'Edit' : 'Create' }}
            </p>

            @if (session('status'))
                <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
            @endif

            <form
                method="post"
                action="{{ $isEdit ? route('marketplace.seller.listings.update', $listing) : route('marketplace.seller.listings.store') }}"
                enctype="multipart/form-data"
                class="mp-form-card"
            >
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="mp-field">
                    <label for="title">Product title</label>
                    <input id="title" name="title" type="text" class="mp-input" value="{{ old('title', $listing->title) }}" required>
                    @error('title')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>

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

                <div class="mp-field">
                    <label for="condition">Condition</label>
                    <select id="condition" name="condition" class="mp-input" required>
                        @foreach (\App\Enums\ListingCondition::cases() as $condition)
                            <option value="{{ $condition->value }}" @selected(old('condition', $listing->condition?->value ?? 'used') === $condition->value)>{{ $condition->label() }}</option>
                        @endforeach
                    </select>
                    @error('condition')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>

                <div class="mp-field">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="mp-input" rows="6" required>{{ old('description', $listing->description) }}</textarea>
                    @error('description')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>

                <div class="mp-field">
                    <label for="images">Product images (up to 5)</label>
                    <input id="images" name="images[]" type="file" accept="image/jpeg,image/png,image/webp" class="mp-input" multiple>
                    @error('images')<p class="mp-field-error">{{ $message }}</p>@enderror
                    @error('images.*')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>

                @if ($isEdit && $listing->images->isNotEmpty())
                    <div class="mp-field">
                        <label>Current images</label>
                        <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                            @foreach ($listing->images as $image)
                                <div style="position:relative;">
                                    <img src="{{ $image->url() }}" alt="" style="width:88px;height:88px;object-fit:cover;border-radius:8px;border:1px solid var(--mp-border);">
                                    <form method="post" action="{{ route('marketplace.seller.listings.images.destroy', [$listing, $image]) }}" style="margin-top:0.35rem;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="mp-btn mp-btn-outline" style="padding:0.25rem 0.5rem;font-size:0.75rem;">Remove</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @error('listing')<p class="mp-field-error">{{ $message }}</p>@enderror

                <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-top:0.5rem;">
                    <button type="submit" name="submit" value="0" class="mp-btn mp-btn-outline">Save draft</button>
                    <button type="submit" name="submit" value="1" class="mp-btn mp-btn-primary">Submit listing</button>
                </div>
            </form>
        </div>
    </section>
@endsection