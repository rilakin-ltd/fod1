@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Seller workspace';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container mp-auth-wrap" style="max-width:720px;">
            <h1 class="mp-page-title">Seller workspace</h1>
            <p class="mp-breadcrumb">Welcome, {{ $seller->display_name }}</p>

            <div class="mp-form-card">
                <p>Status: <strong>{{ ucfirst($seller->status->value) }}</strong></p>
                <p style="margin-top:0.75rem;color:var(--mp-muted);line-height:1.7;">
                    Product listing creation, images, and moderation flows arrive in the next phase.
                    Your storefront is already available at
                    <a href="{{ route('marketplace.shops.show', $seller->slug) }}">{{ route('marketplace.shops.show', $seller->slug) }}</a>.
                </p>
            </div>

            <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-top:1.25rem;">
                <a href="{{ route('marketplace.account') }}" class="mp-btn mp-btn-outline">Account</a>
                <a href="{{ route('marketplace.shops.show', $seller->slug) }}" class="mp-btn mp-btn-primary">View shop</a>
            </div>
        </div>
    </section>
@endsection