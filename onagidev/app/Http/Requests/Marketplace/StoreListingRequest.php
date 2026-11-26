<?php

namespace App\Http\Requests\Marketplace;

use App\Enums\ListingCondition;
use App\Enums\ListingOfferType;
use App\Enums\PriceType;
use App\Rules\CatalogueCategoryId;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isService = $this->input('offer_type') === ListingOfferType::Service->value;

        return [
            'offer_type' => ['required', Rule::enum(ListingOfferType::class)],
            'title' => ['required', 'string', 'max:180'],
            'category_id' => ['required', 'string', 'max:191', new CatalogueCategoryId()],
            'listing_attributes' => ['nullable', 'array'],
            'county_id' => ['required', 'exists:counties,id'],
            'town' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:5000'],
            'service_specialty' => [
                Rule::requiredIf($isService),
                'nullable',
                'string',
                'max:160',
            ],
            'price' => ['nullable', 'numeric', 'min:0', 'required_unless:price_type,contact'],
            'price_type' => ['required', Rule::enum(PriceType::class)],
            'condition' => [
                Rule::requiredIf(! $isService),
                'nullable',
                Rule::enum(ListingCondition::class),
            ],
            'stock_quantity' => [
                Rule::requiredIf(! $isService),
                'nullable',
                'integer',
                'min:0',
                'max:999999',
            ],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'submit' => ['sometimes', 'boolean'],
        ];
    }
}