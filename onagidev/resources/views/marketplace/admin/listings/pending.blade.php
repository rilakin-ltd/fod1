@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Pending listings';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container" style="max-width:960px;">
            <h1 class="mp-page-title">Pending listings</h1>
            <p class="mp-breadcrumb">Admin moderation queue</p>

            @if (session('status'))
                <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
            @endif

            @if ($listings->isEmpty())
                <div class="mp-empty">No listings awaiting approval.</div>
            @else
                @foreach ($listings as $listing)
                    <div class="mp-form-card" style="margin-bottom:0.75rem;">
                        <strong>{{ $listing->title }}</strong>
                        <p style="font-size:0.85rem;color:var(--mp-muted);margin:0.35rem 0 0.75rem;">
                            {{ $listing->sellerProfile?->display_name }} · {{ $listing->catalogueCategoryName() }} · {{ $listing->county?->name }}
                        </p>
                        <p style="font-size:0.9rem;line-height:1.6;margin-bottom:1rem;">{{ \Illuminate\Support\Str::limit($listing->description, 220) }}</p>
                        <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                            <form method="post" action="{{ route('marketplace.admin.listings.approve', $listing) }}">
                                @csrf
                                <button type="submit" class="mp-btn mp-btn-primary">Approve</button>
                            </form>
                            <form method="post" action="{{ route('marketplace.admin.listings.reject', $listing) }}" style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;">
                                @csrf
                                <input type="text" name="rejection_reason" class="mp-input" placeholder="Rejection reason" required style="min-width:220px;">
                                <button type="submit" class="mp-btn mp-btn-outline">Reject</button>
                            </form>
                        </div>
                    </div>
                @endforeach
                <div style="margin-top:1rem;">{{ $listings->links() }}</div>
            @endif
        </div>
    </section>
@endsection