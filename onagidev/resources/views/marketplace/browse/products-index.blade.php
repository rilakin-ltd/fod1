@extends('marketplace.layouts.app')

@php
    $pageTitle = 'All products';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container">
            <h1 class="mp-page-title">All products</h1>
            <p class="mp-breadcrumb"><a href="{{ route('marketplace.home') }}">Home</a> / Products</p>

            <form action="{{ route('marketplace.products.index') }}" method="get" style="display:flex;gap:0.5rem;margin-bottom:1.5rem;max-width:560px;">
                <input type="search" name="q" class="mp-input" value="{{ $query }}" placeholder="Search listings">
                <button type="submit" class="mp-btn mp-btn-primary">Search</button>
            </form>

            @if (count($listings) === 0)
                <div class="mp-empty">No listings match your search yet.</div>
            @else
                <div class="mp-listings">
                    @foreach ($listings as $listing)
                        @include('marketplace.partials.listing-card', ['listing' => $listing])
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection