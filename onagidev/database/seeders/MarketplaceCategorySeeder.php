<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class MarketplaceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $order = 1;
        foreach (config('marketplace.categories', []) as $item) {
            $parent = Category::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'icon' => $item['icon'] ?? null,
                    'sort_order' => $order,
                    'is_active' => true,
                    'parent_id' => null,
                ]
            );

            $childOrder = 1;
            foreach ($item['children'] ?? [] as $child) {
                Category::query()->updateOrCreate(
                    ['slug' => $child['slug']],
                    [
                        'name' => $child['name'],
                        'icon' => $child['icon'] ?? null,
                        'sort_order' => $childOrder,
                        'is_active' => true,
                        'parent_id' => $parent->id,
                    ]
                );
                $childOrder++;
            }

            $order++;
        }
    }
}