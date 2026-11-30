@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Verify your email';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container mp-auth-wrap" style="max-width:480px;">
            <h1 class="mp-page-title">Check your email</h1>
            <p class="mp-breadcrumb">
                We sent a 6-digit code to <strong>{{ $user->email }}</strong>. It expires in {{ $ttlMinutes }} minutes.
            </p>

            @if (session('status'))
                <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
            @endif

            <form method="post" action="{{ route('marketplace.verify-email.store') }}" class="mp-form-card">
                @csrf
                <div class="mp-field">
                    <label for="otp-code">Sign-in code</label>
                    <input
                        id="otp-code"
                        name="code"
                        type="text"
                        class="mp-input mp-otp-input"
                        inputmode="numeric"
                        pattern="\d{6}"
                        maxlength="6"
                        autocomplete="one-time-code"
                        placeholder="000000"
                        required
                        autofocus
                    >
                    @error('code')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="mp-btn mp-btn-primary mp-btn-block">Verify and continue</button>
            </form>

            <div class="mp-verify-email-actions">
                <form method="post" action="{{ route('marketplace.verify-email.resend') }}" class="mp-inline-form">
                    @csrf
                    <button type="submit" class="mp-btn mp-btn-outline mp-btn-block">Send a new code</button>
                </form>
                <form method="post" action="{{ route('marketplace.verify-email.cancel') }}" class="mp-inline-form">
                    @csrf
                    <button type="submit" class="mp-btn mp-btn-outline mp-btn-block">Use a different account</button>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script{!! $cspScriptAttr ?? '' !!}>
    (function () {
        var el = document.getElementById('otp-code');
        if (!el) return;
        el.addEventListener('input', function () {
            el.value = el.value.replace(/\D/g, '').slice(0, 6);
        });
    })();
    </script>
@endpush