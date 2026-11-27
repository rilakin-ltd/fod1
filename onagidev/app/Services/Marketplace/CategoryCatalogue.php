<?php

namespace App\Services\Marketplace;

use App\Exceptions\CategoryCatalogueException;
use App\Models\Listing;
use Illuminate\Support\Facades\Cache;

class CategoryCatalogue
{
    private const CACHE_PREFIX = 'marketplace.category_catalogue.index.';

    private ?array $index = null;

    private ?string $sha256 = null;

    public function __construct(
        private CategoryCatalogueValidator $validator,
        private CategoryFormResolver $formResolver,
    ) {
    }

    public function filePath(): string
    {
        return resource_path('data/fodm-marketplace-categories.json');
    }

    public function sha256(): string
    {
        if ($this->sha256 !== null) {
            return $this->sha256;
        }

        $path = $this->filePath();
        if (! is_readable($path)) {
            throw new CategoryCatalogueException('Category catalogue file is missing: '.$path);
        }

        $this->sha256 = hash_file('sha256', $path) ?: '';

        return $this->sha256;
    }

    public function catalogueVersion(): string
    {
        return (string) ($this->index()['meta']['catalogue_version'] ?? '');
    }

    /**
     * @return array<string, mixed>
     */
    public function index(): array
    {
        if ($this->index !== null) {
            return $this->index;
        }

        $sha = $this->sha256();
        $key = self::CACHE_PREFIX.$sha;

        $this->index = Cache::rememberForever($key, function () {
            $path = $this->filePath();
            $json = file_get_contents($path);
            if ($json === false) {
                throw new CategoryCatalogueException('Unable to read category catalogue file.');
            }

            try {
                /** @var array<string, mixed> $data */
                $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
            } catch (\JsonException $e) {
                throw new CategoryCatalogueException('Category catalogue JSON is invalid: '.$e->getMessage(), 0, $e);
            }

            $this->validator->assertValid($data);

            return CategoryCatalogueIndexBuilder::build($data);
        });

        return $this->index;
    }

    public function warmCache(): void
    {
        $this->index();
    }

    public function forgetCache(): void
    {
        Cache::forget(self::CACHE_PREFIX.$this->sha256());
        $this->index = null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function node(string $id): ?array
    {
        return $this->index()['nodes'][$id] ?? null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function rootsForApi(?string $listingTypeFilter = null, bool $withCounts = true): array
    {
        $roots = [];
        foreach ($this->index()['roots'] as $rootId) {
            $node = $this->node($rootId);
            if (! $node || ! ($node['active'] ?? true)) {
                continue;
            }
            if ($listingTypeFilter !== null && ! $this->isNavigableForListingType($rootId, $listingTypeFilter)) {
                continue;
            }
            $roots[] = $this->navigationPayload($node, withCounts: $withCounts);
        }

        usort($roots, fn (array $a, array $b) => strcasecmp($a['name'], $b['name']));

        return $roots;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function childrenForApi(string $parentId, ?string $listingTypeFilter = null, bool $withCounts = false): array
    {
        $parent = $this->node($parentId);
        if (! $parent || ! ($parent['active'] ?? true)) {
            return [];
        }

        $items = [];
        foreach ($parent['child_ids'] ?? [] as $childId) {
            $child = $this->node($childId);
            if (! $child || ! ($child['active'] ?? true)) {
                continue;
            }
            if ($listingTypeFilter !== null && ! $this->isNavigableForListingType($childId, $listingTypeFilter)) {
                continue;
            }
            $items[] = $this->navigationPayload($child, withCounts: $withCounts);
        }

        foreach ($this->index()['aliases_by_parent'][$parentId] ?? [] as $alias) {
            $target = $this->node($alias['target_id']);
            if (! $target) {
                continue;
            }
            if ($listingTypeFilter !== null && ! $this->isNavigableForListingType($alias['target_id'], $listingTypeFilter)) {
                continue;
            }
            $items[] = [
                'kind' => 'alias',
                'id' => 'alias:'.$parentId.':'.$alias['target_id'],
                'label' => $alias['label'],
                'target_id' => $alias['target_id'],
                'target' => $this->navigationPayload($target, withCounts: $withCounts, isAliasTarget: true),
            ];
        }

        usort($items, fn (array $a, array $b) => strcasecmp(
            $a['kind'] === 'alias' ? $a['label'] : $a['name'],
            $b['kind'] === 'alias' ? $b['label'] : $b['name']
        ));

        return $items;
    }

    /**
     * @return list<string>
     */
    public function ancestorIdsIncludingSelf(string $categoryId): array
    {
        $chain = [];
        $current = $categoryId;
        $guard = 0;
        while ($current !== null && $guard < 12) {
            $node = $this->node($current);
            if (! $node) {
                break;
            }
            array_unshift($chain, $current);
            $current = $node['parent_id'] ?? null;
            $guard++;
        }

        return $chain;
    }

    public function isOtherLeaf(string $categoryId): bool
    {
        $node = $this->node($categoryId);

        return $node && (
            ($node['is_other'] ?? false) === true
            || str_ends_with($categoryId, '.other')
        );
    }

    public function isNavigableForListingType(string $nodeId, string $listingTypeFilter): bool
    {
        $node = $this->node($nodeId);
        if (! $node) {
            return false;
        }

        if (($node['selectable'] ?? false) && ($node['active'] ?? true)) {
            $nodeType = (string) ($node['listing_type'] ?? '');

            return $listingTypeFilter === 'service'
                ? $nodeType === 'service'
                : $nodeType !== 'service';
        }

        foreach ($node['child_ids'] ?? [] as $childId) {
            if ($this->isNavigableForListingType($childId, $listingTypeFilter)) {
                return true;
            }
        }

        foreach ($this->index()['aliases_by_parent'][$nodeId] ?? [] as $alias) {
            if ($this->isNavigableForListingType($alias['target_id'], $listingTypeFilter)) {
                return true;
            }
        }

        return false;
    }

    public function listingTypeFilterForOffer(bool $isServiceOffer): string
    {
        return $isServiceOffer ? 'service' : 'product';
    }

    /**
     * @return array<string, mixed>|null
     */
    public function formForCategory(string $categoryId): ?array
    {
        return $this->formResolver->resolve($categoryId, $this->index());
    }

    /**
     * @return list<string>
     */
    public function descendantLeafIds(string $nodeId): array
    {
        $node = $this->node($nodeId);
        if (! $node) {
            return [];
        }

        $ids = [];
        if (($node['selectable'] ?? false) && ($node['active'] ?? true)) {
            $ids[] = $nodeId;
        }

        foreach ($node['child_ids'] ?? [] as $childId) {
            $ids = array_merge($ids, $this->descendantLeafIds($childId));
        }

        return array_values(array_unique($ids));
    }

    /**
     * Leaf IDs used when browsing or filtering a navigation node (includes one-level alias targets).
     *
     * @return list<string>
     */
    public function browseLeafIds(string $nodeId): array
    {
        $node = $this->node($nodeId);
        if (! $node) {
            return [];
        }

        $ids = $this->descendantLeafIds($nodeId);

        foreach ($this->index()['aliases_by_parent'][$nodeId] ?? [] as $alias) {
            $targetId = $alias['target_id'];
            $ids = array_merge($ids, $this->descendantLeafIds($targetId));
        }

        return array_values(array_unique($ids));
    }

    public function isSelectableActiveLeaf(string $categoryId): bool
    {
        $node = $this->node($categoryId);

        return $node
            && ($node['active'] ?? true)
            && ($node['selectable'] ?? false);
    }

    public function listingTypeFor(string $categoryId): ?string
    {
        $node = $this->node($categoryId);

        return $node && ($node['selectable'] ?? false)
            ? (string) ($node['listing_type'] ?? null)
            : null;
    }

    public function findRootBySlug(string $slug): ?array
    {
        foreach ($this->index()['roots'] as $rootId) {
            $node = $this->node($rootId);
            if ($node && ($node['slug'] ?? '') === $slug) {
                return $node;
            }
        }

        return null;
    }

    public function findNodeIdBySlug(string $slug): ?string
    {
        foreach ($this->index()['nodes'] as $id => $node) {
            if (($node['slug'] ?? '') === $slug) {
                return $id;
            }
        }

        return null;
    }

    /**
     * @return list<array{id: string, label: string}>
     */
    public function selectablePickerOptions(): array
    {
        $options = [];
        foreach ($this->index()['nodes'] as $id => $node) {
            if (! ($node['selectable'] ?? false) || ! ($node['active'] ?? true)) {
                continue;
            }
            $options[] = [
                'id' => $id,
                'label' => $this->breadcrumbLabel($id),
            ];
        }

        usort($options, fn (array $a, array $b) => strcmp($a['label'], $b['label']));

        return $options;
    }

    public function breadcrumbLabel(string $categoryId): string
    {
        $parts = [];
        $current = $categoryId;
        $guard = 0;
        while ($current !== null && $guard < 10) {
            $node = $this->node($current);
            if (! $node) {
                break;
            }
            array_unshift($parts, (string) ($node['name'] ?? $current));
            $current = $node['parent_id'] ?? null;
            $guard++;
        }

        return implode(' › ', $parts);
    }

    public function categoryName(string $categoryId): ?string
    {
        return $this->node($categoryId)['name'] ?? null;
    }

    /**
     * @return array<string, int|string>
     */
    public function adminCatalogueSnapshot(): array
    {
        $indexed = $this->index();
        $nodes = $indexed['nodes'];
        $selectableActive = 0;
        $inactive = 0;

        foreach ($nodes as $node) {
            if (($node['selectable'] ?? false) && ($node['active'] ?? true)) {
                $selectableActive++;
            }
            if (! ($node['active'] ?? true)) {
                $inactive++;
            }
        }

        $meta = $indexed['meta'];
        $fileStats = is_array($meta['stats'] ?? null) ? $meta['stats'] : [];

        return [
            'catalogue_version' => (string) ($meta['catalogue_version'] ?? ''),
            'schema_version' => (string) ($meta['schema_version'] ?? ''),
            'locale' => (string) ($meta['locale'] ?? ''),
            'currency' => (string) ($meta['currency'] ?? ''),
            'file_path' => $this->filePath(),
            'sha256' => $this->sha256(),
            'indexed_nodes' => count($nodes),
            'indexed_roots' => count($indexed['roots']),
            'selectable_active' => $selectableActive,
            'inactive_nodes' => $inactive,
            'navigation_aliases' => count($indexed['aliases_by_parent'] ?? []),
            'field_definitions' => count($indexed['fields'] ?? []),
            'field_profiles' => count($indexed['field_profiles'] ?? []),
            'listing_types' => count($indexed['listing_types'] ?? []),
            'json_stats' => $fileStats,
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function searchNodes(string $query, int $limit = 50): array
    {
        $needle = mb_strtolower(trim($query));
        if ($needle === '') {
            return [];
        }

        $matches = [];
        foreach ($this->index()['nodes'] as $id => $node) {
            $name = mb_strtolower((string) ($node['name'] ?? ''));
            $idLower = mb_strtolower($id);
            $slug = mb_strtolower((string) ($node['slug'] ?? ''));

            if (
                str_contains($name, $needle)
                || str_contains($idLower, $needle)
                || ($slug !== '' && str_contains($slug, $needle))
            ) {
                $matches[] = $this->navigationPayload($node, withCounts: false);
            }

            if (count($matches) >= $limit) {
                break;
            }
        }

        usort($matches, fn (array $a, array $b) => strcasecmp($a['name'], $b['name']));

        return $matches;
    }

    public function publishedListingCountForNode(string $nodeId): int
    {
        $leafIds = $this->browseLeafIds($nodeId);
        if ($leafIds === []) {
            return 0;
        }

        return Listing::query()->publicCatalog()->whereIn('category_id', $leafIds)->count();
    }

    /**
     * @param  array<string, mixed>  $node
     * @return array<string, mixed>
     */
    private function navigationPayload(array $node, bool $withCounts, bool $isAliasTarget = false): array
    {
        $id = (string) $node['id'];

        return [
            'kind' => $isAliasTarget ? 'canonical_target' : 'node',
            'id' => $id,
            'slug' => $node['slug'] ?? null,
            'name' => $node['name'] ?? $id,
            'parent_id' => $node['parent_id'] ?? null,
            'active' => (bool) ($node['active'] ?? true),
            'selectable' => (bool) ($node['selectable'] ?? false),
            'listing_type' => $node['listing_type'] ?? null,
            'has_children' => count($node['child_ids'] ?? []) > 0,
            'is_other' => ($node['is_other'] ?? false) === true || str_ends_with($id, '.other'),
            'published_listings_count' => $withCounts ? $this->publishedListingCountForNode($id) : null,
        ];
    }
}