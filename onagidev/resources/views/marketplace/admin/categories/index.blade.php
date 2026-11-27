@extends('marketplace.admin.layout')

@php
    $pageTitle = 'Category catalogue';
    $jsonStats = is_array($snapshot['json_stats'] ?? null) ? $snapshot['json_stats'] : [];
@endphp

@section('admin-content')
    <header class="mp-seller-header">
        <div>
            <h1 class="mp-page-title">Category catalogue</h1>
            <p class="mp-breadcrumb">
                Live taxonomy from <code>fodm-marketplace-categories.json</code> — read-only overview for admins.
            </p>
        </div>
    </header>

    <section class="mp-dashboard-panel mp-admin-catalogue-meta">
        <h2>Catalogue file</h2>
        <dl class="mp-admin-dl">
            <dt>Version</dt>
            <dd><code>{{ $snapshot['catalogue_version'] }}</code> · schema <code>{{ $snapshot['schema_version'] }}</code></dd>
            <dt>Locale / currency</dt>
            <dd>{{ $snapshot['locale'] }} · {{ $snapshot['currency'] }}</dd>
            <dt>Indexed in app</dt>
            <dd>
                {{ number_format($snapshot['indexed_nodes']) }} nodes,
                {{ $snapshot['indexed_roots'] }} top-level,
                {{ number_format($snapshot['selectable_active']) }} selectable active,
                {{ number_format($snapshot['inactive_nodes']) }} inactive
            </dd>
            @if ($jsonStats !== [])
                <dt>Declared in JSON</dt>
                <dd>
                    @foreach ($jsonStats as $key => $value)
                        <span class="mp-admin-tag">{{ str_replace('_', ' ', $key) }}: {{ is_numeric($value) ? number_format((int) $value) : $value }}</span>
                    @endforeach
                </dd>
            @endif
            <dt>Fields &amp; types</dt>
            <dd>
                {{ number_format($snapshot['field_definitions']) }} field definitions,
                {{ number_format($snapshot['field_profiles']) }} profiles,
                {{ number_format($snapshot['listing_types']) }} listing types,
                {{ $snapshot['navigation_aliases'] }} alias groups
            </dd>
            <dt>Checksum</dt>
            <dd><code class="mp-admin-mono">{{ $snapshot['sha256'] }}</code></dd>
        </dl>
    </section>

    <section class="mp-dashboard-panel" style="margin-top:1rem;">
        <h2>Search categories</h2>
        <form method="get" action="{{ route('marketplace.admin.categories.index') }}" class="mp-admin-search-form">
            <input
                type="search"
                name="q"
                class="mp-input"
                value="{{ $searchQuery }}"
                placeholder="Search by name, id, or slug…"
                aria-label="Search category nodes"
            >
            <button type="submit" class="mp-btn mp-btn-primary">Search</button>
            @if ($searchQuery !== '')
                <a href="{{ route('marketplace.admin.categories.index') }}" class="mp-btn mp-btn-outline">Clear</a>
            @endif
        </form>

        @if ($searchQuery !== '')
            <p class="mp-muted-copy" style="margin-top:0.75rem;">
                {{ count($searchResults) }} match{{ count($searchResults) === 1 ? '' : 'es' }} (showing up to 50)
            </p>
            @if ($searchResults === [])
                <p class="mp-muted-copy">No categories matched “{{ $searchQuery }}”.</p>
            @else
                <div class="mp-admin-table-wrap" style="margin-top:0.75rem;">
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
                            @foreach ($searchResults as $row)
                                <tr>
                                    <td>{{ $row['name'] }}</td>
                                    <td><code>{{ $row['id'] }}</code></td>
                                    <td>{{ $row['listing_type'] ?? '—' }}</td>
                                    <td>
                                        @if (! $row['active'])<span class="mp-admin-pill mp-admin-pill-muted">inactive</span>@endif
                                        @if ($row['selectable'])<span class="mp-admin-pill">selectable</span>@endif
                                        @if ($row['has_children'])<span class="mp-admin-pill mp-admin-pill-muted">branch</span>@endif
                                    </td>
                                    <td>
                                        <a href="{{ route('marketplace.admin.categories.show', $row['id']) }}" class="mp-btn mp-btn-outline mp-btn-sm">Open</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif
    </section>

    <section class="mp-dashboard-panel" style="margin-top:1rem;">
        <div class="mp-dashboard-panel-head">
            <h2>Top-level categories</h2>
        </div>
        <div class="mp-admin-table-wrap">
            <table class="mp-admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>ID</th>
                        <th>Slug</th>
                        <th>Children</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roots as $root)
                        <tr class="{{ $root['active'] ? '' : 'is-muted' }}">
                            <td>{{ $root['name'] }}</td>
                            <td><code>{{ $root['id'] }}</code></td>
                            <td>{{ $root['slug'] ?? '—' }}</td>
                            <td>{{ $root['child_count'] }}</td>
                            <td>
                                <a href="{{ route('marketplace.admin.categories.show', $root['id']) }}" class="mp-btn mp-btn-outline mp-btn-sm">Browse</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection