@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Sign in';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container mp-auth-wrap">
            <h1 class="mp-page-title">Sign in</h1>
            <p class="mp-breadcrumb">Access your saved items, messages and seller tools.</p>

            <form method="post" action="{{ route('marketplace.login.store') }}" class="mp-form-card">
                @csrf
                <div class="mp-field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" class="mp-input" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>
                <div class="mp-field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" class="mp-input" required autocomplete="current-password">
                    @error('password')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>
                <label class="mp-check">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    Remember me
                </label>
                <button type="submit" class="mp-btn mp-btn-primary mp-btn-block">Sign in</button>
            </form>

            <p class="mp-auth-switch">New here? <a href="{{ route('marketplace.register') }}">Create an account</a></p>
        </div>
    </section>
@endsection