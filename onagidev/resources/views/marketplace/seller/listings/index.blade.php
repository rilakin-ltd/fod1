@extends('marketplace.layouts.app')

@php
    $pageTitle = 'My listings';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container" style="max-width:960px;">
            <div class="mp-section-head">
                <div>
                    <h1 class="mp-page-title">My listings</h1>
                    <p style="color:var(--mp-muted);font-size:0.9rem;">{{ $activeCount }} / {{ $maxActive }} active listings</p>
                </div>
                <a href="{{ route('marketplace.seller.listings.create') }}" class="mp-btn mp-btn-primary">Post a product</a>
            </div>

            @if (session('status'))
                <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
            @endif

            @if ($listings->isEmpty())
                <div class="mp-empty">You have no listings yet. Create your first product listing.</div>
            @else
                <div style="display:grid;gap:0.75rem;">
                    @foreach ($listings as $listing)
                        <div class="mp-form-card" style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:1rem;align-items:center;">
                            <div>
                                <strong style="color:var(--mp-midnight);">{{ $listing->title }}</strong>
                                <p style="font-size:0.85rem;color:var(--mp-muted);margin-top:0.25rem;">
                                    {{ $listing->category?->name }} · {{ $listing->status->label() }} · {{ $listing->formattedPrice() }}
                                </p>
                                @if ($listing->rejection_reason)
                                    <p style="font-size:0.8rem;color:#b91c1c;margin-top:0.35rem;">{{ $listing->rejection_reason }}</p>
                                @endif
                            </div>
                            <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                                <a href="{{ route('marketplace.seller.listings.edit', $listing) }}" class="mp-btn mp-btn-outline">Edit</a>
                                @if ($listing->status !== \App\Enums\ListingStatus::Published)
                                    <form method="post" action="{{ route('marketplace.seller.listings.submit', $listing) }}">
                                        @csrf
                                        <button type="submit" class="mp-btn mp-btn-primary">Submit</button>
                                    </form>
                                @endif
                                @if ($listing->status === \App\Enums\ListingStatus::Published)
                                    <form method="post" action="{{ route('marketplace.seller.listings.sold', $listing) }}">
                                        @csrf
                                        <button type="submit" class="mp-btn mp-btn-outline">Mark sold</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div style="margin-top:1.25rem;">{{ $listings->links() }}</div>
            @endif
        </div>
    </section>
@endsection