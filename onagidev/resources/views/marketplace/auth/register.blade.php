@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Create account';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container mp-auth-wrap">
            <h1 class="mp-page-title">Create your account</h1>
            <p class="mp-breadcrumb">One account for buying and selling on FODM.</p>

            <form method="post" action="{{ route('marketplace.register.store') }}" class="mp-form-card">
                @csrf
                <div class="mp-field">
                    <label for="name">Full name</label>
                    <input id="name" name="name" type="text" class="mp-input" value="{{ old('name') }}" required autocomplete="name">
                    @error('name')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>
                <div class="mp-field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" class="mp-input" value="{{ old('email') }}" required autocomplete="email">
                    @error('email')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>
                <div class="mp-field">
                    <label for="phone">Phone number</label>
                    <input id="phone" name="phone" type="tel" class="mp-input" value="{{ old('phone') }}" required autocomplete="tel" placeholder="e.g. 2547XXXXXXXX">
                    @error('phone')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>
                <div class="mp-field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" class="mp-input" required autocomplete="new-password">
                    @error('password')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>
                <div class="mp-field">
                    <label for="password_confirmation">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="mp-input" required autocomplete="new-password">
                </div>
                <button type="submit" class="mp-btn mp-btn-primary mp-btn-block">Create account</button>
            </form>

            <p class="mp-auth-switch">Already have an account? <a href="{{ route('marketplace.login') }}">Sign in</a></p>
        </div>
    </section>
@endsection