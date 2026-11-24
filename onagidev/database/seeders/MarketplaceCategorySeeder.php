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
            Category::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'icon' => $item['icon'] ?? null,
                    'sort_order' => $order,
                    'is_active' => true,
                ]
            );
            $order++;
        }
    }
}