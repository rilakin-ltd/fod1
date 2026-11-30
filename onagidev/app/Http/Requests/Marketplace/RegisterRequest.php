<?php

namespace App\Http\Requests\Marketplace;

use App\Http\Requests\Marketplace\Concerns\MergesInternationalPhone;
use App\Rules\TurnstileToken;
use App\Services\Marketplace\RegisterAbuseGuard;
use App\Support\PhoneCountryCatalog;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    use MergesInternationalPhone;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $catalog = app(PhoneCountryCatalog::class);

        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone_country' => ['required', 'string', 'size:2', Rule::in($catalog->countryCodes())],
            'phone_national' => ['required', 'string', PhoneCountryCatalog::NATIONAL_VALIDATION_RULE],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone', 'regex:/^\+[1-9]\d{6,14}$/'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'accept_terms' => ['accepted'],
            'accept_privacy' => ['accepted'],
        ];

        $guard = app(RegisterAbuseGuard::class);
        if ($guard->requiresCaptcha($this) || config('security.turnstile.register_always', false)) {
            $rules['cf-turnstile-response'] = ['required', 'string', new TurnstileToken];
        }

        return $rules;
    }

    protected function failedValidation(Validator $validator): void
    {
        app(RegisterAbuseGuard::class)->recordFailure($this);
        parent::failedValidation($validator);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'accept_terms.accepted' => 'You must agree to the Terms and Conditions to create an account.',
            'accept_privacy.accepted' => 'You must agree to the Privacy Policy to create an account.',
            'phone_national.regex' => 'Do not start with 0. Enter the number after the country code (e.g. 700000000).',
        ];
    }
}