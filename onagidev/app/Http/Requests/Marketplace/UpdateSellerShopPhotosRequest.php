<?php

namespace App\Http\Requests\Marketplace;

use App\Support\Marketplace\CoverAspect;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSellerShopPhotosRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user?->sellerWorkspace() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'shop_avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'shop_cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_shop_avatar' => ['sometimes', 'boolean'],
            'remove_shop_cover' => ['sometimes', 'boolean'],
            'shop_cover_aspect' => ['nullable', Rule::in(array_keys(CoverAspect::PRESETS))],
        ];
    }
}