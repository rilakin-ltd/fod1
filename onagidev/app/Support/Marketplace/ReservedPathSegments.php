<?php

namespace App\Support\Marketplace;

final class ReservedPathSegments
{
    /**
     * @return list<string>
     */
    public static function all(): array
    {
        /** @var list<string> $segments */
        $segments = config('marketplace.reserved_path_segments', []);

        return $segments;
    }

    public static function isReserved(string $segment): bool
    {
        return in_array(strtolower($segment), self::all(), true);
    }
}