<?php

namespace App\Console\Commands;

use App\Support\Marketplace\KenyaLocationsSync;
use Illuminate\Console\Command;

class SyncKenyaLocationsCommand extends Command
{
    protected $signature = 'marketplace:sync-kenya-locations';

    protected $description = 'Import counties and constituencies from kenya-counties-constituencies.json into the database';

    public function handle(): int
    {
        $counts = KenyaLocationsSync::importFromJson();

        $this->info("Synced {$counts['counties']} counties and {$counts['constituencies']} constituencies.");

        return self::SUCCESS;
    }
}