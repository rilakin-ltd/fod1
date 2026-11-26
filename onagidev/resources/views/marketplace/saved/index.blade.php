@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Your library';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container">
            <h1 class="mp-page-title">Your library</h1>
            <p class="mp-breadcrumb">
                <a href="{{ route('marketplace.home') }}">Home</a>
                /
                <a href="{{ route('marketplace.account') }}">Account</a>
                / Library
            </p>

            @if (session('status'))
                <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
            @endif

            <div class="mp-library-tabs">
                <a href="{{ route('marketplace.saved.index', ['tab' => 'all']) }}" class="{{ $tab === 'all' ? 'is-active' : '' }}">
                    All ({{ $likesCount + $bookmarksCount }})
                </a>
                <a href="{{ route('marketplace.saved.index', ['tab' => 'likes']) }}" class="{{ $tab === 'likes' ? 'is-active' : '' }}">
                    <i data-lucide="heart" style="width:14px;height:14px;vertical-align:-2px;"></i> Likes ({{ $likesCount }})
                </a>
                <a href="{{ route('marketplace.saved.index', ['tab' => 'bookmarks']) }}" class="{{ $tab === 'bookmarks' ? 'is-active' : '' }}">
                    <i data-lucide="bookmark" style="width:14px;height:14px;vertical-align:-2px;"></i> Bookmarks ({{ $bookmarksCount }})
                </a>
            </div>

            @if ($favourites->isEmpty())
                <div class="mp-empty">
                    @if ($tab === 'likes')
                        You have not liked any listings yet. Tap <strong>Like</strong> on a product to save it here.
                    @elseif ($tab === 'bookmarks')
                        No bookmarks yet. Use <strong>Bookmark</strong> on a product to find it quickly later.
                    @else
                        Your liked and bookmarked products will appear here.
                    @endif
                </div>
            @else
                <div class="mp-listings mp-library-listings">
                    @foreach ($favourites as $favourite)
                        @if ($favourite->listing)
                            <div class="mp-library-item">
                                <span class="mp-library-item-badge">{{ $favourite->type->label() }}</span>
                                @include('marketplace.partials.listing-card', ['listing' => $favourite->listing])
                            </div>
                        @endif
                    @endforeach
                </div>
                <div style="margin-top:1.25rem;">{{ $favourites->links() }}</div>
            @endif
        </div>
    </section>
@endsection