<?php

namespace Database\Seeders;

use App\Models\MarketplaceSetting;
use Illuminate\Database\Seeder;

class MarketplaceSettingsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('marketplace.settings', []) as $key => $value) {
            MarketplaceSetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}