@extends('marketplace.admin.layout')

@php
    $pageTitle = $node['name'] ?? $nodeId;
@endphp

@section('admin-content')
    <header class="mp-seller-header">
        <div>
            <nav class="mp-breadcrumb" aria-label="Category breadcrumb">
                @foreach ($breadcrumb as $crumb)
                    @if (! $loop->last)
                        <a href="{{ route('marketplace.admin.categories.show', $crumb['id']) }}">{{ $crumb['name'] }}</a>
                        <span aria-hidden="true"> › </span>
                    @else
                        <span>{{ $crumb['name'] }}</span>
                    @endif
                @endforeach
            </nav>
            <h1 class="mp-page-title" style="margin-top:0.35rem;">{{ $node['name'] ?? $nodeId }}</h1>
            <p class="mp-breadcrumb"><code>{{ $nodeId }}</code></p>
        </div>
        <div class="mp-seller-header-actions">
            <a href="{{ route('marketplace.admin.categories.index') }}" class="mp-btn mp-btn-outline">Back to catalogue</a>
        </div>
    </header>

    <div class="mp-dashboard-grid">
        <section class="mp-dashboard-panel">
            <h2>Node details</h2>
            <dl class="mp-admin-dl">
                <dt>Slug</dt>
                <dd>{{ $node['slug'] ?? '—' }}</dd>
                <dt>Listing type</dt>
                <dd>{{ $node['listing_type'] ?? '—' }}</dd>
                <dt>Active</dt>
                <dd>{{ ($node['active'] ?? true) ? 'Yes' : 'No' }}</dd>
                <dt>Selectable</dt>
                <dd>{{ ($node['selectable'] ?? false) ? 'Yes' : 'No' }}</dd>
                <dt>Field profile</dt>
                <dd><code>{{ $node['field_profile_id'] ?? $node['field_profile'] ?? '—' }}</code></dd>
                @if (($node['is_other'] ?? false) || str_ends_with($nodeId, '.other'))
                    <dt>Other leaf</dt>
                    <dd>Yes — requires detail text on listings</dd>
                @endif
            </dl>
        </section>

        <section class="mp-dashboard-panel">
            <h2>Listings in database</h2>
            <ul class="mp-dashboard-list">
                <li>
                    <div><strong>On this exact category</strong></div>
                    <span>{{ $listingCounts['all'] }} total · {{ $listingCounts['published'] }} published</span>
                </li>
                <li>
                    <div><strong>In this subtree</strong></div>
                    <span>{{ $listingCounts['subtree_published'] }} published</span>
                </li>
            </ul>
        </section>
    </div>

    @if ($form)
        <section class="mp-dashboard-panel" style="margin-top:1rem;">
            <h2>Resolved listing form</h2>
            <p class="mp-muted-copy">
                Merged schema sellers see when this leaf is selected (base + category fields).
            </p>
            <dl class="mp-admin-dl">
                <dt>Listing type</dt>
                <dd><code>{{ $form['listing_type'] ?? '—' }}</code></dd>
                <dt>Category fields</dt>
                <dd>{{ count($form['category_fields'] ?? []) }} fields</dd>
            </dl>
            @if (! empty($form['category_fields']))
                <ul class="mp-admin-field-list">
                    @foreach ($form['category_fields'] as $key => $field)
                        <li>
                            <code>{{ $key }}</code>
                            <span class="mp-muted-copy">{{ $field['type'] ?? $field['definition'] ?? 'field' }}</span>
                            @if ($field['required'] ?? false)
                                <span class="mp-admin-pill">required</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endif

    @if ($aliases !== [])
        <section class="mp-dashboard-panel" style="margin-top:1rem;">
            <h2>Navigation aliases</h2>
            <ul class="mp-dashboard-list">
                @foreach ($aliases as $alias)
                    <li>
                        <div>
                            <strong>{{ $alias['label'] }}</strong>
                            <span class="mp-dashboard-list-meta">→ {{ $alias['target_id'] }}</span>
                        </div>
                        <a href="{{ route('marketplace.admin.categories.show', $alias['target_id']) }}" class="mp-btn mp-btn-outline mp-btn-sm">Target</a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="mp-dashboard-panel" style="margin-top:1rem;">
        <div class="mp-dashboard-panel-head">
            <h2>Child categories ({{ count($children) }})</h2>
        </div>
        @if ($children === [])
            <p class="mp-muted-copy">This node has no children{{ ($node['selectable'] ?? false) ? '; it is a leaf.' : '.' }}</p>
        @else
            <div class="mp-admin-table-wrap">
                <table class="mp-admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Flags</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($children as $child)
                            <tr class="{{ $child['active'] ? '' : 'is-muted' }}">
                                <td>{{ $child['name'] }}</td>
                                <td><code>{{ $child['id'] }}</code></td>
                                <td>{{ $child['listing_type'] ?? '—' }}</td>
                                <td>
                                    @if (! $child['active'])<span class="mp-admin-pill mp-admin-pill-muted">inactive</span>@endif
                                    @if ($child['selectable'])<span class="mp-admin-pill">selectable</span>@endif
                                    @if ($child['has_children'])<span class="mp-admin-pill mp-admin-pill-muted">branch</span>@endif
                                </td>
                                <td>
                                    <a href="{{ route('marketplace.admin.categories.show', $child['id']) }}" class="mp-btn mp-btn-outline mp-btn-sm">Open</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection