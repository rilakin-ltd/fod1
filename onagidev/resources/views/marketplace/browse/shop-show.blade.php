@extends('marketplace.layouts.app')

@php
    $pageTitle = $shop['name'];
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container">
            <h1 class="mp-page-title">{{ $shop['name'] }}</h1>
            <p class="mp-breadcrumb">
                <a href="{{ route('marketplace.home') }}">Home</a> /
                <a href="{{ route('marketplace.shops.index') }}">Shops</a> /
                {{ $shop['name'] }}
            </p>
            <p style="color:var(--mp-muted);margin-bottom:1.5rem;">{{ $shop['county'] }}, Kenya · {{ $shop['listings_count'] }} active listing(s)</p>

            <div class="mp-listings">
                @foreach ($listings as $listing)
                    @include('marketplace.partials.listing-card', ['listing' => $listing])
                @endforeach
            </div>
        </div>
    </section>
@endsection