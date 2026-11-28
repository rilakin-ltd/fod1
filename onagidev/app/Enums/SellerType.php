<?php

namespace App\Enums;

enum SellerType: string
{
    case Individual = 'individual';
    case RetailShop = 'retail_shop';
    case Wholesaler = 'wholesaler';
    case Manufacturer = 'manufacturer';
    case Distributor = 'distributor';
    case Farmer = 'farmer';
    case Organisation = 'organisation';
    case Consultant = 'consultant';
    case Graduate = 'graduate';
    case ServiceProvider = 'service_provider';

    public function label(): string
    {
        return match ($this) {
            self::Individual => 'Individual',
            self::RetailShop => 'Retail shop',
            self::Wholesaler => 'Wholesaler',
            self::Manufacturer => 'Manufacturer',
            self::Distributor => 'Distributor',
            self::Farmer => 'Farmer or producer',
            self::Organisation => 'Organisation',
            self::Consultant => 'Consultant',
            self::Graduate => 'Graduate / professional',
            self::ServiceProvider => 'Service provider',
        };
    }

    public function isServiceOriented(): bool
    {
        return match ($this) {
            self::Consultant, self::Graduate, self::ServiceProvider => true,
            default => false,
        };
    }

    public function usesPhysicalPremises(): bool
    {
        return match ($this) {
            self::RetailShop,
            self::Wholesaler,
            self::Manufacturer,
            self::Distributor,
            self::Farmer,
            self::Organisation => true,
            default => false,
        };
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function options(): array
    {
        return array_map(
            fn (self $type) => ['value' => $type->value, 'label' => $type->label()],
            self::cases()
        );
    }
}