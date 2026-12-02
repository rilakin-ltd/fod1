@props([
    'idPrefix' => 'phone',
    'label' => 'Phone number',
    'variant' => 'default',
    'required' => true,
    'selectedCountry' => null,
    'nationalValue' => '',
    'showHint' => true,
    'countryField' => 'phone_country',
    'nationalField' => 'phone_national',
    'composedField' => 'phone',
])

@php
    $countries = $phoneCountries ?? [];
    $defaultCountry = $phoneDefaultCountry ?? 'KE';
    $selectedCountry = old($countryField, $selectedCountry ?? $defaultCountry);
    $nationalValue = old($nationalField, $nationalValue);
    $nationalId = $idPrefix.'-national';
    $countryId = $idPrefix.'-country';
    $pickerId = $idPrefix.'-country-picker';
    $selectedRow = collect($countries)->firstWhere('code', $selectedCountry)
        ?? collect($countries)->firstWhere('code', $defaultCountry)
        ?? ['code' => $defaultCountry, 'dial' => '+254', 'flag' => '🇰🇪', 'name' => 'Kenya'];
    $placeholder = '700000000';
    $flagCatalog = app(\App\Support\PhoneCountryCatalog::class);
    $selectedFlagUrl = $flagCatalog->flagImageUrl((string) $selectedRow['code']);
@endphp

<div class="mp-field mp-phone-field {{ $variant === 'auth' ? 'mp-field--auth' : '' }}">
    <label class="{{ $variant === 'auth' ? 'mp-auth-field-label' : '' }}" for="{{ $nationalId }}">
        {{ $label }}@if ($required && $variant !== 'auth') @include('marketplace.partials.required-mark') @endif
    </label>

    <div class="mp-phone-composite {{ $variant === 'auth' ? 'mp-phone-composite--auth' : '' }}">
        @if ($variant === 'auth')
            <span class="mp-input-icon mp-phone-input-icon" aria-hidden="true">
                <i data-lucide="phone"></i>
            </span>
        @endif

        <div
            id="{{ $pickerId }}"
            class="mp-phone-country-picker"
            data-mp-phone-country-picker
            data-country-input="{{ $countryId }}"
        >
            <input
                type="hidden"
                id="{{ $countryId }}"
                name="{{ $countryField }}"
                value="{{ $selectedRow['code'] }}"
                @if ($required) required @endif
            >
            <button
                type="button"
                class="mp-phone-country-trigger"
                aria-haspopup="listbox"
                aria-expanded="false"
                aria-controls="{{ $pickerId }}-list"
            >
                <span class="mp-phone-country-trigger-label">
                    <img
                        class="mp-country-flag-img"
                        src="{{ $selectedFlagUrl }}"
                        alt=""
                        width="20"
                        height="15"
                        decoding="async"
                    >
                    <span class="mp-phone-country-dial">{{ $selectedRow['dial'] }}</span>
                </span>
                <span class="mp-phone-country-trigger-caret" aria-hidden="true">▾</span>
            </button>
            <div class="mp-phone-country-panel" hidden>
                <input
                    type="search"
                    class="mp-input mp-phone-country-search"
                    placeholder="Search country or +code"
                    autocomplete="off"
                    aria-label="Search countries"
                >
                <ul
                    id="{{ $pickerId }}-list"
                    class="mp-phone-country-list"
                    role="listbox"
                    aria-label="Country calling codes"
                ></ul>
            </div>
        </div>

        <input
            id="{{ $nationalId }}"
            name="{{ $nationalField }}"
            type="tel"
            inputmode="numeric"
            class="mp-phone-national-input"
            value="{{ $nationalValue }}"
            placeholder="{{ $placeholder }}"
            autocomplete="tel-national"
            data-mp-phone-national
            @if ($required) required @endif
        >
    </div>

    @if ($showHint)
        <p class="mp-field-hint mp-phone-field-hint">
            Pick a country code, then enter the number without a leading 0 (e.g. 700000000 for +254).
        </p>
    @endif

    @error($countryField)
        <p class="mp-field-error">{{ $message }}</p>
    @enderror
    @error($nationalField)
        <p class="mp-field-error">{{ $message }}</p>
    @enderror
    @error($composedField)
        <p class="mp-field-error">{{ $message }}</p>
    @enderror
</div>

@once
    @push('scripts')
        @include('marketplace.partials.phone-country-picker-script')
    @endpush
@endonce