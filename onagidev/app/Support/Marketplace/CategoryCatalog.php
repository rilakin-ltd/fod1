<?php

namespace App\Support\Marketplace;

use App\Models\Category;
use Illuminate\Support\Collection;

class CategoryCatalog
{
    /**
     * @return Collection<int, Category>|list<array<string, mixed>>
     */
    public static function roots()
    {
        if (Category::query()->active()->roots()->exists()) {
            return Category::query()->active()->roots()->ordered()->get();
        }

        return collect(config('marketplace.categories', []));
    }

    /**
     * @return list<array{slug: string, name: string, icon: string}>
     */
    public static function rootsForViews(): array
    {
        $roots = self::roots();

        if ($roots->first() instanceof Category) {
            return $roots->map(fn (Category $category) => [
                'slug' => $category->slug,
                'name' => $category->name,
                'icon' => $category->icon ?? 'box',
            ])->all();
        }

        return $roots->map(fn (array $category) => [
            'slug' => $category['slug'],
            'name' => $category['name'],
            'icon' => $category['icon'] ?? 'box',
        ])->all();
    }

    public static function findBySlug(string $slug): ?Category
    {
        return Category::query()->active()->where('slug', $slug)->first();
    }
}