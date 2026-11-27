<?php

namespace Database\Seeders\Support;

use App\Enums\ListingCondition;
use App\Services\Marketplace\CategoryCatalogue;
use Illuminate\Support\Str;

class SampleListingTitleBuilder
{
    /** @var list<string> */
    private const BRANDS = [
        'Samsung', 'LG', 'Bosch', 'Philips', 'HP', 'Dell', 'Lenovo', 'Canon', 'Sony', 'Stanley',
        'Black+Decker', 'Makita', 'Toyota Genuine', 'Total', 'Hisense', 'Haier', 'Tecno', 'Safaricom',
        'Bamburi', 'Mabati Rolling Mills', 'Armstrong', 'Schneider', 'Grohe', 'Nike', 'Adidas',
    ];

    /** @var list<string> */
    private const PRODUCT_QUALIFIERS = [
        'Heavy-duty', 'Commercial', 'Household', 'Compact', 'Industrial', 'Outdoor', 'Portable',
    ];

    /**
     * Prefer a concrete sibling category when the leaf is "Other".
     */
    public static function resolveCategoryId(CategoryCatalogue $catalogue, string $categoryId, int $seed): string
    {
        if (! $catalogue->isOtherLeaf($categoryId)) {
            return $categoryId;
        }

        $node = $catalogue->node($categoryId);
        $parentId = $node['parent_id'] ?? null;
        if ($parentId === null) {
            return $categoryId;
        }

        $parent = $catalogue->node($parentId);
        $siblings = [];
        foreach ($parent['child_ids'] ?? [] as $siblingId) {
            if ($siblingId === $categoryId) {
                continue;
            }
            if ($catalogue->isSelectableActiveLeaf($siblingId) && ! $catalogue->isOtherLeaf($siblingId)) {
                $siblings[] = $siblingId;
            }
        }

        if ($siblings === []) {
            return $categoryId;
        }

        usort($siblings, 'strcasecmp');

        return $siblings[abs(crc32($categoryId.'|'.$seed)) % count($siblings)];
    }

    public static function title(
        CategoryCatalogue $catalogue,
        string $categoryId,
        bool $isService,
        int $seed,
        ?ListingCondition $condition = null,
    ): string {
        $resolvedId = self::resolveCategoryId($catalogue, $categoryId, $seed);
        $categoryName = $catalogue->categoryName($resolvedId) ?? Str::headline(str_replace('.', ' ', $resolvedId));

        if ($isService) {
            return Str::limit(self::serviceTitle($categoryName, $resolvedId, $seed), 175);
        }

        return Str::limit(self::productTitle($categoryName, $resolvedId, $seed, $condition), 175);
    }

    private static function productTitle(
        string $categoryName,
        string $categoryId,
        int $seed,
        ?ListingCondition $condition,
    ): string {
        $brand = self::BRANDS[abs(crc32($categoryId.'|brand|'.$seed)) % count(self::BRANDS)];
        $qualifier = self::PRODUCT_QUALIFIERS[abs(crc32($categoryId.'|q|'.$seed)) % count(self::PRODUCT_QUALIFIERS)];
        $model = self::modelCode($categoryId, $seed);

        $conditionBit = match ($condition) {
            ListingCondition::Refurbished => 'Refurbished',
            ListingCondition::Used => 'Pre-owned',
            default => '',
        };

        $spec = self::specHint($categoryId, $seed);

        $parts = array_filter([
            $conditionBit,
            $brand,
            $model,
            $spec,
            $qualifier,
            $categoryName,
        ]);

        return implode(' ', $parts);
    }

    private static function serviceTitle(string $categoryName, string $categoryId, int $seed): string
    {
        $providers = ['ProTeam', 'CivicWorks', 'SwiftServe', 'Kenya Experts', 'UrbanFix', 'Coastline Pros'];
        $provider = $providers[abs(crc32($categoryId.'|svc|'.$seed)) % count($providers)];

        $formats = [
            "{$provider} — {$categoryName}",
            "{$categoryName} (same-week booking)",
            "Residential & commercial {$categoryName}",
            "Licensed {$categoryName} — {$provider}",
        ];

        return $formats[abs(crc32($categoryId.'|fmt|'.$seed)) % count($formats)];
    }

    private static function modelCode(string $categoryId, int $seed): string
    {
        $letters = 'ABCDEFGHJKLMNPRSTUVWXYZ';
        $a = $letters[abs(crc32($categoryId.'a'.$seed)) % strlen($letters)];
        $b = $letters[abs(crc32($categoryId.'b'.$seed)) % strlen($letters)];
        $num = abs(crc32($categoryId.'n'.$seed)) % 9000 + 100;

        return $a.$b.'-'.$num;
    }

    private static function specHint(string $categoryId, int $seed): ?string
    {
        $options = [
            (abs(crc32($categoryId.'x1')) % 480 + 20).'-litre',
            (abs(crc32($categoryId.'x2')) % 80 + 10).'-inch',
            (abs(crc32($categoryId.'x3')) % 20 + 2).'-pack',
            (abs(crc32($categoryId.'x4')) % 50 + 5).'-metre',
            null,
        ];

        return $options[abs(crc32($categoryId.'spec|'.$seed)) % count($options)];
    }
}