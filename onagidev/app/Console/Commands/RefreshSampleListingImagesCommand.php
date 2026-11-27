<?php

namespace App\Console\Commands;

use App\Models\Listing;
use Database\Seeders\Support\SeederListingImageFactory;
use Illuminate\Console\Command;

class RefreshSampleListingImagesCommand extends Command
{
    protected $signature = 'marketplace:refresh-sample-images
        {--slug=* : Slug SQL LIKE pattern (* = all catalogue listings)}
        {--images=1 : Images per listing (1–3)}
        {--limit=0 : Max listings (0 = all)}';

    protected $description = 'Attach category-relevant photos to listings (Openverse search by category/title)';

    public function handle(): int
    {
        $slugOption = $this->option('slug');
        $pattern = is_array($slugOption) ? '*' : (string) $slugOption;
        $imageCount = max(1, min(3, (int) $this->option('images')));
        $limit = max(0, (int) $this->option('limit'));

        SeederListingImageFactory::resetSearchCache();

        $query = Listing::query()
            ->whereNotNull('category_id')
            ->orderBy('id');

        if ($pattern !== '*' && $pattern !== '') {
            $query->where('slug', 'like', str_replace('*', '%', $pattern));
        }

        if ($limit > 0) {
            $query->limit($limit);
        }

        $listings = $query->get();

        if ($listings->isEmpty()) {
            $this->warn('No listings matched.');

            return self::SUCCESS;
        }

        $bar = $this->output->createProgressBar($listings->count());
        $bar->start();

        foreach ($listings as $listing) {
            SeederListingImageFactory::attach($listing, $imageCount);
            $bar->advance();
            usleep(180_000);
        }

        $bar->finish();
        $this->newLine();
        $this->info("Refreshed images for {$listings->count()} listing(s).");

        return self::SUCCESS;
    }
}