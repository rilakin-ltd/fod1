<?php

namespace App\Http\Requests\Marketplace;

use App\Http\Requests\Marketplace\Concerns\MergesInternationalPhone;
use App\Support\PhoneCountryCatalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAccountPhoneRequest extends FormRequest
{
    use MergesInternationalPhone;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $catalog = app(PhoneCountryCatalog::class);

        return [
            'phone_country' => ['required', 'string', 'size:2', Rule::in($catalog->countryCodes())],
            'phone_national' => ['required', 'string', 'regex:/^[0-9]{6,12}$/'],
            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^\+[1-9]\d{6,14}$/',
                Rule::unique('users', 'phone')->ignore($this->user()->id),
            ],
        ];
    }
}