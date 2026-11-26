@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Account';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container" style="max-width:760px;">
            <h1 class="mp-page-title">Your account</h1>

            @if (session('status'))
                <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
            @endif

            @include('marketplace.partials.profile-header', [
                'profileUser' => $user,
                'displayName' => $user->name,
                'subtitle' => ucfirst($user->role->value) . ' · ' . $user->email,
            ])

            <form
                method="post"
                action="{{ route('marketplace.account.profile-photos.update') }}"
                enctype="multipart/form-data"
                class="mp-form-card mp-account-photos-form"
            >
                @csrf
                <h2 class="mp-account-section-title">Profile photos</h2>
                <p class="mp-field-hint" style="margin-top:0;">
                    Your personal picture and cover (for your account). They are <strong>not</strong> the same as your shop logo and cover — sellers manage those under
                    @if ($user->sellerProfile)
                        <a href="{{ route('marketplace.seller.branding.edit') }}">Shop branding</a>.
                    @else
                        Shop branding once you onboard as a seller.
                    @endif
                </p>

                <div class="mp-account-photo-fields">
                    <div class="mp-field">
                        <label for="avatar">Profile picture</label>
                        <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" class="mp-input">
                        @error('avatar')<p class="mp-field-error">{{ $message }}</p>@enderror
                        @if ($user->avatarUrl())
                            <label class="mp-check" style="margin-top:0.5rem;">
                                <input type="checkbox" name="remove_avatar" value="1">
                                Remove current profile picture
                            </label>
                        @endif
                        <div id="avatar-preview" class="mp-account-photo-preview" hidden></div>
                    </div>

                    <div class="mp-field">
                        <label for="cover">Cover photo</label>
                        <input id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp" class="mp-input">
                        @error('cover')<p class="mp-field-error">{{ $message }}</p>@enderror
                        @if ($user->coverUrl())
                            <label class="mp-check" style="margin-top:0.5rem;">
                                <input type="checkbox" name="remove_cover" value="1">
                                Remove current cover photo
                            </label>
                        @endif
                        <div id="cover-preview" class="mp-account-photo-preview mp-account-photo-preview--cover" hidden></div>
                    </div>
                </div>

                <button type="submit" class="mp-btn mp-btn-primary">Save profile photos</button>
            </form>

            <div class="mp-form-card mp-account-library" style="margin-top:1rem;">
                <h2 class="mp-account-section-title">Your library</h2>
                <p class="mp-field-hint" style="margin-top:0;margin-bottom:0.85rem;">
                    Products you like or bookmark appear here for quick access.
                </p>
                <div class="mp-account-library-stats">
                    <a href="{{ route('marketplace.saved.index', ['tab' => 'likes']) }}" class="mp-account-library-stat">
                        <i data-lucide="heart" style="width:18px;height:18px;" aria-hidden="true"></i>
                        <span><strong>{{ $likesCount }}</strong> liked</span>
                    </a>
                    <a href="{{ route('marketplace.saved.index', ['tab' => 'bookmarks']) }}" class="mp-account-library-stat">
                        <i data-lucide="bookmark" style="width:18px;height:18px;" aria-hidden="true"></i>
                        <span><strong>{{ $bookmarksCount }}</strong> bookmarked</span>
                    </a>
                </div>
                <a href="{{ route('marketplace.saved.index') }}" class="mp-btn mp-btn-outline" style="margin-top:0.75rem;">Open library</a>
            </div>

            <div class="mp-form-card" style="margin-top:1rem;">
                <h2 class="mp-account-section-title">Account details</h2>
                <p><strong>Name:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Phone:</strong> {{ $user->phone }}</p>
                <p><strong>Role:</strong> {{ ucfirst($user->role->value) }}</p>
            </div>

            @if ($user->sellerProfile)
                <div class="mp-form-card" style="margin-top:1rem;">
                    <h2 class="mp-account-section-title">Seller profile</h2>
                    <p><strong>Shop name:</strong> {{ $user->sellerProfile->display_name }}</p>
                    <p><strong>Status:</strong> {{ ucfirst($user->sellerProfile->status->value) }}</p>
                    <p><strong>Location:</strong> {{ $user->sellerProfile->town }}, {{ $user->sellerProfile->county?->name }}</p>
                    <p style="margin-top:0.75rem;">
                        <a href="{{ route('marketplace.shops.show', $user->sellerProfile->slug) }}">View public storefront</a>
                        ·
                        <a href="{{ route('marketplace.seller.dashboard') }}">Seller dashboard</a>
                        ·
                        <a href="{{ route('marketplace.seller.branding.edit') }}">Shop logo &amp; cover</a>
                    </p>
                    @if ($user->sellerProfile->isServiceOriented())
                        <p style="font-size:0.9rem;color:var(--mp-muted);margin-top:0.5rem;">
                            Your profile supports service listings — post consulting, graduate talent, and other professional offers from the dashboard.
                        </p>
                    @endif
                </div>
            @else
                <div class="mp-cta" style="margin-top:1.25rem;text-align:left;">
                    <h3>Become a seller</h3>
                    <p>Set up your profile to sell products or offer professional services on FODM.</p>
                    <a href="{{ route('marketplace.seller.onboarding') }}" class="mp-btn mp-btn-primary">Start seller onboarding</a>
                </div>
            @endif

            @if ($user->isAdmin())
                <p style="margin-top:1rem;">
                    <a href="{{ route('marketplace.admin.listings.pending') }}">Moderate pending listings</a>
                </p>
            @endif

            <form method="post" action="{{ route('marketplace.logout') }}" style="margin-top:1.5rem;">
                @csrf
                <button type="submit" class="mp-btn mp-btn-outline">Sign out</button>
            </form>
        </div>
    </section>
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
            if (!file || !file.type.match(/^image\//)) {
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
    bindPreview('avatar', 'avatar-preview', false);
    bindPreview('cover', 'cover-preview', true);
})();
</script>
@endpush