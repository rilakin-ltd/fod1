@extends('marketplace.admin.layout')

@php
    $pageTitle = 'Admin overview';
@endphp

@section('admin-content')
    <header class="mp-seller-header">
        <div>
            <h1 class="mp-page-title">Admin dashboard</h1>
            <p class="mp-breadcrumb">Platform activity, moderation, and catalogue health at a glance.</p>
        </div>
        <div class="mp-seller-header-actions">
            @if ($stats['pending_moderation'] > 0)
                <a href="{{ route('marketplace.admin.listings.pending') }}" class="mp-btn mp-btn-primary">
                    Review {{ $stats['pending_moderation'] }} pending
                </a>
            @endif
            <a href="{{ route('marketplace.admin.categories.index') }}" class="mp-btn mp-btn-outline">Category catalogue</a>
        </div>
    </header>

  @if (session('status'))
        <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
    @endif

    <div class="mp-dashboard-stats">
        <div class="mp-stat-card">
            <span class="mp-stat-label">Users</span>
            <strong class="mp-stat-value">{{ $stats['users'] }}</strong>
        </div>
        <div class="mp-stat-card">
            <span class="mp-stat-label">Shops</span>
            <strong class="mp-stat-value">{{ $stats['shops'] }}</strong>
        </div>
        <div class="mp-stat-card">
            <span class="mp-stat-label">Published listings</span>
            <strong class="mp-stat-value">{{ $stats['listings_published'] }}</strong>
        </div>
        <div class="mp-stat-card">
            <span class="mp-stat-label">Pending moderation</span>
            <strong class="mp-stat-value">{{ $stats['pending_moderation'] }}</strong>
        </div>
        <div class="mp-stat-card">
            <span class="mp-stat-label">Draft listings</span>
            <strong class="mp-stat-value">{{ $stats['listings_draft'] }}</strong>
        </div>
        <div class="mp-stat-card">
            <span class="mp-stat-label">Conversations</span>
            <strong class="mp-stat-value">{{ $stats['conversations'] }}</strong>
        </div>
        <div class="mp-stat-card">
            <span class="mp-stat-label">Likes &amp; saves</span>
            <strong class="mp-stat-value">{{ $stats['favourites'] }}</strong>
        </div>
        <div class="mp-stat-card">
            <span class="mp-stat-label">Listing views</span>
            <strong class="mp-stat-value">{{ number_format($stats['listing_views']) }}</strong>
        </div>
    </div>

    <div class="mp-dashboard-grid">
        <section class="mp-dashboard-panel">
            <div class="mp-dashboard-panel-head">
                <h2>Users by role</h2>
            </div>
            <ul class="mp-dashboard-list">
                <li>
                    <div>
                        <strong>Buyers</strong>
                    </div>
                    <span>{{ $stats['buyers'] }}</span>
                </li>
                <li>
                    <div>
                        <strong>Sellers</strong>
                    </div>
                    <span>{{ $stats['sellers'] }}</span>
                </li>
                <li>
                    <div>
                        <strong>Admins</strong>
                    </div>
                    <span>{{ $stats['admins'] }}</span>
                </li>
            </ul>
        </section>

        <section class="mp-dashboard-panel">
            <div class="mp-dashboard-panel-head">
                <h2>Listing statuses</h2>
            </div>
            <ul class="mp-dashboard-list">
                <li><div><strong>Total</strong></div><span>{{ $stats['listings_total'] }}</span></li>
                <li><div><strong>Published</strong></div><span>{{ $stats['listings_published'] }}</span></li>
                <li><div><strong>Pending</strong></div><span>{{ $stats['listings_pending'] }}</span></li>
                <li><div><strong>Rejected</strong></div><span>{{ $stats['listings_rejected'] }}</span></li>
                <li><div><strong>Sold</strong></div><span>{{ $stats['listings_sold'] }}</span></li>
            </ul>
        </section>
    </div>

    <section class="mp-dashboard-panel" style="margin-bottom:1.25rem;">
        <div class="mp-dashboard-panel-head">
            <h2>Category catalogue (JSON)</h2>
            <a href="{{ route('marketplace.admin.categories.index') }}">Open browser</a>
        </div>
        <dl class="mp-admin-dl">
            <dt>Version</dt>
            <dd><code>{{ $catalogue['catalogue_version'] }}</code> (schema {{ $catalogue['schema_version'] }})</dd>
            <dt>Indexed nodes</dt>
            <dd>{{ number_format($catalogue['indexed_nodes']) }} · {{ $catalogue['indexed_roots'] }} roots · {{ number_format($catalogue['selectable_active']) }} selectable active</dd>
            <dt>Field definitions</dt>
            <dd>{{ number_format($catalogue['field_definitions']) }} fields · {{ number_format($catalogue['field_profiles']) }} profiles</dd>
            <dt>File checksum</dt>
            <dd><code class="mp-admin-mono">{{ \Illuminate\Support\Str::limit($catalogue['sha256'], 24, '…') }}</code></dd>
        </dl>
    </section>

    <div class="mp-dashboard-grid">
        <section class="mp-dashboard-panel">
            <div class="mp-dashboard-panel-head">
                <h2>Recent listings</h2>
            </div>
            @if ($recentListings->isEmpty())
                <p class="mp-muted-copy">No listings yet.</p>
            @else
                <ul class="mp-dashboard-list">
                    @foreach ($recentListings as $listing)
                        <li>
                            <div>
                                <strong>{{ $listing->title }}</strong>
                                <span class="mp-dashboard-list-meta">
                                    {{ $listing->sellerProfile?->display_name }} · {{ $listing->status->label() }}
                                </span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="mp-dashboard-panel">
            <div class="mp-dashboard-panel-head">
                <h2>New shops</h2>
            </div>
            @if ($recentShops->isEmpty())
                <p class="mp-muted-copy">No seller profiles yet.</p>
            @else
                <ul class="mp-dashboard-list">
                    @foreach ($recentShops as $shop)
                        <li>
                            <div>
                                <strong>{{ $shop->display_name }}</strong>
                                <span class="mp-dashboard-list-meta">
                                    {{ $shop->user?->email }} · {{ $shop->created_at?->diffForHumans() }}
                                </span>
                            </div>
                            <a href="{{ route('marketplace.shops.show', $shop->slug) }}" class="mp-btn mp-btn-outline mp-btn-sm" target="_blank" rel="noopener">View</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection