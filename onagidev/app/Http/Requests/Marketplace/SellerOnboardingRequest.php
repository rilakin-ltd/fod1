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

        $national = trim((string) $this->input('whatsapp_national', ''));
        if ($national === '') {
            $this->merge(['whatsapp' => null]);

            return;
        }

        $catalog = app(PhoneCountryCatalog::class);
        $this->merge([
            'whatsapp' => $catalog->compose(
                $this->string('whatsapp_country')->toString() ?: $catalog->defaultCountryCode(),
                $national,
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
            'whatsapp_country' => [
                'nullable',
                'required_with:whatsapp_national',
                'string',
                'size:2',
                Rule::in($catalog->countryCodes()),
            ],
            'whatsapp_national' => ['nullable', 'string', 'regex:/^[0-9]{6,12}$/', 'required_with:whatsapp_country'],
            'whatsapp' => ['nullable', 'string', 'max:20', 'regex:/^\+[1-9]\d{6,14}$/'],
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
        ];
    }
}