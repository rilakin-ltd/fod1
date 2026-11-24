@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Create account';
    $authMode = 'register';
@endphp

@section('content')
    @include('marketplace.auth.gate')
@endsection