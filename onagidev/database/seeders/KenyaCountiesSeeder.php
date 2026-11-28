<?php

namespace Database\Seeders;

use App\Support\Marketplace\KenyaLocationsSync;
use Illuminate\Database\Seeder;

class KenyaCountiesSeeder extends Seeder
{
    public function run(): void
    {
        KenyaLocationsSync::importFromJson();
    }
}