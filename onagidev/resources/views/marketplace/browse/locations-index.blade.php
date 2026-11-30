@extends('marketplace.layouts.app')

@php
    use App\Support\Marketplace\MarketplaceSeo;

    $pageTitle = 'Browse listings by county';
    $pageDescription = MarketplaceSeo::clip(
        'Find products and services listed in each Kenyan county. Drill down by location on the Forum of Onagi Development Marketplace.'
    );
    $canonicalUrl = route('marketplace.locations.index', absolute: true);
    $pageRobots = 'noindex, follow';

    $breadcrumbItems = [
        ['name' => 'Home', 'url' => route('marketplace.home')],
        ['name' => 'Locations'],
    ];
    $structuredData = [MarketplaceSeo::breadcrumbSchema($breadcrumbItems)];
@endphp

@section('content')
    <section class="mp-section" aria-labelledby="mp-locations-heading">
        <div class="mp-container">
            <header>
                <h1 class="mp-page-title" id="mp-locations-heading">Locations</h1>
                @include('marketplace.partials.breadcrumb-nav', ['items' => $breadcrumbItems])
            </header>
            <p style="margin-bottom:1.25rem;color:var(--mp-muted);">Browse listings by Kenyan county.</p>
            <ul class="mp-locations-directory">
                @foreach ($counties as $county)
                    <li>
                        <span>{{ $county['name'] }}</span>
                        <span>{{ $county['listings_count'] }} listing(s)</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endsection