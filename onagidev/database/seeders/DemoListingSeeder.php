<?php

namespace Database\Seeders;

use App\Enums\ListingCondition;
use App\Enums\ListingModerationStatus;
use App\Enums\ListingStatus;
use App\Enums\PriceType;
use App\Enums\SellerStatus;
use App\Enums\SellerType;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\County;
use App\Models\Listing;
use App\Models\SellerProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoListingSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->updateOrCreate(
            ['email' => 'seller@onagidev.net'],
            [
                'name' => 'Demo Seller',
                'phone' => '254711223344',
                'password' => Hash::make('password'),
                'role' => UserRole::Seller,
                'email_verified_at' => now(),
            ]
        );

        $nairobi = County::query()->where('slug', 'nairobi')->first();
        $kisumu = County::query()->where('slug', 'kisumu')->first();
        $nakuru = County::query()->where('slug', 'nakuru')->first();

        if (! $nairobi || ! $kisumu || ! $nakuru) {
            return;
        }

        $profile = SellerProfile::query()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'slug' => 'tech-solutions-ke',
                'seller_type' => SellerType::RetailShop,
                'display_name' => 'Tech Solutions KE',
                'county_id' => $nairobi->id,
                'town' => 'CBD',
                'description' => 'Quality computers, electronics and accessories for businesses and individuals.',
                'status' => SellerStatus::Active,
                'verified_at' => now(),
                'show_public_phone' => true,
            ]
        );

        $samples = [
            ['electronics', 'HP EliteBook 840 G8 Laptop', 28000, PriceType::Negotiable, ListingCondition::Used, 3, $nairobi->id, 'CBD'],
            ['machinery', 'Maize Shelling Machine', 45000, PriceType::Fixed, ListingCondition::New, 2, $kisumu->id, 'Kondele'],
            ['education', 'Smartbuy A4+ Exercise Books (Bulk)', 60, PriceType::Fixed, ListingCondition::New, 500, $nakuru->id, 'Nakuru Town'],
            ['furniture', 'Office Desk and Chair Set', 18500, PriceType::Negotiable, ListingCondition::Used, 8, $kisumu->id, 'Migori Road'],
        ];

        foreach ($samples as [$categorySlug, $title, $price, $priceType, $condition, $stock, $countyId, $town]) {
            $category = Category::query()->where('slug', $categorySlug)->first();
            if (! $category) {
                continue;
            }

            Listing::query()->updateOrCreate(
                [
                    'seller_profile_id' => $profile->id,
                    'title' => $title,
                ],
                [
                    'category_id' => $category->id,
                    'county_id' => $countyId,
                    'town' => $town,
                    'description' => $title . ' — sample listing for marketplace development and UI testing.',
                    'price' => $price,
                    'price_type' => $priceType,
                    'condition' => $condition,
                    'stock_quantity' => $stock,
                    'status' => ListingStatus::Published,
                    'moderation_status' => ListingModerationStatus::Approved,
                    'published_at' => now()->subDays(random_int(1, 14)),
                ]
            );
        }
    }
}