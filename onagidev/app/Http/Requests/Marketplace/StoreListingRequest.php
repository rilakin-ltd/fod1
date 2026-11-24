<?php

namespace App\Http\Requests\Marketplace;

use App\Enums\ListingCondition;
use App\Enums\PriceType;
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
        return [
            'title' => ['required', 'string', 'max:180'],
            'category_id' => ['required', 'exists:categories,id'],
            'county_id' => ['required', 'exists:counties,id'],
            'town' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['nullable', 'numeric', 'min:0', 'required_unless:price_type,contact'],
            'price_type' => ['required', Rule::enum(PriceType::class)],
            'condition' => ['required', Rule::enum(ListingCondition::class)],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'submit' => ['sometimes', 'boolean'],
        ];
    }
}