<?php

namespace App\Rules;

use App\Services\Marketplace\CategoryCatalogue;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CatalogueCategoryId implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            $fail('Select a category.');

            return;
        }

        if (! app(CategoryCatalogue::class)->isSelectableActiveLeaf($value)) {
            $fail('The selected category is invalid or not available for new listings.');
        }
    }
}