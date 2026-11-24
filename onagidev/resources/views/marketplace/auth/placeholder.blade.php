@extends('marketplace.layouts.app')

@php
    $pageTitle = $title ?? 'Coming soon';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container" style="max-width:520px;">
            <h1 class="mp-page-title">{{ $heading }}</h1>
            <p style="color:var(--mp-muted);line-height:1.75;margin-bottom:1.25rem;">{{ $message }}</p>
            <a href="{{ route('marketplace.home') }}" class="mp-btn mp-btn-outline">Back to marketplace</a>
        </div>
    </section>
@endsection