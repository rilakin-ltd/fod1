<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            KenyaCountiesSeeder::class,
            // Categories come from resources/data/fodm-marketplace-categories.json (not DB seeding).
            MarketplaceSettingsSeeder::class,
            MarketplaceAdminSeeder::class,
            DemoListingSeeder::class,
            MarketplaceCatalogueSampleSeeder::class,
            LatestPhones2026Seeder::class,
        ]);
    }
}