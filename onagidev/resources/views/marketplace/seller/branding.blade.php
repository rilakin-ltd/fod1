@extends('marketplace.seller.layout')

@php
    $pageTitle = 'Shop branding';
@endphp

@section('seller-content')
    <header class="mp-seller-header">
        <div>
            <h1 class="mp-page-title">Shop branding</h1>
            <p class="mp-breadcrumb">
                Logo and cover for your public storefront — separate from personal account photos.
            </p>
        </div>
        <a href="{{ route('marketplace.shops.show', $seller->slug) }}" class="mp-btn mp-btn-outline" target="_blank" rel="noopener">Preview storefront</a>
    </header>

    @if (session('status'))
        <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
    @endif

    <form
        method="post"
        action="{{ route('marketplace.seller.branding.update') }}"
        enctype="multipart/form-data"
        class="mp-form-card"
    >
        @csrf
        <input type="hidden" name="shop_cover_aspect" id="shop_cover_aspect" value="{{ old('shop_cover_aspect', $seller->cover_aspect ?? 'banner-standard') }}">
        <h2 class="mp-account-section-title">Storefront photos</h2>
        <p class="mp-field-hint" style="margin-top:0;">
            Shown on your shop page and in the shops directory. Drag and drop images into each area, or click to browse.
        </p>

        <div class="mp-account-photo-fields">
            @include('marketplace.partials.dropzone-file-field', [
                'id' => 'shop_avatar',
                'name' => 'shop_avatar',
                'label' => 'Shop logo / profile image',
                'variant' => 'avatar',
                'crop' => 'avatar',
                'hint' => 'Square logo works best. Max 2 MB.',
                'previewId' => 'shop-avatar-preview',
            ])
            @if ($seller->avatarUrl())
                <div class="mp-field">
                    <p class="mp-field-hint" style="margin:0;">Current logo:</p>
                    <div class="mp-account-photo-preview" style="margin-top:0.5rem;">
                        <img src="{{ $seller->avatarUrl() }}" alt="Current shop logo">
                    </div>
                    <label class="mp-check" style="margin-top:0.5rem;">
                        <input type="checkbox" name="remove_shop_avatar" value="1">
                        Remove current shop logo
                    </label>
                </div>
            @endif

            @include('marketplace.partials.dropzone-file-field', [
                'id' => 'shop_cover',
                'name' => 'shop_cover',
                'label' => 'Shop cover photo',
                'variant' => 'cover',
                'crop' => 'cover',
                'aspectField' => 'shop_cover_aspect',
                'hint' => 'Wide banner for your shop header. Max 5 MB.',
                'previewId' => 'shop-cover-preview',
            ])
            @if ($seller->coverUrl())
                <div class="mp-field">
                    <p class="mp-field-hint" style="margin:0;">Current cover:</p>
                    <div class="mp-account-photo-preview mp-account-photo-preview--cover" style="margin-top:0.5rem;">
                        <img src="{{ $seller->coverUrl() }}" alt="Current shop cover">
                    </div>
                    <label class="mp-check" style="margin-top:0.5rem;">
                        <input type="checkbox" name="remove_shop_cover" value="1">
                        Remove current shop cover
                    </label>
                </div>
            @endif
        </div>

        <button type="submit" class="mp-btn mp-btn-primary">Save shop photos</button>
    </form>
@endsection

@push('head')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
@endpush

@push('scripts')
    @include('marketplace.partials.image-crop-modal')
    @include('marketplace.partials.image-crop-script')
    @include('marketplace.partials.dropzone-file-script')
@endpush