<?php

namespace App\Http\Requests\Marketplace;

use App\Enums\SellerType;
use App\Support\PhoneCountryCatalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SellerOnboardingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $type = SellerType::tryFrom($this->string('seller_type')->toString());

        if ($type && ! $type->usesPhysicalPremises()) {
            $this->merge([
                'building_name' => null,
                'building_address' => null,
                'latitude' => null,
                'longitude' => null,
                'floor' => null,
                'shop_number' => null,
            ]);
        }

        $catalog = app(PhoneCountryCatalog::class);

        $contactNational = PhoneCountryCatalog::normalizeNationalDigits(
            trim((string) $this->input('phone_national', ''))
        );
        $this->merge(['phone_national' => $contactNational]);
        $this->merge([
            'phone' => $catalog->compose(
                $this->string('phone_country')->toString() ?: $catalog->defaultCountryCode(),
                $contactNational,
                'phone_country',
                'phone_national',
            ),
        ]);

        $whatsappNational = PhoneCountryCatalog::normalizeNationalDigits(
            trim((string) $this->input('whatsapp_national', ''))
        );
        $this->merge(['whatsapp_national' => $whatsappNational]);
        $this->merge([
            'whatsapp' => $catalog->compose(
                $this->string('whatsapp_country')->toString() ?: $catalog->defaultCountryCode(),
                $whatsappNational,
                'whatsapp_country',
                'whatsapp_national',
            ),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $type = SellerType::tryFrom($this->string('seller_type')->toString());
        $needsPremises = $type?->usesPhysicalPremises() ?? false;
        $needsShopNo = in_array($type, [SellerType::RetailShop, SellerType::Wholesaler], true);
        $catalog = app(PhoneCountryCatalog::class);

        return [
            'seller_type' => ['required', Rule::enum(SellerType::class)],
            'display_name' => ['required', 'string', 'max:160'],
            'county_id' => ['required', 'exists:counties,id'],
            'constituency_id' => [
                'required',
                Rule::exists('constituencies', 'id')->where(
                    fn ($query) => $query->where('county_id', $this->integer('county_id'))
                ),
            ],
            'town' => ['required', 'string', 'max:120'],
            'building_name' => [Rule::requiredIf($needsPremises), 'nullable', 'string', 'max:200'],
            'building_address' => ['nullable', 'string', 'max:500'],
            'latitude' => [
                Rule::requiredIf($needsPremises),
                'nullable',
                'numeric',
                'between:-4.89,5.06',
            ],
            'longitude' => [
                Rule::requiredIf($needsPremises),
                'nullable',
                'numeric',
                'between:33.91,41.91',
            ],
            'floor' => ['nullable', 'string', 'max:30'],
            'shop_number' => [
                Rule::requiredIf($needsPremises && $needsShopNo),
                'nullable',
                'string',
                'max:40',
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'phone_country' => ['required', 'string', 'size:2', Rule::in($catalog->countryCodes())],
            'phone_national' => ['required', 'string', PhoneCountryCatalog::NATIONAL_VALIDATION_RULE],
            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^\+[1-9]\d{6,14}$/',
                Rule::unique('users', 'phone')->ignore($this->user()?->id),
            ],
            'whatsapp_country' => ['required', 'string', 'size:2', Rule::in($catalog->countryCodes())],
            'whatsapp_national' => ['required', 'string', PhoneCountryCatalog::NATIONAL_VALIDATION_RULE],
            'whatsapp' => ['required', 'string', 'max:20', 'regex:/^\+[1-9]\d{6,14}$/'],
            'website' => ['nullable', 'url', 'max:255'],
            'show_public_email' => ['sometimes', 'boolean'],
            'show_public_phone' => ['sometimes', 'boolean'],
            'accept_terms' => ['accepted'],
            'accept_privacy' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'accept_terms.accepted' => 'You must agree to the Terms and Conditions to continue.',
            'accept_privacy.accepted' => 'You must agree to the Privacy Policy to continue.',
            'phone_national.regex' => 'Do not start with 0. Enter the contact number after the country code (e.g. 700000000).',
            'whatsapp_national.regex' => 'Do not start with 0. Enter the WhatsApp number after the country code (e.g. 700000000).',
        ];
    }
}