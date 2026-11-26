<?php

namespace App\Services\Marketplace;

use App\Exceptions\CategoryCatalogueException;

class CategoryCatalogueValidator
{
    /**
     * @param  array<string, mixed>  $catalogue
     * @return list<string>
     */
    public function validate(array $catalogue): array
    {
        $errors = [];

        foreach (['schema_version', 'catalogue_version', 'categories'] as $key) {
            if (! array_key_exists($key, $catalogue)) {
                $errors[] = "Missing top-level key: {$key}";
            }
        }

        if ($errors !== []) {
            return $errors;
        }

        if (! is_array($catalogue['categories'])) {
            return ['categories must be an array'];
        }

        /** @var array<string, array<string, mixed>> $ids */
        $ids = [];
        $this->walkTree($catalogue['categories'], null, $ids, $errors);

        $aliases = $catalogue['navigation_aliases'] ?? [];
        if (! is_array($aliases)) {
            $errors[] = 'navigation_aliases must be an array';
        } else {
            foreach ($aliases as $index => $alias) {
                if (! is_array($alias)) {
                    $errors[] = "navigation_aliases[{$index}] must be an object";

                    continue;
                }
                foreach (['parent_id', 'target_id', 'label'] as $field) {
                    if (empty($alias[$field])) {
                        $errors[] = "navigation_aliases[{$index}] missing {$field}";
                    }
                }
                if (! empty($alias['parent_id']) && ! isset($ids[$alias['parent_id']])) {
                    $errors[] = "navigation_aliases[{$index}] parent_id not found: {$alias['parent_id']}";
                }
                if (! empty($alias['target_id']) && ! isset($ids[$alias['target_id']])) {
                    $errors[] = "navigation_aliases[{$index}] target_id not found: {$alias['target_id']}";
                }
            }
        }

        $listingTypes = $catalogue['listing_types'] ?? [];
        if (! is_array($listingTypes) || $listingTypes === []) {
            $errors[] = 'listing_types must be a nonempty array';
        }

        $fields = $catalogue['fields'] ?? [];
        if (! is_array($fields)) {
            $errors[] = 'fields must be an array';
        }

        foreach ($ids as $nodeId => $meta) {
            if (! ($meta['active'] ?? true)) {
                continue;
            }
            if (($meta['selectable'] ?? false) !== true) {
                continue;
            }
            if (empty($meta['listing_type'])) {
                $errors[] = "Selectable leaf {$nodeId} missing listing_type";
            } elseif (! isset($listingTypes[$meta['listing_type']])) {
                $errors[] = "Selectable leaf {$nodeId} references unknown listing_type: {$meta['listing_type']}";
            }
            if (! isset($meta['effective_fields']) || ! is_array($meta['effective_fields'])) {
                $errors[] = "Selectable leaf {$nodeId} missing effective_fields";
            }
        }

        return $errors;
    }

    /**
     * @param  array<int, array<string, mixed>>  $nodes
     * @param  array<string, array<string, mixed>>  $ids
     * @param  list<string>  $errors
     */
    private function walkTree(array $nodes, ?string $parentId, array &$ids, array &$errors): void
    {
        foreach ($nodes as $index => $node) {
            if (! is_array($node)) {
                $errors[] = "Invalid category node at index {$index}";

                continue;
            }

            $id = $node['id'] ?? null;
            if (! is_string($id) || $id === '') {
                $errors[] = "Category node at index {$index} missing id";

                continue;
            }

            if (isset($ids[$id])) {
                $errors[] = "Duplicate category id: {$id}";
            }

            $nodeParent = $node['parent_id'] ?? $parentId;
            if ($parentId !== null && ($node['parent_id'] ?? $parentId) !== $parentId) {
                $declared = $node['parent_id'] ?? 'null';
                $errors[] = "Category {$id} parent_id mismatch (expected {$parentId}, got {$declared})";
            }

            $ids[$id] = [
                'active' => (bool) ($node['active'] ?? true),
                'selectable' => (bool) ($node['selectable'] ?? false),
                'listing_type' => $node['listing_type'] ?? null,
                'effective_fields' => $node['effective_fields'] ?? null,
            ];

            $children = $node['children'] ?? [];
            if (! is_array($children)) {
                $errors[] = "Category {$id} children must be an array";
            } elseif ($children !== []) {
                $this->walkTree($children, $id, $ids, $errors);
            }
        }
    }

    /**
     * @param  array<string, mixed>  $catalogue
     */
    public function assertValid(array $catalogue): void
    {
        $errors = $this->validate($catalogue);
        if ($errors !== []) {
            throw CategoryCatalogueException::validationFailed($errors);
        }
    }
}