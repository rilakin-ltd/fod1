<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            KenyaCountiesSeeder::class,
            MarketplaceCategorySeeder::class,
            MarketplaceSettingsSeeder::class,
            MarketplaceAdminSeeder::class,
            DemoListingSeeder::class,
        ]);
    }
}