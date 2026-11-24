<?php

namespace App\Enums;

enum PriceType: string
{
    case Fixed = 'fixed';
    case Negotiable = 'negotiable';
    case Contact = 'contact';

    public function label(): string
    {
        return match ($this) {
            self::Fixed => 'Fixed price',
            self::Negotiable => 'Negotiable',
            self::Contact => 'Contact for price',
        };
    }
}