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
            'phone_national' => ['required', 'string', PhoneCountryCatalog::NATIONAL_VALIDATION_RULE],
            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^\+[1-9]\d{6,14}$/',
                Rule::unique('users', 'phone')->ignore($this->user()->id),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone_national.regex' => 'Do not start with 0. Enter the number after the country code (e.g. 700000000).',
        ];
    }
}