@extends('marketplace.layouts.app')

@php
    $pageTitle = $page['title'];
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container" style="max-width:720px;">
            <h1 class="mp-page-title">{{ $page['heading'] }}</h1>
            <p class="mp-breadcrumb"><a href="{{ route('marketplace.home') }}">Home</a> / {{ $page['title'] }}</p>
            <div class="mp-prose">
                @foreach ($page['body'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    </section>
@endsection