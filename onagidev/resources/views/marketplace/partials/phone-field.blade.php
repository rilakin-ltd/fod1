@props([
    'idPrefix' => 'phone',
    'label' => 'Phone number',
    'variant' => 'default',
    'required' => true,
    'selectedCountry' => null,
    'nationalValue' => '',
    'showHint' => true,
])

@php
    $countries = $phoneCountries ?? [];
    $defaultCountry = $phoneDefaultCountry ?? 'KE';
    $selectedCountry = old('phone_country', $selectedCountry ?? $defaultCountry);
    $nationalValue = old('phone_national', $nationalValue);
    $nationalId = $idPrefix.'-national';
    $countryId = $idPrefix.'-country';
@endphp

<div class="mp-field mp-phone-field {{ $variant === 'auth' ? 'mp-field--auth' : '' }}">
    <label class="{{ $variant === 'auth' ? 'mp-sr-only' : '' }}" for="{{ $nationalId }}">{{ $label }}</label>

    <div class="mp-phone-input-row {{ $variant === 'auth' ? 'mp-phone-input-row--auth' : '' }}">
        @if ($variant === 'auth')
            <span class="mp-input-icon mp-phone-input-icon" aria-hidden="true">
                <i data-lucide="phone"></i>
            </span>
        @endif

        <select
            id="{{ $countryId }}"
            name="phone_country"
            class="mp-input mp-phone-country-select {{ $variant === 'auth' ? 'mp-input--auth' : '' }}"
            aria-label="Country calling code"
            @if ($required) required @endif
        >
            @foreach ($countries as $country)
                <option value="{{ $country['code'] }}" @selected($selectedCountry === $country['code'])>
                    {{ $country['flag'] }} {{ $country['dial'] }} {{ $country['name'] }}
                </option>
            @endforeach
        </select>

        <input
            id="{{ $nationalId }}"
            name="phone_national"
            type="tel"
            inputmode="numeric"
            class="mp-input mp-phone-national-input {{ $variant === 'auth' ? 'mp-input--auth' : '' }}"
            value="{{ $nationalValue }}"
            placeholder="{{ $variant === 'auth' ? '712 345 678' : 'Phone number without country code' }}"
            autocomplete="tel-national"
            @if ($required) required @endif
        >
    </div>

    @if ($showHint)
        <p class="mp-field-hint mp-phone-field-hint">
            Choose your country code (e.g. +254 for Kenya), then enter the rest of the number.
        </p>
    @endif

    @error('phone_country')
        <p class="mp-field-error">{{ $message }}</p>
    @enderror
    @error('phone_national')
        <p class="mp-field-error">{{ $message }}</p>
    @enderror
    @error('phone')
        <p class="mp-field-error">{{ $message }}</p>
    @enderror
</div>