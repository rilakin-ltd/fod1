@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Account';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container" style="max-width:760px;">
           

            @if (session('status'))
                <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
            @endif

            @include('marketplace.account.partials.notifications', ['user' => $user])

            @include('marketplace.partials.profile-header', [
                'profileUser' => $user,
                'displayName' => $user->name,
                'subtitle' => ucfirst($user->role->value) . ' · ' . $user->email,
                'coverEditUrl' => route('marketplace.account.edit'),
            ])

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
                <div class="mp-account-section-head">
                    <h2 class="mp-account-section-title" style="margin:0;">Account details</h2>
                    <a href="{{ route('marketplace.account.edit') }}" class="mp-account-section-edit">Edit</a>
                </div>
                <p style="margin-top:0.75rem;"><strong>Name:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Phone:</strong> {{ $user->phone ?: 'Not set' }}</p>
                <p><strong>Role:</strong> {{ ucfirst($user->role->value) }}</p>
            </div>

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
                            Your profile supports service listings - post consulting, graduate talent, and other professional offers from the dashboard.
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
                    <p>Set up your profile to sell products or offer professional services on {{ config('marketplace.short_name') }}.</p>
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