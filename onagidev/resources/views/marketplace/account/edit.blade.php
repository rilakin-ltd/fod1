@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Edit profile';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container" style="max-width:760px;">
            <p class="mp-breadcrumb">
                <a href="{{ route('marketplace.account') }}">Your account</a> / Edit profile
            </p>
            <h1 class="mp-page-title">Edit profile</h1>

            @if (session('status'))
                <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
            @endif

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
                    Your personal picture and cover (for your account). They are <strong>not</strong> the same as your shop logo and cover - sellers manage those under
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

            <form method="post" action="{{ route('marketplace.account.details.update') }}" class="mp-form-card" style="margin-top:1rem;">
                @csrf
                <h2 class="mp-account-section-title">Account details</h2>
                <div class="mp-field">
                    <label for="account_name">Full name</label>
                    <input id="account_name" name="name" type="text" class="mp-input" value="{{ old('name', $user->name) }}" required autocomplete="name">
                    @error('name')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>
                <div class="mp-field">
                    <label for="account_email">Email</label>
                    <input id="account_email" name="email" type="email" class="mp-input" value="{{ old('email', $user->email) }}" required autocomplete="email">
                    @error('email')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="mp-btn mp-btn-primary">Save account details</button>
            </form>

            <form method="post" action="{{ route('marketplace.account.password.update') }}" class="mp-form-card" style="margin-top:1rem;">
                @csrf
                <h2 class="mp-account-section-title">Sign-in password</h2>
                @if ($user->usesGoogleSignIn())
                    <p class="mp-field-hint" style="margin-top:0;margin-bottom:0.85rem;">
                        You can sign in with Google
                        @if ($user->hasPasswordLogin())
                            or with the password below.
                        @else
                            . Optionally create a password to sign in with email as well.
                        @endif
                    </p>
                @endif

                @if (! $user->canSetPasswordWithoutCurrent())
                    @include('marketplace.partials.password-field', [
                        'id' => 'account-current-password',
                        'name' => 'current_password',
                        'label' => 'Current password',
                        'placeholder' => 'Current password',
                        'autocomplete' => 'current-password',
                        'variant' => 'default',
                    ])
                    @error('current_password')<p class="mp-field-error">{{ $message }}</p>@enderror
                @endif

                @include('marketplace.partials.password-field', [
                    'id' => 'account-password',
                    'name' => 'password',
                    'label' => 'New password',
                    'placeholder' => 'New password',
                    'autocomplete' => 'new-password',
                    'variant' => 'default',
                ])
                @error('password')<p class="mp-field-error">{{ $message }}</p>@enderror

                @include('marketplace.partials.password-field', [
                    'id' => 'account-password-confirmation',
                    'name' => 'password_confirmation',
                    'label' => 'Confirm new password',
                    'placeholder' => 'Confirm new password',
                    'autocomplete' => 'new-password',
                    'variant' => 'default',
                ])

                <button type="submit" class="mp-btn mp-btn-primary">
                    {{ $user->canSetPasswordWithoutCurrent() ? 'Create password' : 'Update password' }}
                </button>
            </form>

            <form method="post" action="{{ route('marketplace.account.phone.update') }}" class="mp-form-card" style="margin-top:1rem;">
                @csrf
                <h2 class="mp-account-section-title">Phone number</h2>
                <p class="mp-field-hint" style="margin-top:0;margin-bottom:0.85rem;">
                    Saved as {{ $user->phone ?: 'not set yet' }}. Used for sign-in recovery and optional seller contact on listings.
                </p>
                @include('marketplace.partials.phone-field', [
                    'idPrefix' => 'account-phone',
                    'label' => 'Contact / phone number',
                    'selectedCountry' => old('phone_country', $phoneSplit['country_code'] ?? null),
                    'nationalValue' => old('phone_national', $phoneSplit['national'] ?? ''),
                ])
                <button type="submit" class="mp-btn mp-btn-primary">Save phone number</button>
            </form>

            <p style="margin-top:1.25rem;">
                <a href="{{ route('marketplace.account') }}" class="mp-btn mp-btn-outline">Back to your account</a>
            </p>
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