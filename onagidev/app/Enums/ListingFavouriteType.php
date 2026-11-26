<?php

namespace App\Enums;

enum ListingFavouriteType: string
{
    case Like = 'like';
    case Bookmark = 'bookmark';

    public function label(): string
    {
        return match ($this) {
            self::Like => 'Like',
            self::Bookmark => 'Bookmark',
        };
    }
}