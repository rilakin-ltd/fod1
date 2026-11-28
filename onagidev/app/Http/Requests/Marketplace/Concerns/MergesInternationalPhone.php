<?php

namespace App\Http\Requests\Marketplace\Concerns;

use App\Support\PhoneCountryCatalog;

trait MergesInternationalPhone
{
    protected function prepareForValidation(): void
    {
        if (! $this->filled('phone_country') || ! $this->has('phone_national')) {
            return;
        }

        $catalog = app(PhoneCountryCatalog::class);
        $this->merge([
            'phone_national' => PhoneCountryCatalog::normalizeNationalDigits(
                (string) $this->input('phone_national', '')
            ),
        ]);
        $this->merge([
            'phone' => $catalog->compose(
                $this->string('phone_country')->toString(),
                $this->string('phone_national')->toString()
            ),
        ]);
    }
}