<?php

namespace Database\Seeders;

use App\Enums\ListingCondition;
use App\Enums\ListingModerationStatus;
use App\Enums\ListingOfferType;
use App\Enums\ListingStatus;
use App\Enums\PriceType;
use App\Models\County;
use App\Models\Listing;
use App\Models\SellerProfile;
use App\Services\Marketplace\CategoryCatalogue;
use Database\Seeders\Support\SeederListingImageFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Ten 2026/27 flagship and mid-range phone listings (catalogue categories).
 */
class LatestPhones2026Seeder extends Seeder
{
    public function run(): void
    {
        $catalogue = app(CategoryCatalogue::class);
        $version = $catalogue->catalogueVersion();

        $nairobi = County::query()->where('slug', 'nairobi')->first();
        if (! $nairobi) {
            $this->command?->warn('Nairobi county missing — run KenyaCountiesSeeder first.');

            return;
        }

        $sellers = SellerProfile::query()
            ->whereIn('slug', ['tech-solutions-ke', 'kilimani-home-essentials', 'karen-lifestyle-boutique'])
            ->orderBy('id')
            ->get();

        if ($sellers->isEmpty()) {
            $this->command?->warn('No phone shops found — run MarketplaceCatalogueSampleSeeder first.');

            return;
        }

        $phones = [
            [
                'slug' => 'iphone-17-pro-max-256gb-2026',
                'title' => 'Apple iPhone 17 Pro Max 256GB — Natural Titanium',
                'category_id' => 'phones.mobile.smartphones.iphones',
                'price' => 189_500,
                'condition' => ListingCondition::New,
                'image_query' => 'iPhone smartphone',
                'attributes' => ['brand' => 'Apple', 'model' => 'iPhone 17 Pro Max', 'storage' => '256GB', 'os' => 'iOS 19'],
            ],
            [
                'slug' => 'iphone-17-128gb-2026',
                'title' => 'Apple iPhone 17 128GB — Ultramarine',
                'category_id' => 'phones.mobile.smartphones.iphones',
                'price' => 124_000,
                'condition' => ListingCondition::New,
                'image_query' => 'Apple iPhone blue',
                'attributes' => ['brand' => 'Apple', 'model' => 'iPhone 17', 'storage' => '128GB', 'os' => 'iOS 19'],
            ],
            [
                'slug' => 'iphone-air-512gb-2027',
                'title' => 'Apple iPhone Air 512GB — Cloud White (2027)',
                'category_id' => 'phones.mobile.smartphones.iphones',
                'price' => 142_000,
                'condition' => ListingCondition::New,
                'image_query' => 'thin iPhone',
                'attributes' => ['brand' => 'Apple', 'model' => 'iPhone Air', 'storage' => '512GB', 'os' => 'iOS 20'],
            ],
            [
                'slug' => 'galaxy-s26-ultra-512gb-2026',
                'title' => 'Samsung Galaxy S26 Ultra 512GB — Titanium Grey',
                'category_id' => 'phones.mobile.smartphones.android-phones',
                'price' => 178_900,
                'condition' => ListingCondition::New,
                'image_query' => 'Samsung Galaxy S Ultra smartphone',
                'attributes' => ['brand' => 'Samsung', 'model' => 'Galaxy S26 Ultra', 'storage' => '512GB', 'os' => 'Android 16'],
            ],
            [
                'slug' => 'galaxy-s26-plus-256gb-2026',
                'title' => 'Samsung Galaxy S26+ 256GB — Mint Green',
                'category_id' => 'phones.mobile.smartphones.android-phones',
                'price' => 138_500,
                'condition' => ListingCondition::New,
                'image_query' => 'Samsung Galaxy smartphone green',
                'attributes' => ['brand' => 'Samsung', 'model' => 'Galaxy S26+', 'storage' => '256GB', 'os' => 'Android 16'],
            ],
            [
                'slug' => 'galaxy-z-fold-8-512gb-2026',
                'title' => 'Samsung Galaxy Z Fold 8 512GB — Phantom Black',
                'category_id' => 'phones.mobile.smartphones.android-phones',
                'price' => 245_000,
                'condition' => ListingCondition::New,
                'image_query' => 'Samsung foldable phone',
                'attributes' => ['brand' => 'Samsung', 'model' => 'Galaxy Z Fold 8', 'storage' => '512GB', 'os' => 'Android 16'],
            ],
            [
                'slug' => 'google-pixel-11-pro-256gb-2026',
                'title' => 'Google Pixel 11 Pro 256GB — Obsidian',
                'category_id' => 'phones.mobile.smartphones.android-phones',
                'price' => 132_000,
                'condition' => ListingCondition::New,
                'image_query' => 'Google Pixel smartphone',
                'attributes' => ['brand' => 'Google', 'model' => 'Pixel 11 Pro', 'storage' => '256GB', 'os' => 'Android 16'],
            ],
            [
                'slug' => 'xiaomi-16-ultra-512gb-2026',
                'title' => 'Xiaomi 16 Ultra 512GB — Black (Leica)',
                'category_id' => 'phones.mobile.smartphones.android-phones',
                'price' => 115_000,
                'condition' => ListingCondition::New,
                'image_query' => 'Xiaomi smartphone Leica',
                'attributes' => ['brand' => 'Xiaomi', 'model' => '16 Ultra', 'storage' => '512GB', 'os' => 'HyperOS 3'],
            ],
            [
                'slug' => 'tecno-phantom-v-fold-3-2026',
                'title' => 'Tecno Phantom V Fold 3 256GB — Ceramic White',
                'category_id' => 'phones.mobile.smartphones.android-phones',
                'price' => 89_500,
                'condition' => ListingCondition::New,
                'image_query' => 'Tecno foldable smartphone',
                'attributes' => ['brand' => 'Tecno', 'model' => 'Phantom V Fold 3', 'storage' => '256GB', 'os' => 'Android 15'],
            ],
            [
                'slug' => 'samsung-galaxy-s26-128gb-used-2026',
                'title' => 'Samsung Galaxy S26 128GB — Graphite (9/10, under 6 months)',
                'category_id' => 'phones.mobile.smartphones.android-phones',
                'price' => 72_000,
                'condition' => ListingCondition::Used,
                'image_query' => 'Samsung Galaxy S smartphone',
                'attributes' => ['brand' => 'Samsung', 'model' => 'Galaxy S26', 'storage' => '128GB', 'os' => 'Android 16', 'battery_health' => '96%'],
            ],
        ];

        foreach ($phones as $index => $phone) {
            if (! $catalogue->isSelectableActiveLeaf($phone['category_id'])) {
                $this->command?->warn("Category not selectable: {$phone['category_id']}");

                continue;
            }

            $seller = $sellers[$index % $sellers->count()];
            $listingType = $catalogue->listingTypeFor($phone['category_id']) ?? 'product';

            $description = implode("\n\n", [
                'Genuine '.$phone['attributes']['brand'].' '.$phone['attributes']['model'].' — '.$phone['attributes']['storage'].', '.$phone['attributes']['os'].'.',
                '2026/27 model year stock. Sealed where new; full Kenyan warranty paperwork where applicable.',
                'Pickup in '.$seller->town.' or CBD meet-up; same-day delivery within Nairobi on request.',
                'Message before paying — verify IMEI and bundle inclusions.',
            ]);

            $listing = Listing::query()->updateOrCreate(
                ['slug' => $phone['slug']],
                [
                    'seller_profile_id' => $seller->id,
                    'offer_type' => ListingOfferType::Product,
                    'category_id' => $phone['category_id'],
                    'category_catalogue_version' => $version,
                    'listing_type' => $listingType,
                    'listing_attributes' => $phone['attributes'],
                    'price_mode' => 'fixed-price',
                    'currency' => 'KES',
                    'county_id' => $nairobi->id,
                    'town' => $seller->town,
                    'title' => $phone['title'],
                    'description' => $description,
                    'price' => $phone['price'],
                    'price_type' => PriceType::Fixed,
                    'condition' => $phone['condition'],
                    'stock_quantity' => $phone['condition'] === ListingCondition::Used ? 1 : random_int(2, 8),
                    'status' => ListingStatus::Published,
                    'moderation_status' => ListingModerationStatus::Approved,
                    'published_at' => now()->subDays(random_int(0, 7)),
                    'views_count' => random_int(80, 1200),
                ]
            );

            $this->attachPhoneImage($listing, $phone['image_query']);
        }

        $this->command?->info('Seeded '.count($phones).' listings for 2026/27 phones.');
    }

    private function attachPhoneImage(Listing $listing, string $query): void
    {
        SeederListingImageFactory::resetSearchCache();
        SeederListingImageFactory::attachWithSearchQuery($listing, $query, 1);
    }
}