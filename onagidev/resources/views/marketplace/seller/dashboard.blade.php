@extends('marketplace.seller.layout')

@php
    $pageTitle = 'Seller dashboard';
@endphp

@section('seller-content')
    <header class="mp-seller-header">
        <div>
            <h1 class="mp-page-title">Dashboard</h1>
            <p class="mp-breadcrumb">
                Welcome back, {{ $seller->display_name }}.
                @if ($seller->isServiceOriented())
                    You can list products and professional services (consulting, graduate talent, and more).
                @endif
            </p>
        </div>
        <div class="mp-seller-header-actions">
            <a href="{{ route('marketplace.seller.listings.create') }}" class="mp-btn mp-btn-outline">Post product</a>
            <a href="{{ route('marketplace.seller.listings.create', ['offer' => 'service']) }}" class="mp-btn mp-btn-primary">Offer service</a>
        </div>
    </header>

    @if (session('status'))
        <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
    @endif

    <div class="mp-dashboard-stats">
        <div class="mp-stat-card">
            <span class="mp-stat-label">Active live</span>
            <strong class="mp-stat-value">{{ $stats['active'] }}<small>/{{ $stats['max_active'] }}</small></strong>
        </div>
        <div class="mp-stat-card">
            <span class="mp-stat-label">Total listings</span>
            <strong class="mp-stat-value">{{ $stats['total'] }}</strong>
        </div>
        <div class="mp-stat-card">
            <span class="mp-stat-label">Products</span>
            <strong class="mp-stat-value">{{ $stats['products'] }}</strong>
        </div>
        <div class="mp-stat-card">
            <span class="mp-stat-label">Services</span>
            <strong class="mp-stat-value">{{ $stats['services'] }}</strong>
        </div>
        <div class="mp-stat-card">
            <span class="mp-stat-label">Drafts</span>
            <strong class="mp-stat-value">{{ $stats['draft'] }}</strong>
        </div>
        <div class="mp-stat-card">
            <span class="mp-stat-label">Published</span>
            <strong class="mp-stat-value">{{ $stats['published'] }}</strong>
        </div>
        <div class="mp-stat-card">
            <span class="mp-stat-label">Awaiting review</span>
            <strong class="mp-stat-value">{{ $stats['pending_review'] }}</strong>
        </div>
        <div class="mp-stat-card">
            <span class="mp-stat-label">Inbox unread</span>
            <strong class="mp-stat-value">{{ $stats['inbox_unread'] }}</strong>
        </div>
        <div class="mp-stat-card">
            <span class="mp-stat-label">Listing views</span>
            <strong class="mp-stat-value">{{ number_format($stats['views']) }}</strong>
        </div>
    </div>

    <div class="mp-dashboard-grid">
        <section class="mp-dashboard-panel">
            <div class="mp-dashboard-panel-head">
                <h2>Recent listings</h2>
                <a href="{{ route('marketplace.seller.listings.index') }}">View all</a>
            </div>
            @if ($recentListings->isEmpty())
                <p class="mp-muted-copy">No listings yet. Post a product or offer a service to get started.</p>
            @else
                <ul class="mp-dashboard-list">
                    @foreach ($recentListings as $listing)
                        <li>
                            <div>
                                <strong>{{ $listing->title }}</strong>
                                <span class="mp-dashboard-list-meta">
                                    {{ $listing->offer_type->label() }} · {{ $listing->status->label() }} · {{ $listing->formattedPrice() }}
                                </span>
                            </div>
                            <a href="{{ route('marketplace.seller.listings.edit', $listing) }}" class="mp-btn mp-btn-outline mp-btn-sm">Manage</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="mp-dashboard-panel">
            <div class="mp-dashboard-panel-head">
                <h2>Recent enquiries</h2>
                <a href="{{ route('marketplace.inbox.index') }}">Open inbox</a>
            </div>
            @if ($recentEnquiries->isEmpty())
                <p class="mp-muted-copy">Buyer messages will appear here when enquiries come in.</p>
            @else
                <ul class="mp-dashboard-list">
                    @foreach ($recentEnquiries as $conversation)
                        <li>
                            <div>
                                <strong>{{ $conversation->buyer?->name ?? 'Buyer' }}</strong>
                                <span class="mp-dashboard-list-meta">
                                    {{ $conversation->listing?->title }} · {{ $conversation->last_message_at?->diffForHumans() }}
                                </span>
                            </div>
                            <a href="{{ route('marketplace.inbox.show', $conversation) }}" class="mp-btn mp-btn-outline mp-btn-sm">Reply</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <section class="mp-dashboard-panel mp-dashboard-tips">
        <h2>Grow your visibility</h2>
        <ul class="mp-dashboard-tips-list">
            <li>Add clear photos for products; for services, highlight qualifications and availability.</li>
            <li>Use <strong>Graduate / professional</strong> or <strong>Consultant</strong> seller types if you offer expertise.</li>
            <li>Respond quickly from your inbox — buyers choose responsive sellers.</li>
        </ul>
    </section>
@endsection