<?php

namespace App\Rules;

use App\Services\Marketplace\TurnstileVerifier;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Request;

class TurnstileToken implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $verifier = app(TurnstileVerifier::class);
        if (! $verifier->enabled()) {
            return;
        }

        $ip = app(Request::class)->ip();
        if (! $verifier->verify(is_string($value) ? $value : null, $ip)) {
            $fail('Security check failed. Please complete the challenge and try again.');
        }
    }
}