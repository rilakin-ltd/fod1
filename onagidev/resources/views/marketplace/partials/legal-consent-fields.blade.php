@props([
    'variant' => 'default',
])
@php
    $checkClass = $variant === 'auth' ? 'mp-check mp-check--auth' : 'mp-check';
@endphp
<div class="mp-field mp-legal-consents">
    <label class="{{ $checkClass }}">
        <input type="checkbox" name="accept_terms" value="1" @checked(old('accept_terms')) required>
        @include('marketplace.partials.required-mark') I have read and agree to the
        <a href="{{ route('marketplace.pages.show', 'terms') }}" target="_blank" rel="noopener noreferrer">Terms and Conditions</a>
    </label>
    @error('accept_terms')<p class="mp-field-error">{{ $message }}</p>@enderror
</div>
<div class="mp-field">
    <label class="{{ $checkClass }}">
        <input type="checkbox" name="accept_privacy" value="1" @checked(old('accept_privacy')) required>
        @include('marketplace.partials.required-mark') I have read and agree to the
        <a href="{{ route('marketplace.pages.show', 'privacy') }}" target="_blank" rel="noopener noreferrer">Privacy Policy</a>
    </label>
    @error('accept_privacy')<p class="mp-field-error">{{ $message }}</p>@enderror
</div>