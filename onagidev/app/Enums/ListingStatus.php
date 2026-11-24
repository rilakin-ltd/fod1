<?php

namespace App\Enums;

enum ListingStatus: string
{
    case Draft = 'draft';
    case Pending = 'pending';
    case Published = 'published';
    case Rejected = 'rejected';
    case Sold = 'sold';
    case Unavailable = 'unavailable';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Pending => 'Pending approval',
            self::Published => 'Published',
            self::Rejected => 'Rejected',
            self::Sold => 'Sold',
            self::Unavailable => 'Unavailable',
            self::Archived => 'Archived',
        };
    }
}