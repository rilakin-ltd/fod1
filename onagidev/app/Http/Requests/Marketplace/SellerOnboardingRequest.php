<?php

namespace App\Http\Requests\Marketplace;

use App\Enums\SellerType;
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
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $type = SellerType::tryFrom($this->string('seller_type')->toString());
        $needsPremises = $type?->usesPhysicalPremises() ?? false;
        $needsShopNo = in_array($type, [SellerType::RetailShop, SellerType::Wholesaler], true);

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
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'website' => ['nullable', 'url', 'max:255'],
            'show_public_email' => ['sometimes', 'boolean'],
            'show_public_phone' => ['sometimes', 'boolean'],
        ];
    }
}