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
                <input type="hidden" name="cover_aspect" id="cover_aspect" value="{{ old('cover_aspect', $user->cover_aspect ?? 'banner-standard') }}">
                <h2 class="mp-account-section-title">Profile photos</h2>
                <p class="mp-field-hint" style="margin-top:0;">
                    Your personal picture and cover (for your account). They are <strong>not</strong> the same as your shop logo and cover  - sellers manage those under
                    @if ($user->hasSellerAccess())
                        <a href="{{ route('marketplace.seller.branding.edit') }}">Shop branding</a>.
                    @else
                        Shop branding once you onboard as a seller.
                    @endif
                </p>

                <div class="mp-account-photo-fields">
                    @include('marketplace.partials.dropzone-file-field', [
                        'id' => 'avatar',
                        'name' => 'avatar',
                        'label' => 'Profile picture',
                        'variant' => 'avatar',
                        'crop' => 'avatar',
                        'hint' => 'Drag & drop or click. Max 2 MB.',
                        'previewId' => 'avatar-preview',
                    ])
                    @if ($user->avatarUrl())
                        <div class="mp-field">
                            <p class="mp-field-hint" style="margin:0;">Current picture:</p>
                            <div class="mp-account-photo-preview" style="margin-top:0.5rem;">
                                <img src="{{ $user->avatarUrl() }}" alt="">
                            </div>
                            <label class="mp-check" style="margin-top:0.5rem;">
                                <input type="checkbox" name="remove_avatar" value="1">
                                Remove current profile picture
                            </label>
                        </div>
                    @endif

                    @include('marketplace.partials.dropzone-file-field', [
                        'id' => 'cover',
                        'name' => 'cover',
                        'label' => 'Cover photo',
                        'variant' => 'cover',
                        'crop' => 'cover',
                        'aspectField' => 'cover_aspect',
                        'hint' => 'Drag & drop or click. Max 5 MB.',
                        'previewId' => 'cover-preview',
                    ])
                    @if ($user->coverUrl())
                        <div class="mp-field">
                            <p class="mp-field-hint" style="margin:0;">Current cover:</p>
                            <div class="mp-account-photo-preview mp-account-photo-preview--cover" style="margin-top:0.5rem;">
                                <img src="{{ $user->coverUrl() }}" alt="">
                            </div>
                            <label class="mp-check" style="margin-top:0.5rem;">
                                <input type="checkbox" name="remove_cover" value="1">
                                Remove current cover photo
                            </label>
                        </div>
                    @endif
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
                <p><strong>Role:</strong> {{ ucfirst($user->role->value) }}</p>
            </div>

            <form method="post" action="{{ route('marketplace.account.phone.update') }}" class="mp-form-card" style="margin-top:1rem;">
                @csrf
                <h2 class="mp-account-section-title">Phone number</h2>
                <p class="mp-field-hint" style="margin-top:0;margin-bottom:0.85rem;">
                    Saved as {{ $user->phone ?: 'not set yet' }}. Used for sign-in recovery and optional seller contact on listings.
                </p>
                @include('marketplace.partials.phone-field', [
                    'idPrefix' => 'account-phone',
                    'selectedCountry' => old('phone_country', $phoneSplit['country_code'] ?? null),
                    'nationalValue' => old('phone_national', $phoneSplit['national'] ?? ''),
                ])
                <button type="submit" class="mp-btn mp-btn-primary">Save phone number</button>
            </form>

            @if ($user->sellerProfile)
                @php $ownedShop = $user->sellerProfile; @endphp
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
                            Your profile supports service listings  - post consulting, graduate talent, and other professional offers from the dashboard.
                        </p>
                    @endif
                </div>
            @elseif ($user->hasSellerAccess())
                <div class="mp-form-card" style="margin-top:1rem;">
                    <h2 class="mp-account-section-title">Shops you manage</h2>
                    <p class="mp-field-hint">You were invited to help manage a shop. Open the seller workspace to post listings and reply to enquiries.</p>
                    <a href="{{ route('marketplace.seller.dashboard') }}" class="mp-btn mp-btn-primary" style="margin-top:0.75rem;">Open seller workspace</a>
                </div>
            @else
                <div class="mp-cta" style="margin-top:1.25rem;text-align:left;">
                    <h3>Become a seller</h3>
                    <p>Set up your profile to sell products or offer professional services on FODM.</p>
                    <a href="{{ route('marketplace.seller.onboarding') }}" class="mp-btn mp-btn-primary">Start seller onboarding</a>
                </div>
            @endif

            @if ($user->isAdmin())
                <div class="mp-cta" style="margin-top:1rem;text-align:left;">
                    <h3>Platform admin</h3>
                    <p>Review activity, moderation, and the JSON category catalogue.</p>
                    <a href="{{ route('marketplace.admin.dashboard') }}" class="mp-btn mp-btn-outline" style="margin-top:0.5rem;">Open admin dashboard</a>
                </div>
            @endif

            <form method="post" action="{{ route('marketplace.logout') }}" style="margin-top:1.5rem;">
                @csrf
                <button type="submit" class="mp-btn mp-btn-outline">Sign out</button>
            </form>
        </div>
    </section>
@endsection

@push('head')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
@endpush

@push('scripts')
    @include('marketplace.partials.image-crop-modal')
    @include('marketplace.partials.image-crop-script')
    @include('marketplace.partials.dropzone-file-script')
@endpush