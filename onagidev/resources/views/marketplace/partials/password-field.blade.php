@props([
    'id',
    'name',
    'label',
    'placeholder' => null,
    'required' => true,
    'autocomplete' => 'current-password',
    'variant' => 'default',
])

@php
    $placeholder = $placeholder ?? $label;
    $isAuth = $variant === 'auth';
@endphp

<div class="mp-field {{ $isAuth ? 'mp-field--auth' : '' }}">
    <label class="{{ $isAuth ? 'mp-auth-field-label' : '' }}" for="{{ $id }}">{{ $label }}</label>
    <div class="mp-input-icon-wrap mp-password-wrap">
        @if ($isAuth)
            <span class="mp-input-icon" aria-hidden="true">
                <i data-lucide="lock"></i>
            </span>
        @endif
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="password"
            class="mp-input {{ $isAuth ? 'mp-input--auth' : '' }} mp-password-input"
            placeholder="{{ $isAuth ? $placeholder : '' }}"
            @if ($required) required @endif
            autocomplete="{{ $autocomplete }}"
        >
        <button
            type="button"
            class="mp-password-toggle"
            data-password-toggle
            aria-label="Show password"
            aria-pressed="false"
        >
            <i data-lucide="eye" aria-hidden="true"></i>
        </button>
    </div>
    @error($name)
        <p class="mp-field-error">{{ $message }}</p>
    @enderror
</div>