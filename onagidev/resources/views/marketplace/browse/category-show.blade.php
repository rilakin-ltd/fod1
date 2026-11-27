@extends('marketplace.layouts.app')

@php
    $pageTitle = $category['name'];
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container">
            <h1 class="mp-page-title">{{ $category['name'] }}</h1>
            <p class="mp-breadcrumb">
                <a href="{{ route('marketplace.home') }}">Home</a> /
                <a href="{{ route('marketplace.categories.index') }}">Categories</a> /
                {{ $category['name'] }}
            </p>

            @if ($listings->isEmpty())
                <div class="mp-empty">No published listings in this category yet.</div>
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