@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Sign in';
    $authMode = 'login';
@endphp

@section('content')
    @include('marketplace.auth.gate')
@endsection