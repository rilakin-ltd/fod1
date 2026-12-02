@php
    $authMode = $authMode ?? 'login';
    $isSignUp = $authMode === 'register';
@endphp

<section class="mp-auth-page" aria-label="Account access">
    <span class="mp-auth-deco mp-auth-deco--circle" aria-hidden="true"></span>
    <span class="mp-auth-deco mp-auth-deco--tri" aria-hidden="true"></span>

    <div class="mp-auth-mobile-layout">
        <header class="mp-auth-mobile-hero {{ $isSignUp ? 'is-register' : '' }}" aria-live="polite">
            <div class="mp-auth-mobile-hero-pane mp-auth-mobile-hero-pane--login">
                <p class="mp-auth-mobile-brand">{{ config('marketplace.short_name') }}</p>
                <h1 class="mp-auth-mobile-headline">Hello<br>Sign in!</h1>
            </div>
            <div class="mp-auth-mobile-hero-pane mp-auth-mobile-hero-pane--register">
                <p class="mp-auth-mobile-brand">{{ config('marketplace.short_name') }}</p>
                <h1 class="mp-auth-mobile-headline">Create your<br>account</h1>
            </div>
        </header>

        <div class="mp-container mp-auth-page-inner">
            <div
                id="mpAuthCard"
                class="mp-auth-card{{ $isSignUp ? ' mp-auth-card--sign-up' : '' }}"
                data-auth-mode="{{ $authMode }}"
                data-login-url="{{ route('marketplace.login') }}"
                data-register-url="{{ route('marketplace.register') }}"
            >
                <div
                    id="mpAuthSignIn"
                    class="mp-auth-form-container mp-auth-form-container--sign-in"
                    aria-hidden="{{ $isSignUp ? 'true' : 'false' }}"
                >
                    <div class="mp-auth-card-form-inner">
                        <h1 class="mp-auth-form-title mp-auth-form-title--desktop" id="auth-login-title">Sign in</h1>
                        <p class="mp-auth-form-hint mp-auth-form-hint--desktop">Use your email and password to continue.</p>

                        @if ($errors->any() && ! $isSignUp)
                            <div class="mp-alert mp-alert-error" role="alert">
                                Please check your email and password and try again.
                            </div>
                        @endif

                        <form method="post" action="{{ route('marketplace.login.store') }}" class="mp-auth-form">
                            @csrf

                            @include('marketplace.partials.auth-input', [
                                'id' => 'login-email',
                                'name' => 'email',
                                'type' => 'email',
                                'icon' => 'mail',
                                'label' => 'Email',
                                'placeholder' => 'Email',
                                'value' => old('email'),
                                'autocomplete' => 'email',
                                'autofocus' => ! $isSignUp,
                            ])

                            @include('marketplace.partials.password-field', [
                                'id' => 'login-password',
                                'name' => 'password',
                                'label' => 'Password',
                                'placeholder' => 'Password',
                                'autocomplete' => 'current-password',
                                'variant' => 'auth',
                            ])

                            <label class="mp-check mp-check--auth">
                                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                                Remember me
                            </label>

                            <button type="submit" class="mp-btn mp-btn-primary mp-btn-block mp-btn-pill mp-auth-submit-btn">Sign in</button>
                        </form>

                        @include('marketplace.partials.auth-google', ['label' => 'Sign in with Google'])

                        <p class="mp-auth-switch mp-auth-switch--mobile">
                            No account?
                            <button type="button" class="mp-auth-link-btn" data-auth-switch="register">Sign up</button>
                        </p>
                    </div>
                </div>

                <div
                    id="mpAuthSignUp"
                    class="mp-auth-form-container mp-auth-form-container--sign-up"
                    aria-hidden="{{ $isSignUp ? 'false' : 'true' }}"
                >
                    <div class="mp-auth-card-form-inner">
                        <h1 class="mp-auth-form-title mp-auth-form-title--desktop" id="auth-register-title">Create account</h1>
                        <p class="mp-auth-form-hint mp-auth-form-hint--desktop">Or use your email to register:</p>

                        @if ($errors->any() && $isSignUp)
                            <div class="mp-alert mp-alert-error" role="alert">
                                Please fix the highlighted fields below.
                            </div>
                        @endif

                        <form method="post" action="{{ route('marketplace.register.store') }}" class="mp-auth-form">
                            @csrf

                            @include('marketplace.partials.auth-input', [
                                'id' => 'register-name',
                                'name' => 'name',
                                'type' => 'text',
                                'icon' => 'user',
                                'label' => 'Full name',
                                'placeholder' => 'Full name',
                                'value' => old('name'),
                                'autocomplete' => 'name',
                                'autofocus' => $isSignUp,
                            ])

                            @include('marketplace.partials.auth-input', [
                                'id' => 'register-email',
                                'name' => 'email',
                                'type' => 'email',
                                'icon' => 'mail',
                                'label' => 'Email',
                                'placeholder' => 'Email',
                                'value' => old('email'),
                                'autocomplete' => 'email',
                            ])

                            @include('marketplace.partials.phone-field', [
                                'idPrefix' => 'register-phone',
                                'variant' => 'auth',
                                'showHint' => false,
                                'selectedCountry' => old('phone_country'),
                                'nationalValue' => old('phone_national'),
                            ])

                            @include('marketplace.partials.password-field', [
                                'id' => 'register-password',
                                'name' => 'password',
                                'label' => 'Password',
                                'placeholder' => 'Password',
                                'autocomplete' => 'new-password',
                                'variant' => 'auth',
                            ])

                            @include('marketplace.partials.password-field', [
                                'id' => 'register-password-confirmation',
                                'name' => 'password_confirmation',
                                'label' => 'Confirm password',
                                'placeholder' => 'Confirm password',
                                'autocomplete' => 'new-password',
                                'variant' => 'auth',
                            ])

                            @include('marketplace.partials.legal-consent-fields', ['variant' => 'auth'])

                            @if (($requiresCaptcha ?? false) && config('security.turnstile.site_key'))
                                @include('marketplace.partials.turnstile-field')
                            @endif
                            @error('cf-turnstile-response')
                                <p class="mp-field-error">{{ $message }}</p>
                            @enderror

                            <button type="submit" class="mp-btn mp-btn-primary mp-btn-block mp-btn-pill mp-auth-submit-btn">Sign up</button>
                        </form>

                        @include('marketplace.partials.auth-google', ['label' => 'Sign up with Google'])

                        <p class="mp-auth-switch mp-auth-switch--mobile">
                            Have an account?
                            <button type="button" class="mp-auth-link-btn" data-auth-switch="login">Sign in</button>
                        </p>
                    </div>
                </div>

                <div class="mp-auth-overlay-wrap">
                    <div class="mp-auth-overlay-track">
                        <div class="mp-auth-overlay-pane">
                            <p class="mp-auth-side-brand">{{ config('marketplace.short_name') }}</p>
                            <h2 class="mp-auth-side-title">Welcome back!</h2>
                            <p class="mp-auth-side-text">Already registered? Sign in to access your saved items, inbox, and seller dashboard.</p>
                            <button type="button" class="mp-auth-ghost-btn" data-auth-switch="login">Sign in</button>
                        </div>
                        <div class="mp-auth-overlay-pane">
                            <p class="mp-auth-side-brand">{{ config('marketplace.short_name') }}</p>
                            <h2 class="mp-auth-side-title">Hello, friend!</h2>
                            <p class="mp-auth-side-text">New here? Create an account to save favourites, message sellers, and list products.</p>
                            <button type="button" class="mp-auth-ghost-btn" data-auth-switch="register">Sign up</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('marketplace.partials.auth-slide-script')