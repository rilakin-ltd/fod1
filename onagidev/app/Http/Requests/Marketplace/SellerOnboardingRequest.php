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

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'seller_type' => ['required', Rule::enum(SellerType::class)],
            'display_name' => ['required', 'string', 'max:160'],
            'county_id' => ['required', 'exists:counties,id'],
            'town' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'website' => ['nullable', 'url', 'max:255'],
            'show_public_email' => ['sometimes', 'boolean'],
            'show_public_phone' => ['sometimes', 'boolean'],
        ];
    }
}