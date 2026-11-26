@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Shops';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container">
            <h1 class="mp-page-title">Shops directory</h1>
            <p class="mp-breadcrumb"><a href="{{ route('marketplace.home') }}">Home</a> / Shops</p>
            @if ($shops->isEmpty())
                <div class="mp-empty">No active shops yet.</div>
            @else
                <ul style="list-style:none;display:grid;gap:0.75rem;">
                    @foreach ($shops as $shop)
                        @php
                            $shopUser = $shop->user;
                        @endphp
                        <li>
                            <a href="{{ route('marketplace.shops.show', $shop->slug) }}" class="mp-shop-row">
                                <span class="mp-shop-row-avatar">
                                    @if ($shopUser?->avatarUrl())
                                        <img src="{{ $shopUser->avatarUrl() }}" alt="">
                                    @elseif ($shopUser)
                                        {{ $shopUser->profileInitials() }}
                                    @else
                                        ?
                                    @endif
                                </span>
                                <span>
                                    <strong style="color:var(--mp-text-strong, var(--mp-midnight));display:block;">{{ $shop->display_name }}</strong>
                                    <span style="display:block;font-size:0.85rem;color:var(--mp-muted);margin-top:0.25rem;">
                                        {{ $shop->county?->name }} · {{ $shop->published_listings_count ?? 0 }} listing(s)
                                    </span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
@endsection