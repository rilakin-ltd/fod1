<?php

namespace App\Services\Marketplace;

use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

class ListingCatalogueAttributesValidator
{
    public function __construct(
        private CategoryCatalogue $catalogue,
        private CategoryFormResolver $formResolver,
    ) {
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    public function validateAndNormalize(string $categoryId, array $attributes): array
    {
        if (! $this->catalogue->isSelectableActiveLeaf($categoryId)) {
            throw ValidationException::withMessages([
                'category_id' => 'Invalid or inactive category.',
            ]);
        }

        $form = $this->catalogue->formForCategory($categoryId);
        if (! $form) {
            throw ValidationException::withMessages([
                'category_id' => 'Unable to resolve category form.',
            ]);
        }

        $allowedKeys = array_keys($form['category_fields'] ?? []);
        $normalized = [];

        foreach ($attributes as $key => $value) {
            if (! in_array($key, $allowedKeys, true)) {
                throw ValidationException::withMessages([
                    "listing_attributes.{$key}" => 'Unknown attribute for this category.',
                ]);
            }

            $fieldDef = $form['category_fields'][$key] ?? [];
            $normalized[$key] = $this->validateFieldValue($key, $value, $fieldDef);
        }

        foreach ($allowedKeys as $key) {
            $rules = $form['category_fields'][$key] ?? [];
            $required = (bool) ($rules['required'] ?? false);
            if ($required && ! array_key_exists($key, $normalized)) {
                throw ValidationException::withMessages([
                    "listing_attributes.{$key}" => 'This field is required.',
                ]);
            }
        }

        return $normalized;
    }

    /**
     * @param  array<string, mixed>  $fieldDef
     * @return mixed
     */
    private function validateFieldValue(string $key, mixed $value, array $fieldDef): mixed
    {
        $type = (string) ($fieldDef['type'] ?? 'text');

        return match ($type) {
            'select' => $this->validateSelect($key, $value, $fieldDef),
            'multi_select' => $this->validateMultiSelect($key, $value, $fieldDef),
            'measurement' => $this->validateMeasurement($key, $value, $fieldDef),
            'integer' => $this->validateInteger($key, $value, $fieldDef),
            'decimal' => $this->validateDecimal($key, $value, $fieldDef),
            'boolean' => $this->validateBoolean($key, $value),
            'text', 'textarea' => $this->validateText($key, $value, $fieldDef),
            default => $value,
        };
    }

    /**
     * @param  array<string, mixed>  $fieldDef
     */
    private function validateSelect(string $key, mixed $value, array $fieldDef): array
    {
        if (! is_array($value) || ! isset($value['value'])) {
            throw ValidationException::withMessages([
                "listing_attributes.{$key}" => 'Select value must be an object with value.',
            ]);
        }

        $optionId = (string) $value['value'];
        $allowed = $this->allowedOptionIds($fieldDef);
        if ($optionId === 'other') {
            $other = trim((string) ($value['other_text'] ?? ''));
            if ($other === '') {
                throw ValidationException::withMessages([
                    "listing_attributes.{$key}.other_text" => 'Please specify the other option.',
                ]);
            }

            return ['value' => 'other', 'other_text' => $other];
        }

        if ($allowed !== [] && ! in_array($optionId, $allowed, true)) {
            throw ValidationException::withMessages([
                "listing_attributes.{$key}.value" => 'Invalid option selected.',
            ]);
        }

        return ['value' => $optionId];
    }

    /**
     * @param  array<string, mixed>  $fieldDef
     * @return list<string>
     */
    private function allowedOptionIds(array $fieldDef): array
    {
        if (! empty($fieldDef['allowed_values']) && is_array($fieldDef['allowed_values'])) {
            return array_map('strval', $fieldDef['allowed_values']);
        }

        $options = $fieldDef['options'] ?? [];

        return array_values(array_filter(array_map(
            fn ($opt) => is_array($opt) ? (string) ($opt['value'] ?? '') : null,
            is_array($options) ? $options : []
        )));
    }

    /**
     * @param  array<string, mixed>  $fieldDef
     */
    private function validateMultiSelect(string $key, mixed $value, array $fieldDef): array
    {
        if (! is_array($value) || ! isset($value['values']) || ! is_array($value['values'])) {
            throw ValidationException::withMessages([
                "listing_attributes.{$key}" => 'Multi select must include values array.',
            ]);
        }

        $allowed = $this->allowedOptionIds($fieldDef);
        $values = array_map('strval', $value['values']);
        foreach ($values as $optionId) {
            if ($optionId === 'other') {
                continue;
            }
            if ($allowed !== [] && ! in_array($optionId, $allowed, true)) {
                throw ValidationException::withMessages([
                    "listing_attributes.{$key}.values" => 'Invalid option in selection.',
                ]);
            }
        }

        $payload = ['values' => array_values(array_unique($values))];
        if (in_array('other', $values, true)) {
            $other = trim((string) ($value['other_text'] ?? ''));
            if ($other === '') {
                throw ValidationException::withMessages([
                    "listing_attributes.{$key}.other_text" => 'Please specify the other option.',
                ]);
            }
            $payload['other_text'] = $other;
        }

        return $payload;
    }

    /**
     * @param  array<string, mixed>  $fieldDef
     */
    private function validateMeasurement(string $key, mixed $value, array $fieldDef): array
    {
        if (! is_array($value) || ! array_key_exists('value', $value) || ! isset($value['unit'])) {
            throw ValidationException::withMessages([
                "listing_attributes.{$key}" => 'Measurement must include value and unit.',
            ]);
        }

        if (! is_numeric($value['value'])) {
            throw ValidationException::withMessages([
                "listing_attributes.{$key}.value" => 'Measurement value must be numeric.',
            ]);
        }

        $numeric = (float) $value['value'];
        $min = Arr::get($fieldDef, 'min');
        $max = Arr::get($fieldDef, 'max');
        if ($min !== null && $numeric < (float) $min) {
            throw ValidationException::withMessages([
                "listing_attributes.{$key}.value" => "Value must be at least {$min}.",
            ]);
        }
        if ($max !== null && $numeric > (float) $max) {
            throw ValidationException::withMessages([
                "listing_attributes.{$key}.value" => "Value must be at most {$max}.",
            ]);
        }

        $unit = (string) $value['unit'];
        $factor = null;
        foreach ($fieldDef['units'] ?? [] as $unitDef) {
            if (! is_array($unitDef)) {
                continue;
            }
            if (($unitDef['value'] ?? '') === $unit) {
                $factor = (float) ($unitDef['factor_to_base'] ?? 1.0);
                break;
            }
        }

        if ($factor === null) {
            throw ValidationException::withMessages([
                "listing_attributes.{$key}.unit" => 'Invalid unit for this field.',
            ]);
        }

        $normalized = $numeric * $factor;

        return [
            'value' => $numeric,
            'unit' => $unit,
            'normalized' => $normalized,
            'base_unit' => (string) ($fieldDef['base_unit'] ?? $unit),
        ];
    }

    /**
     * @param  array<string, mixed>  $fieldDef
     */
    private function validateInteger(string $key, mixed $value, array $fieldDef): int
    {
        if (! is_numeric($value)) {
            throw ValidationException::withMessages([
                "listing_attributes.{$key}" => 'Must be an integer.',
            ]);
        }

        return (int) $value;
    }

    /**
     * @param  array<string, mixed>  $fieldDef
     */
    private function validateDecimal(string $key, mixed $value, array $fieldDef): string
    {
        if (! is_numeric($value)) {
            throw ValidationException::withMessages([
                "listing_attributes.{$key}" => 'Must be a number.',
            ]);
        }

        return number_format((float) $value, (int) ($fieldDef['scale'] ?? 2), '.', '');
    }

    private function validateBoolean(string $key, mixed $value): bool
    {
        if (! is_bool($value)) {
            throw ValidationException::withMessages([
                "listing_attributes.{$key}" => 'Must be true or false.',
            ]);
        }

        return $value;
    }

    /**
     * @param  array<string, mixed>  $fieldDef
     */
    private function validateText(string $key, mixed $value, array $fieldDef): string
    {
        $text = trim((string) $value);
        $max = (int) ($fieldDef['max_length'] ?? 5000);
        if (strlen($text) > $max) {
            throw ValidationException::withMessages([
                "listing_attributes.{$key}" => "Maximum length is {$max} characters.",
            ]);
        }

        return $text;
    }
}