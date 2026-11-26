<?php

namespace App\Services\Marketplace;

class CategoryFormResolver
{
    /**
     * @param  array<string, mixed>  $index
     * @return array<string, mixed>|null
     */
    public function resolve(string $categoryId, array $index): ?array
    {
        $node = $index['nodes'][$categoryId] ?? null;
        if (! $node || ! ($node['active'] ?? true) || ! ($node['selectable'] ?? false)) {
            return null;
        }

        $listingType = (string) ($node['listing_type'] ?? '');
        $listingTypeConfig = $index['listing_types'][$listingType] ?? null;
        if (! is_array($listingTypeConfig)) {
            return null;
        }

        $baseFieldKeys = $listingTypeConfig['base_fields'] ?? [];
        $common = [];
        foreach ($baseFieldKeys as $key) {
            $common[$key] = $this->resolveFieldDefinition($key, $index['base_fields'][$key] ?? null, $index);
        }

        $categoryFields = [];
        foreach ($node['effective_fields'] ?? [] as $fieldKey => $rules) {
            if (! is_string($fieldKey)) {
                continue;
            }
            $definition = $index['fields'][$fieldKey] ?? null;
            $resolved = $this->resolveFieldDefinition($fieldKey, $definition, $index);
            if ($resolved === null && is_array($rules)) {
                $resolved = $rules;
            } elseif (is_array($resolved) && is_array($rules)) {
                $resolved = array_replace_recursive($resolved, $rules);
            }
            $categoryFields[$fieldKey] = $resolved;
        }

        return [
            'category_id' => $categoryId,
            'listing_type' => $listingType,
            'catalogue_version' => $index['meta']['catalogue_version'] ?? null,
            'listing_type_config' => [
                'images_min' => $listingTypeConfig['images_min'] ?? null,
                'default_payment_basis' => $listingTypeConfig['default_payment_basis'] ?? null,
                'allowed_payment_bases' => $listingTypeConfig['allowed_payment_bases'] ?? [],
                'additional_fields' => $listingTypeConfig['additional_fields'] ?? [],
            ],
            'common_fields' => $common,
            'category_fields' => $categoryFields,
            'cross_field_rules' => $index['cross_field_rules'] ?? [],
        ];
    }

    /**
     * @param  array<string, mixed>|null  $def
     * @param  array<string, mixed>  $index
     * @return array<string, mixed>|null
     */
    private function resolveFieldDefinition(string $key, ?array $def, array $index): ?array
    {
        if ($def === null) {
            return null;
        }

        $merged = $def;
        if (! empty($def['definition']) && is_string($def['definition'])) {
            $base = $index['fields'][$def['definition']] ?? null;
            if (is_array($base)) {
                $merged = array_replace_recursive($base, $def);
            }
        }

        $merged['key'] = $key;

        return $merged;
    }
}