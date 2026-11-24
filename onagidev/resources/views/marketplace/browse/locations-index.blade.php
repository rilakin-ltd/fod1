@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Locations';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container">
            <h1 class="mp-page-title">Locations</h1>
            <p class="mp-breadcrumb"><a href="{{ route('marketplace.home') }}">Home</a> / Locations</p>
            <p style="margin-bottom:1.25rem;color:var(--mp-muted);">Browse by county (sample data during development).</p>
            <ul style="list-style:none;display:grid;gap:0.5rem;max-width:520px;">
                @foreach ($counties as $county)
                    <li style="display:flex;justify-content:space-between;padding:0.75rem 1rem;background:var(--mp-white);border:1px solid var(--mp-border);border-radius:var(--mp-radius);">
                        <span>{{ $county['name'] }}</span>
                        <span style="color:var(--mp-muted);font-size:0.875rem;">{{ $county['listings_count'] }} listing(s)</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endsection