@extends('marketplace.seller.layout')

@php
    $pageTitle = 'Shop branding';
@endphp

@section('seller-content')
    <header class="mp-seller-header">
        <div>
            <h1 class="mp-page-title">Shop branding</h1>
            <p class="mp-breadcrumb">
                Logo and cover for your public storefront — separate from your personal account photos.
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
        <h2 class="mp-account-section-title">Storefront photos</h2>
        <p class="mp-field-hint" style="margin-top:0;">
            Shown on your shop page and in the shops directory. Retail shops, service providers, and other seller types can use their own branding here.
            If you leave these empty, buyers still see your <a href="{{ route('marketplace.account') }}">personal account</a> photos as a fallback.
        </p>

        <div class="mp-account-photo-fields">
            <div class="mp-field">
                <label for="shop_avatar">Shop logo / profile image</label>
                @if ($seller->avatarUrl())
                    <div class="mp-account-photo-preview" style="margin-bottom:0.5rem;">
                        <img src="{{ $seller->avatarUrl() }}" alt="Current shop logo">
                    </div>
                @endif
                <input id="shop_avatar" name="shop_avatar" type="file" accept="image/jpeg,image/png,image/webp" class="mp-input">
                @error('shop_avatar')<p class="mp-field-error">{{ $message }}</p>@enderror
                @if ($seller->avatar_path)
                    <label class="mp-check" style="margin-top:0.5rem;">
                        <input type="checkbox" name="remove_shop_avatar" value="1">
                        Remove current shop logo
                    </label>
                @endif
                <div id="shop-avatar-preview" class="mp-account-photo-preview" hidden></div>
            </div>

            <div class="mp-field">
                <label for="shop_cover">Shop cover photo</label>
                @if ($seller->coverUrl())
                    <div class="mp-account-photo-preview mp-account-photo-preview--cover" style="margin-bottom:0.5rem;">
                        <img src="{{ $seller->coverUrl() }}" alt="Current shop cover">
                    </div>
                @endif
                <input id="shop_cover" name="shop_cover" type="file" accept="image/jpeg,image/png,image/webp" class="mp-input">
                @error('shop_cover')<p class="mp-field-error">{{ $message }}</p>@enderror
                @if ($seller->cover_path)
                    <label class="mp-check" style="margin-top:0.5rem;">
                        <input type="checkbox" name="remove_shop_cover" value="1">
                        Remove current shop cover
                    </label>
                @endif
                <div id="shop-cover-preview" class="mp-account-photo-preview mp-account-photo-preview--cover" hidden></div>
            </div>
        </div>

        <button type="submit" class="mp-btn mp-btn-primary">Save shop photos</button>
    </form>
@endsection

@push('scripts')
<script>
(function () {
    function bindPreview(inputId, previewId, isCover) {
        var input = document.getElementById(inputId);
        var preview = document.getElementById(previewId);
        if (!input || !preview) return;
        var objectUrl = null;
        input.addEventListener('change', function () {
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            preview.innerHTML = '';
            var file = input.files && input.files[0];
            if (!file) {
                preview.hidden = true;
                return;
            }
            objectUrl = URL.createObjectURL(file);
            var img = document.createElement('img');
            img.src = objectUrl;
            img.alt = 'Preview';
            preview.appendChild(img);
            preview.hidden = false;
        });
    }
    bindPreview('shop_avatar', 'shop-avatar-preview', false);
    bindPreview('shop_cover', 'shop-cover-preview', true);
})();
</script>
@endpush