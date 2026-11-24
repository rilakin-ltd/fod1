<?php

namespace App\Services\Marketplace;

/**
 * Placeholder catalog until listings are stored in the database (Phase 2).
 */
class DemoCatalog
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function listings(): array
    {
        return [
            [
                'slug' => 'hp-elitebook-840-g8',
                'title' => 'HP EliteBook 840 G8 Laptop',
                'category' => 'electronics',
                'price' => 28000,
                'price_type' => 'negotiable',
                'condition' => 'used',
                'county' => 'Nairobi',
                'town' => 'CBD',
                'shop_slug' => 'tech-solutions-ke',
                'shop_name' => 'Tech Solutions KE',
                'image' => null,
            ],
            [
                'slug' => 'maize-shelling-machine',
                'title' => 'Maize Shelling Machine',
                'category' => 'machinery',
                'price' => 45000,
                'price_type' => 'fixed',
                'condition' => 'new',
                'county' => 'Kisumu',
                'town' => 'Kondele',
                'shop_slug' => 'kisumu-agro-machinery',
                'shop_name' => 'Agro Machinery',
                'image' => null,
            ],
            [
                'slug' => 'a4-exercise-books-bulk',
                'title' => 'Smartbuy A4+ Exercise Books (Bulk)',
                'category' => 'education',
                'price' => 60,
                'price_type' => 'fixed',
                'condition' => 'new',
                'county' => 'Nakuru',
                'town' => 'Nakuru Town',
                'shop_slug' => 'education-supplies',
                'shop_name' => 'Education Supplies',
                'image' => null,
            ],
            [
                'slug' => 'office-desk-set',
                'title' => 'Office Desk and Chair Set',
                'category' => 'furniture',
                'price' => 18500,
                'price_type' => 'negotiable',
                'condition' => 'used',
                'county' => 'Migori',
                'town' => 'Migori',
                'shop_slug' => 'migori-furniture',
                'shop_name' => 'Migori Furniture Hub',
                'image' => null,
            ],
        ];
    }

    public static function findListing(string $slug): ?array
    {
        foreach (self::listings() as $listing) {
            if ($listing['slug'] === $slug) {
                return $listing;
            }
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function shops(): array
    {
        $shops = [];

        foreach (self::listings() as $listing) {
            $slug = $listing['shop_slug'];
            if (! isset($shops[$slug])) {
                $shops[$slug] = [
                    'slug' => $slug,
                    'name' => $listing['shop_name'],
                    'county' => $listing['county'],
                    'listings_count' => 0,
                    'verified' => false,
                ];
            }
            $shops[$slug]['listings_count']++;
        }

        return array_values($shops);
    }

    public static function findShop(string $slug): ?array
    {
        foreach (self::shops() as $shop) {
            if ($shop['slug'] === $slug) {
                return $shop;
            }
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function listingsForShop(string $shopSlug): array
    {
        return array_values(array_filter(
            self::listings(),
            fn (array $listing) => $listing['shop_slug'] === $shopSlug
        ));
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function listingsForCategory(string $categorySlug): array
    {
        return array_values(array_filter(
            self::listings(),
            fn (array $listing) => $listing['category'] === $categorySlug
        ));
    }
}