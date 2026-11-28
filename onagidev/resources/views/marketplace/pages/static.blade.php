@extends('marketplace.layouts.app')

@php
    $pageTitle = $page['title'];
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container" style="max-width:720px;">
            <h1 class="mp-page-title">{{ $page['heading'] }}</h1>
            <p class="mp-breadcrumb"><a href="{{ route('marketplace.home') }}">Home</a> / {{ $page['title'] }}</p>
            @if (! empty($page['updated']))
                <p class="mp-field-hint" style="margin-bottom:1rem;">Last updated: {{ $page['updated'] }}</p>
            @endif
            <div class="mp-prose">
                @foreach ($page['body'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    </section>
@endsection