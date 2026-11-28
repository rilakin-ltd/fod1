<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;

class PhoneCountryCatalog
{
    /** @var array{schema_version?: string, default: string, countries: list<array{code: string, name: string, dial: string, flag: string}>}|null */
    private static ?array $catalog = null;

    /**
     * @return list<array{code: string, name: string, dial: string, flag: string}>
     */
    public function countries(): array
    {
        return $this->catalog()['countries'];
    }

    public function defaultCountryCode(): string
    {
        return (string) ($this->catalog()['default'] ?? 'KE');
    }

    /**
     * @return list<string>
     */
    public function countryCodes(): array
    {
        return array_map(fn (array $row) => $row['code'], $this->countries());
    }

    public function dialForCountry(string $countryCode): ?string
    {
        $countryCode = strtoupper($countryCode);

        foreach ($this->countries() as $country) {
            if ($country['code'] === $countryCode) {
                return $country['dial'];
            }
        }

        return null;
    }

    public function compose(
        string $countryCode,
        string $nationalNumber,
        string $countryField = 'phone_country',
        string $nationalField = 'phone_national',
    ): string {
        $dial = $this->dialForCountry($countryCode);
        if ($dial === null) {
            throw ValidationException::withMessages([
                $countryField => 'Select a valid country calling code.',
            ]);
        }

        $national = preg_replace('/\D+/', '', $nationalNumber) ?? '';
        if ($national === '') {
            throw ValidationException::withMessages([
                $nationalField => 'Enter your phone number without the country code.',
            ]);
        }

        return $dial.$national;
    }

    /**
     * @return array{country_code: string, dial: string, national: string}
     */
    public function splitPhone(?string $phone): array
    {
        $fallback = [
            'country_code' => $this->defaultCountryCode(),
            'dial' => $this->dialForCountry($this->defaultCountryCode()) ?? '+254',
            'national' => '',
        ];

        if ($phone === null || trim($phone) === '') {
            return $fallback;
        }

        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if ($digits === '') {
            return $fallback;
        }

        foreach ($this->countriesByDialLength() as $country) {
            $dialDigits = ltrim($country['dial'], '+');
            if (str_starts_with($digits, $dialDigits)) {
                return [
                    'country_code' => $country['code'],
                    'dial' => $country['dial'],
                    'national' => substr($digits, strlen($dialDigits)) ?: '',
                ];
            }
        }

        return $fallback;
    }

    /**
     * @return list<array{code: string, name: string, dial: string, flag: string}>
     */
    private function countriesByDialLength(): array
    {
        $countries = $this->countries();
        usort($countries, fn (array $a, array $b) => strlen($b['dial']) <=> strlen($a['dial']));

        return $countries;
    }

    /**
     * @return array{schema_version?: string, default: string, countries: list<array{code: string, name: string, dial: string, flag: string}>}
     */
    private function catalog(): array
    {
        if (self::$catalog !== null) {
            return self::$catalog;
        }

        self::$catalog = Cache::remember('phone-country-catalog', 3600, function () {
            $path = resource_path('data/phone-country-codes.json');
            if (! File::isFile($path)) {
                return ['default' => 'KE', 'countries' => []];
            }

            $decoded = json_decode(File::get($path), true);
            if (! is_array($decoded) || ! isset($decoded['countries']) || ! is_array($decoded['countries'])) {
                return ['default' => 'KE', 'countries' => []];
            }

            return $decoded;
        });

        return self::$catalog;
    }
}