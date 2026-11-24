@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Categories';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container">
            <h1 class="mp-page-title">Categories</h1>
            <p class="mp-breadcrumb"><a href="{{ route('marketplace.home') }}">Home</a> / Categories</p>
            <div class="mp-categories" style="grid-template-columns:repeat(auto-fit,minmax(140px,1fr));">
                @foreach ($categories as $category)
                    <a href="{{ route('marketplace.categories.show', $category['slug']) }}" class="mp-category-card">
                        <i data-lucide="{{ $category['icon'] }}" style="width:22px;height:22px;"></i>
                        {{ $category['name'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection