@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Seller onboarding';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container mp-auth-wrap" style="max-width:720px;">
            <h1 class="mp-page-title">Set up your seller profile</h1>
            <p class="mp-breadcrumb">
                Create your public shop on FODM. Retailers list products; consultants, graduates, and other professionals can offer services too.
            </p>

            <form method="post" action="{{ route('marketplace.seller.onboarding.store') }}" class="mp-form-card">
                @csrf
                <div class="mp-field">
                    <label for="seller_type">Seller type @include('marketplace.partials.required-mark')</label>
                    <select id="seller_type" name="seller_type" class="mp-input" required>
                        <option value="">Select type</option>
                        @foreach ($sellerTypes as $type)
                            <option value="{{ $type['value'] }}" @selected(old('seller_type') === $type['value'])>{{ $type['label'] }}</option>
                        @endforeach
                    </select>
                    @error('seller_type')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>
                <div class="mp-field">
                    <label for="display_name">Business, brand, or professional name @include('marketplace.partials.required-mark')</label>
                    <input id="display_name" name="display_name" type="text" class="mp-input" value="{{ old('display_name') }}" required>
                    @error('display_name')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>
                @php
                    $countyOptions = $counties->map(fn ($county) => [
                        'value' => (string) $county->id,
                        'label' => ($county->iebc_code ? $county->iebc_code.' - ' : '').$county->name,
                    ])->values()->all();
                @endphp
                @include('marketplace.partials.searchable-select-field', [
                    'id' => 'county_id',
                    'name' => 'county_id',
                    'label' => 'County',
                    'placeholder' => 'Select county',
                    'searchPlaceholder' => 'Search county or code',
                    'required' => true,
                    'showRequiredMark' => true,
                    'options' => $countyOptions,
                    'selectedValue' => old('county_id'),
                ])
                <div class="mp-field">
                    <label for="constituency_id">Constituency @include('marketplace.partials.required-mark')</label>
                    <select id="constituency_id" name="constituency_id" class="mp-input" required disabled>
                        <option value="">Select constituency</option>
                    </select>
                    <p class="mp-field-hint">Choose your county first, then your IEBC constituency.</p>
                    @error('constituency_id')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>
                <div class="mp-field">
                    <label for="town">Town, ward, or locality @include('marketplace.partials.required-mark')</label>
                    <input id="town" name="town" type="text" class="mp-input" value="{{ old('town') }}" required>
                    @error('town')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>

                @include('marketplace.partials.physical-premises-fields')

                <div class="mp-field">
                    <label for="description">Business description (optional)</label>
                    <textarea id="description" name="description" class="mp-input" rows="4">{{ old('description') }}</textarea>
                    @error('description')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>
                @php
                    $phoneCatalog = app(\App\Support\PhoneCountryCatalog::class);
                    $contactPhoneSplit = $phoneCatalog->splitPhone(old('phone', auth()->user()?->phone));
                    $whatsappSplit = $phoneCatalog->splitPhone(old('whatsapp'));
                @endphp
                @include('marketplace.partials.phone-field', [
                    'idPrefix' => 'contact',
                    'label' => 'Contact / phone number',
                    'required' => true,
                    'countryField' => 'phone_country',
                    'nationalField' => 'phone_national',
                    'composedField' => 'phone',
                    'selectedCountry' => $contactPhoneSplit['country_code'],
                    'nationalValue' => $contactPhoneSplit['national'],
                ])
                @include('marketplace.partials.phone-field', [
                    'idPrefix' => 'whatsapp',
                    'label' => 'WhatsApp contact',
                    'required' => true,
                    'showHint' => false,
                    'countryField' => 'whatsapp_country',
                    'nationalField' => 'whatsapp_national',
                    'composedField' => 'whatsapp',
                    'selectedCountry' => $whatsappSplit['country_code'],
                    'nationalValue' => $whatsappSplit['national'],
                ])
                <div class="mp-field">
                    <label for="website">Website (optional)</label>
                    <input id="website" name="website" type="url" class="mp-input" value="{{ old('website') }}" placeholder="https://">
                    @error('website')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>
                <div class="mp-field">
                    <label class="mp-check">
                        <input type="checkbox" name="show_public_phone" value="1" @checked(old('show_public_phone', true))>
                        Show my phone number on public listings (when enabled)
                    </label>
                </div>
                <div class="mp-field">
                    <label class="mp-check">
                        <input type="checkbox" name="show_public_email" value="1" @checked(old('show_public_email', true))>
                        Show my email on public shop profile
                    </label>
                </div>

                @include('marketplace.partials.legal-consent-fields')

                <button type="submit" class="mp-btn mp-btn-primary mp-btn-block">Save seller profile</button>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    @include('marketplace.partials.county-constituency-script', [
        'constituenciesByCountyId' => $constituenciesByCountyId,
    ])
@endpush
@include('marketplace.partials.physical-premises-script', [
    'physicalPremisesTypes' => $physicalPremisesTypes,
])