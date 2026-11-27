<?php

namespace Database\Seeders;

use App\Enums\ListingCondition;
use App\Enums\ListingModerationStatus;
use App\Enums\ListingOfferType;
use App\Enums\ListingStatus;
use App\Enums\PriceType;
use App\Enums\SellerStatus;
use App\Enums\SellerType;
use App\Enums\UserRole;
use App\Models\County;
use App\Models\Listing;
use App\Models\SellerProfile;
use App\Models\User;
use App\Services\Marketplace\CategoryCatalogue;
use Database\Seeders\Support\SampleListingTitleBuilder;
use Database\Seeders\Support\SeederListingImageFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MarketplaceCatalogueSampleSeeder extends Seeder
{
    private const TARGET_LISTINGS = 100;

    private const SHOP_COUNT = 14;

    private const EXTRA_BUYERS = 10;

    /**
     * @var list<array{display_name: string, seller_type: SellerType, town: string}>
     */
    private array $shopBlueprints = [
        ['display_name' => 'Tech Solutions KE', 'seller_type' => SellerType::RetailShop, 'town' => 'Westlands'],
        ['display_name' => 'Kilimani Home Essentials', 'seller_type' => SellerType::RetailShop, 'town' => 'Kilimani'],
        ['display_name' => 'Rift Valley Agro Supply', 'seller_type' => SellerType::Farmer, 'town' => 'Eldoret CBD'],
        ['display_name' => 'Mombasa Marine & Tools', 'seller_type' => SellerType::Distributor, 'town' => 'Nyali'],
        ['display_name' => 'Kisumu Furniture Yard', 'seller_type' => SellerType::Manufacturer, 'town' => 'Milimani'],
        ['display_name' => 'Nakuru Hardware Hub', 'seller_type' => SellerType::Wholesaler, 'town' => 'Pipeline'],
        ['display_name' => 'Embu Fresh Produce', 'seller_type' => SellerType::Farmer, 'town' => 'Embu Town'],
        ['display_name' => 'Thika Industrial Parts', 'seller_type' => SellerType::Distributor, 'town' => 'Thika'],
        ['display_name' => 'Karen Lifestyle Boutique', 'seller_type' => SellerType::RetailShop, 'town' => 'Karen'],
        ['display_name' => 'Nyeri Campus Books', 'seller_type' => SellerType::Organisation, 'town' => 'King\'ong\'o'],
        ['display_name' => 'Machakos Auto Spares', 'seller_type' => SellerType::RetailShop, 'town' => 'Machakos Town'],
        ['display_name' => 'Eldoret Beauty & Wellness', 'seller_type' => SellerType::ServiceProvider, 'town' => 'Langas'],
        ['display_name' => 'Malindi Coastal Traders', 'seller_type' => SellerType::Individual, 'town' => 'Malindi'],
        ['display_name' => 'Nairobi Pro Services Collective', 'seller_type' => SellerType::Consultant, 'town' => 'Upper Hill'],
    ];

    public function run(): void
    {
        $catalogue = app(CategoryCatalogue::class);
        $catalogue->warmCache();

        $version = $catalogue->catalogueVersion();
        $counties = County::query()->orderBy('sort_order')->get();

        if ($counties->isEmpty()) {
            $this->command?->warn('No counties found — run KenyaCountiesSeeder first.');

            return;
        }

        $shops = $this->seedShops($counties);
        $this->seedBuyers($counties);

        $categoryIds = $this->pickCategoryLeaves($catalogue, self::TARGET_LISTINGS);

        if ($categoryIds === []) {
            $this->command?->warn('No selectable catalogue leaves found.');

            return;
        }

        $priceTypes = [PriceType::Fixed, PriceType::Negotiable, PriceType::Fixed, PriceType::Negotiable, PriceType::Contact];

        $created = 0;

        foreach ($categoryIds as $index => $categoryId) {
            $shop = $shops[$index % $shops->count()];
            $county = $counties[$index % $counties->count()];

            $resolvedCategoryId = SampleListingTitleBuilder::resolveCategoryId($catalogue, $categoryId, $index);
            $categoryName = $catalogue->categoryName($resolvedCategoryId)
                ?? Str::headline(str_replace('.', ' ', $resolvedCategoryId));
            $listingType = $catalogue->listingTypeFor($resolvedCategoryId) ?? 'product';
            $isService = $listingType === 'service';

            $offerType = $isService ? ListingOfferType::Service : ListingOfferType::Product;
            $condition = $isService ? ListingCondition::NotApplicable : $this->randomProductCondition();
            $title = SampleListingTitleBuilder::title($catalogue, $categoryId, $isService, $index, $condition);

            $priceType = $priceTypes[array_rand($priceTypes)];
            $price = match ($priceType) {
                PriceType::Contact => null,
                default => random_int(500, 350_000),
            };

            $slug = 'sample-'.Str::slug(str_replace('.', '-', $categoryId)).'-'.$index;

            $listing = Listing::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'seller_profile_id' => $shop->id,
                    'offer_type' => $offerType,
                    'category_id' => $resolvedCategoryId,
                    'category_catalogue_version' => $version,
                    'listing_type' => $listingType,
                    'listing_attributes' => [],
                    'price_mode' => match ($priceType) {
                        PriceType::Fixed => 'fixed-price',
                        PriceType::Negotiable => 'negotiable',
                        PriceType::Contact => 'price-on-request',
                    },
                    'currency' => 'KES',
                    'county_id' => $county->id,
                    'town' => $shop->town,
                    'title' => Str::limit($title, 175),
                    'description' => $this->description($shop, $categoryName, $categoryId, $offerType),
                    'service_specialty' => $isService ? $categoryName : null,
                    'price' => $price,
                    'price_type' => $priceType,
                    'condition' => $condition,
                    'stock_quantity' => $isService ? null : random_int(1, 120),
                    'status' => ListingStatus::Published,
                    'moderation_status' => ListingModerationStatus::Approved,
                    'published_at' => now()->subDays(random_int(0, 45))->subHours(random_int(0, 23)),
                    'views_count' => random_int(12, 2400),
                ]
            );

            if ($listing->wasRecentlyCreated) {
                SeederListingImageFactory::attach($listing, random_int(1, 2));
            }
            $created++;
        }

        $this->command?->info("Seeded {$shops->count()} shops and {$created} catalogue listings with images.");
    }

    /**
     * @return Collection<int, SellerProfile>
     */
    private function seedShops(Collection $counties): Collection
    {
        $shops = collect();

        foreach (array_slice($this->shopBlueprints, 0, self::SHOP_COUNT) as $i => $blueprint) {
            $email = $i === 0
                ? 'seller@onagidev.net'
                : 'shop'.str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT).'@onagidev.net';

            $user = User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => $blueprint['display_name'].' Owner',
                    'phone' => '2547'.str_pad((string) (10000000 + $i), 8, '0', STR_PAD_LEFT),
                    'password' => Hash::make('password'),
                    'role' => UserRole::Seller,
                    'email_verified_at' => now(),
                ]
            );

            $county = $counties[$i % $counties->count()];

            $profile = SellerProfile::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'slug' => $i === 0 ? 'tech-solutions-ke' : Str::slug($blueprint['display_name']),
                    'seller_type' => $blueprint['seller_type'],
                    'display_name' => $blueprint['display_name'],
                    'county_id' => $county->id,
                    'town' => $blueprint['town'],
                    'description' => $blueprint['display_name'].' — sample shop for marketplace demo data across FODM categories.',
                    'status' => SellerStatus::Active,
                    'verified_at' => now()->subDays(random_int(10, 120)),
                    'show_public_phone' => true,
                ]
            );

            $shops->push($profile);
        }

        return $shops;
    }

    private function seedBuyers(Collection $counties): void
    {
        for ($i = 1; $i <= self::EXTRA_BUYERS; $i++) {
            User::query()->updateOrCreate(
                ['email' => 'buyer'.str_pad((string) $i, 2, '0', STR_PAD_LEFT).'@onagidev.net'],
                [
                    'name' => 'Demo Buyer '.$i,
                    'phone' => '2541'.str_pad((string) (50000000 + $i), 8, '0', STR_PAD_LEFT),
                    'password' => Hash::make('password'),
                    'role' => UserRole::Buyer,
                    'email_verified_at' => now(),
                ]
            );
        }
    }

    /**
     * @return list<string>
     */
    private function pickCategoryLeaves(CategoryCatalogue $catalogue, int $target): array
    {
        $picked = [];

        foreach ($catalogue->index()['roots'] as $rootId) {
            $leaves = $catalogue->descendantLeafIds($rootId);
            if ($leaves === []) {
                continue;
            }
            $leaves = $this->concreteLeaves($catalogue, $leaves);
            shuffle($leaves);
            foreach (array_slice($leaves, 0, 5) as $leafId) {
                $picked[$leafId] = true;
            }
        }

        if (count($picked) < $target) {
            $options = array_values(array_filter(
                $catalogue->selectablePickerOptions(),
                fn (array $option) => ! $catalogue->isOtherLeaf($option['id'])
            ));
            shuffle($options);
            foreach ($options as $option) {
                $picked[$option['id']] = true;
                if (count($picked) >= $target) {
                    break;
                }
            }
        }

        $ids = array_keys($picked);
        shuffle($ids);

        return array_slice($ids, 0, $target);
    }

    /**
     * @param  list<string>  $leafIds
     * @return list<string>
     */
    private function concreteLeaves(CategoryCatalogue $catalogue, array $leafIds): array
    {
        return array_values(array_filter(
            $leafIds,
            fn (string $id) => $catalogue->isSelectableActiveLeaf($id) && ! $catalogue->isOtherLeaf($id)
        ));
    }

    private function randomProductCondition(): ListingCondition
    {
        $pool = [
            ListingCondition::New,
            ListingCondition::New,
            ListingCondition::Used,
            ListingCondition::Refurbished,
        ];

        return $pool[array_rand($pool)];
    }

    private function description(SellerProfile $shop, string $categoryName, string $categoryId, ListingOfferType $offerType): string
    {
        $kind = $offerType === ListingOfferType::Service ? 'service' : 'product';

        return implode(' ', [
            $shop->display_name.' lists this '.$kind.' in the',
            $categoryName.' category',
            '('.$categoryId.').',
            'Sample listing generated for development — browse filters, category pages, and shop storefronts.',
            'Contact the seller via inbox for enquiries. Prices are indicative for demo purposes.',
        ]);
    }
}