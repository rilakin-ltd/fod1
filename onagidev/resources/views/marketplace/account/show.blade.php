@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Account';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container mp-auth-wrap" style="max-width:720px;">
            <h1 class="mp-page-title">Your account</h1>

            @if (session('status'))
                <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
            @endif

            <div class="mp-form-card">
                <p><strong>Name:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Phone:</strong> {{ $user->phone }}</p>
                <p><strong>Role:</strong> {{ ucfirst($user->role->value) }}</p>
            </div>

            @if ($user->sellerProfile)
                <div class="mp-form-card" style="margin-top:1rem;">
                    <h2 style="font-size:1.1rem;font-weight:800;color:var(--mp-text-strong, var(--mp-midnight));margin-bottom:0.75rem;">Seller profile</h2>
                    <p><strong>Shop name:</strong> {{ $user->sellerProfile->display_name }}</p>
                    <p><strong>Status:</strong> {{ ucfirst($user->sellerProfile->status->value) }}</p>
                    <p><strong>Location:</strong> {{ $user->sellerProfile->town }}, {{ $user->sellerProfile->county?->name }}</p>
                    <p style="margin-top:0.75rem;">
                        <a href="{{ route('marketplace.shops.show', $user->sellerProfile->slug) }}">View public storefront</a>
                        ·
                        <a href="{{ route('marketplace.seller.dashboard') }}">Seller dashboard</a>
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