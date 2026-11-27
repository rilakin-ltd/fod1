@extends('marketplace.layouts.app')

@php
    $pageTitle = $shop->display_name;
    $shopUser = $shop->user;
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container">
            <p class="mp-breadcrumb">
                <a href="{{ route('marketplace.home') }}">Home</a> /
                <a href="{{ route('marketplace.shops.index') }}">All sellers</a> /
                {{ $shop->display_name }}
            </p>

            @if ($shopUser)
                @include('marketplace.partials.profile-header', [
                    'profileUser' => $shopUser,
                    'sellerProfile' => $shop,
                    'displayName' => $shop->display_name,
                    'subtitle' => $shop->seller_type->label() . ' · ' . $shop->town . ', ' . ($shop->county?->name ?? '') . ', Kenya',
                ])
            @else
                <h1 class="mp-page-title">{{ $shop->display_name }}</h1>
                <p style="color:var(--mp-muted);margin-bottom:0.75rem;">{{ $shop->town }}, {{ $shop->county?->name }}, Kenya</p>
            @endif

            @if ($shop->description)
                <p style="margin-bottom:1.5rem;line-height:1.75;max-width:720px;color:var(--mp-slate);">{{ $shop->description }}</p>
            @endif

            @if ($listings->isEmpty())
                <div class="mp-empty">This shop has no published listings yet.</div>
            @else
                <div class="mp-listings">
                    @foreach ($listings as $listing)
                        @include('marketplace.partials.listing-card', ['listing' => $listing])
                    @endforeach
                </div>
                <div class="mp-pagination-wrap">
                    {{ $listings->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection