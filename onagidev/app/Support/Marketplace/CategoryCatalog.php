<?php

namespace App\Support\Marketplace;

use App\Services\Marketplace\CategoryCatalogue;
use Illuminate\Support\Collection;

class CategoryCatalog
{
    /**
     * Icons for root navigation (catalogue JSON does not ship third-party icons).
     *
     * @var array<string, string>
     */
    private const ROOT_ICONS = [
        'vehicles' => 'car',
        'electronics' => 'cpu',
        'fashion' => 'shirt',
        'home' => 'sofa',
        'construction' => 'hammer',
        'agriculture' => 'sprout',
        'kids' => 'baby',
        'beauty' => 'sparkles',
        'leisure' => 'dumbbell',
        'phones' => 'smartphone',
        'energy' => 'sun',
        'commercial' => 'building-2',
        'education' => 'book-open',
        'food' => 'shopping-basket',
        'health' => 'heart-pulse',
        'jobs' => 'briefcase',
        'pets' => 'paw-print',
        'property' => 'home',
        'services' => 'wrench',
        'wholesale' => 'boxes',
    ];

    /**
     * @return Collection<int, array{slug: string, name: string, icon: string, id: string, listings_count: int}>
     */
    public static function rootsForViews(): Collection
    {
        $catalogue = app(CategoryCatalogue::class);

        return collect($catalogue->rootsForApi())->map(function (array $root) {
            $slug = (string) ($root['slug'] ?? $root['id']);

            return [
                'id' => (string) $root['id'],
                'slug' => $slug,
                'name' => (string) ($root['name'] ?? $slug),
                'icon' => self::ROOT_ICONS[$slug] ?? self::ROOT_ICONS[(string) $root['id']] ?? 'box',
                'listings_count' => (int) ($root['published_listings_count'] ?? 0),
            ];
        });
    }

    /**
     * @return array{slug: string, name: string, icon: string, id: string}|null
     */
    public static function findBySlug(string $slug): ?array
    {
        $catalogue = app(CategoryCatalogue::class);
        $root = $catalogue->findRootBySlug($slug);
        if (! $root) {
            $nodeId = $catalogue->findNodeIdBySlug($slug);
            if ($nodeId) {
                $root = $catalogue->node($nodeId);
            }
        }

        if (! $root) {
            return null;
        }

        $nodeSlug = (string) ($root['slug'] ?? $root['id']);

        return [
            'id' => (string) $root['id'],
            'slug' => $nodeSlug,
            'name' => (string) ($root['name'] ?? $nodeSlug),
            'icon' => self::ROOT_ICONS[$nodeSlug] ?? 'box',
        ];
    }
}