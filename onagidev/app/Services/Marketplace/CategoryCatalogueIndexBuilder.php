<?php

namespace App\Services\Marketplace;

class CategoryCatalogueIndexBuilder
{
    /**
     * @param  array<string, mixed>  $catalogue
     * @return array<string, mixed>
     */
    public static function build(array $catalogue): array
    {
        $nodes = [];
        $roots = [];

        self::flattenNodes($catalogue['categories'] ?? [], null, $nodes, $roots);

        $aliasesByParent = [];
        foreach ($catalogue['navigation_aliases'] ?? [] as $alias) {
            if (! is_array($alias) || empty($alias['parent_id'])) {
                continue;
            }
            $aliasesByParent[$alias['parent_id']][] = [
                'target_id' => (string) $alias['target_id'],
                'label' => (string) $alias['label'],
            ];
        }

        return [
            'meta' => [
                'schema_version' => (string) ($catalogue['schema_version'] ?? ''),
                'catalogue_version' => (string) ($catalogue['catalogue_version'] ?? ''),
                'locale' => (string) ($catalogue['locale'] ?? 'en-KE'),
                'currency' => (string) ($catalogue['currency'] ?? 'KES'),
                'source' => (string) ($catalogue['source'] ?? ''),
                'stats' => is_array($catalogue['stats'] ?? null) ? $catalogue['stats'] : [],
            ],
            'roots' => $roots,
            'nodes' => $nodes,
            'aliases_by_parent' => $aliasesByParent,
            'fields' => $catalogue['fields'] ?? [],
            'field_profiles' => $catalogue['field_profiles'] ?? [],
            'listing_types' => $catalogue['listing_types'] ?? [],
            'base_fields' => $catalogue['base_fields'] ?? [],
            'cross_field_rules' => $catalogue['cross_field_rules'] ?? [],
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $children
     * @param  array<string, array<string, mixed>>  $nodes
     * @param  list<string>  $roots
     */
    private static function flattenNodes(array $children, ?string $parentId, array &$nodes, array &$roots): void
    {
        foreach ($children as $node) {
            if (! is_array($node) || empty($node['id'])) {
                continue;
            }

            $id = (string) $node['id'];
            $childNodes = $node['children'] ?? [];
            $childIds = [];
            if (is_array($childNodes)) {
                foreach ($childNodes as $child) {
                    if (! empty($child['id'])) {
                        $childIds[] = (string) $child['id'];
                    }
                }
            }

            if ($parentId === null) {
                $roots[] = $id;
            }

            $stored = $node;
            unset($stored['children']);
            $stored['parent_id'] = $stored['parent_id'] ?? $parentId;
            $stored['child_ids'] = $childIds;

            $nodes[$id] = $stored;

            if ($childNodes !== []) {
                self::flattenNodes($childNodes, $id, $nodes, $roots);
            }
        }
    }
}