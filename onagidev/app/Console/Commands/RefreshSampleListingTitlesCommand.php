<?php

namespace App\Console\Commands;

use App\Enums\ListingOfferType;
use App\Models\Listing;
use App\Services\Marketplace\CategoryCatalogue;
use Database\Seeders\Support\SampleListingTitleBuilder;
use Illuminate\Console\Command;

class RefreshSampleListingTitlesCommand extends Command
{
    protected $signature = 'marketplace:refresh-sample-titles
        {--slug=sample-% : Slug SQL LIKE pattern}
        {--limit=0 : Max listings (0 = all)}';

    protected $description = 'Rewrite sample listing titles and categories (avoid “Other (specify)” names)';

    public function handle(CategoryCatalogue $catalogue): int
    {
        $pattern = (string) $this->option('slug');
        $limit = max(0, (int) $this->option('limit'));

        $query = Listing::query()
            ->whereNotNull('category_id')
            ->where('slug', 'like', str_replace('*', '%', $pattern))
            ->orderBy('id');

        if ($limit > 0) {
            $query->limit($limit);
        }

        $listings = $query->get();
        if ($listings->isEmpty()) {
            $this->warn('No listings matched.');

            return self::SUCCESS;
        }

        $updated = 0;

        foreach ($listings as $index => $listing) {
            $categoryId = (string) $listing->category_id;
            $resolvedId = SampleListingTitleBuilder::resolveCategoryId($catalogue, $categoryId, (int) $listing->id);

            $isService = $listing->offer_type === ListingOfferType::Service;
            $title = SampleListingTitleBuilder::title(
                $catalogue,
                $categoryId,
                $isService,
                (int) $listing->id,
                $listing->condition,
            );

            $changed = $listing->title !== $title || $listing->category_id !== $resolvedId;

            if ($changed) {
                $listing->update([
                    'category_id' => $resolvedId,
                    'category_catalogue_version' => $catalogue->catalogueVersion(),
                    'listing_type' => $catalogue->listingTypeFor($resolvedId) ?? $listing->listing_type,
                    'title' => $title,
                    'service_specialty' => $isService ? ($catalogue->categoryName($resolvedId) ?? $title) : $listing->service_specialty,
                ]);
                $updated++;
            }
        }

        $this->info("Updated {$updated} of {$listings->count()} listing title(s).");

        return self::SUCCESS;
    }
}