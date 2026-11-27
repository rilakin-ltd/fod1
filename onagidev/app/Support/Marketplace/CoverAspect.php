<?php

namespace App\Support\Marketplace;

class CoverAspect
{
    /** @var array<string, array{label: string, ratio: float, width: int, height: int}> */
    public const PRESETS = [
        'banner-wide' => [
            'label' => 'Wide banner (3:1)',
            'ratio' => 3 / 1,
            'width' => 1500,
            'height' => 500,
        ],
        'banner-standard' => [
            'label' => 'Standard (16:9)',
            'ratio' => 16 / 9,
            'width' => 1600,
            'height' => 900,
        ],
        'banner-compact' => [
            'label' => 'Compact (2:1)',
            'ratio' => 2 / 1,
            'width' => 1400,
            'height' => 700,
        ],
    ];

    public static function normalize(?string $key): string
    {
        return isset(self::PRESETS[$key]) ? $key : 'banner-standard';
    }

    /**
     * @return array{label: string, ratio: float, width: int, height: int}
     */
    public static function preset(string $key): array
    {
        return self::PRESETS[self::normalize($key)];
    }

    public static function cssClass(string $key): string
    {
        return 'mp-profile-cover--'.self::normalize($key);
    }
}