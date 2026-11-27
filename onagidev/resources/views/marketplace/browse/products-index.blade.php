@extends('marketplace.layouts.app')

@php
    $pageTitle = 'All products';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container">
            <h1 class="mp-page-title">All products</h1>
            <p class="mp-breadcrumb"><a href="{{ route('marketplace.home') }}">Home</a> / Products</p>

            <form action="{{ route('marketplace.products.index') }}" method="get" class="mp-filter-bar">
                <input type="search" name="q" class="mp-input" value="{{ $query }}" placeholder="Search listings">
                <select name="county_id" class="mp-input">
                    <option value="">All counties</option>
                    @foreach ($counties as $county)
                        <option value="{{ $county->id }}" @selected(($filters['county_id'] ?? '') == $county->id)>{{ $county->name }}</option>
                    @endforeach
                </select>
                <select name="condition" class="mp-input">
                    <option value="">Any condition</option>
                    @foreach ($conditions as $condition)
                        <option value="{{ $condition->value }}" @selected(($filters['condition'] ?? '') === $condition->value)>{{ $condition->label() }}</option>
                    @endforeach
                </select>
                <select name="sort" class="mp-input">
                    <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Newest</option>
                    <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Price: low to high</option>
                    <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Price: high to low</option>
                </select>
                <button type="submit" class="mp-btn mp-btn-primary">Filter</button>
            </form>

            @if ($listings->isEmpty())
                <div class="mp-empty">No listings match your search yet.</div>
            @else
                <div class="mp-listings">
                    @foreach ($listings as $listing)
                        @include('marketplace.partials.listing-card', ['listing' => $listing])
                    @endforeach
                </div>
                <div class="mp-pagination-wrap">{{ $listings->links() }}</div>
            @endif
        </div>
    </section>
@endsection