@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Saved products';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container">
            <h1 class="mp-page-title">Saved products</h1>
            <p class="mp-breadcrumb"><a href="{{ route('marketplace.home') }}">Home</a> / Saved</p>

            @if ($favourites->isEmpty())
                <div class="mp-empty">You have not saved any products yet.</div>
            @else
                <div class="mp-listings">
                    @foreach ($favourites as $favourite)
                        @if ($favourite->listing)
                            @include('marketplace.partials.listing-card', ['listing' => $favourite->listing])
                        @endif
                    @endforeach
                </div>
                <div style="margin-top:1.25rem;">{{ $favourites->links() }}</div>
            @endif
        </div>
    </section>
@endsection