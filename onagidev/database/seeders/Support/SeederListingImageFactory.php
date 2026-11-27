<?php

namespace Database\Seeders\Support;

use App\Models\Listing;
use App\Models\ListingImage;
use App\Services\Marketplace\CategoryCatalogue;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SeederListingImageFactory
{
    /** @var array<string, list<array<string, mixed>>> */
    private static array $searchCache = [];

    /** @var list<string>|null */
    private static ?array $forcedSearchQueries = null;

    /** @var list<string> */
    private const TITLE_PREFIXES = [
        'Premium', 'Budget', 'Certified', 'Local', 'Imported', 'Handpicked', 'Wholesale', 'Clearance',
        'New arrival', 'Popular', 'Limited', 'Refurbished', 'Pro-grade', 'Eco-friendly', 'Compact',
    ];

    public static function attachWithSearchQuery(Listing $listing, string $query, int $imageCount = 1): void
    {
        self::$forcedSearchQueries = array_values(array_filter([trim($query)]));
        try {
            self::attach($listing, $imageCount);
        } finally {
            self::$forcedSearchQueries = null;
        }
    }

    public static function attach(Listing $listing, int $imageCount = 1): void
    {
        $imageCount = max(1, min(3, $imageCount));
        $catalogue = app(CategoryCatalogue::class);

        $listing->images()->each(function (ListingImage $image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
        });

        $usedUrls = [];

        for ($i = 0; $i < $imageCount; $i++) {
            $path = self::fetchRelevantPhoto($listing, $catalogue, $i, $usedUrls)
                ?? self::writeGradientPlaceholder($listing, $i);

            if ($path === null) {
                continue;
            }

            ListingImage::query()->create([
                'listing_id' => $listing->id,
                'path' => $path,
                'sort_order' => $i,
                'is_cover' => $i === 0,
            ]);
        }
    }

    /**
     * @param  list<string>  $usedUrls
     */
    private static function fetchRelevantPhoto(
        Listing $listing,
        CategoryCatalogue $catalogue,
        int $index,
        array &$usedUrls,
    ): ?string {
        foreach (self::searchQueries($listing, $catalogue) as $query) {
            $results = self::searchOpenverse($query);
            if ($results === []) {
                continue;
            }

            $pick = self::pickResult($results, $listing, $index, $usedUrls);
            if ($pick === null) {
                continue;
            }

            $binary = self::downloadImage($pick['url']);
            if ($binary === null) {
                continue;
            }

            $usedUrls[] = $pick['url'];

            $relative = sprintf(
                'marketplace/listings/%d/relevant-%d-%s.jpg',
                $listing->id,
                $index,
                Str::lower(Str::random(6))
            );

            Storage::disk('public')->put($relative, $binary);

            return $relative;
        }

        return null;
    }

    /**
     * @return list<string>
     */
    private static function searchQueries(Listing $listing, CategoryCatalogue $catalogue): array
    {
        if (self::$forcedSearchQueries !== null && self::$forcedSearchQueries !== []) {
            return self::$forcedSearchQueries;
        }

        $queries = [];
        $categoryId = (string) ($listing->category_id ?? '');

        if ($categoryId !== '') {
            $leafName = $catalogue->categoryName($categoryId);
            if ($leafName && ! $catalogue->isOtherLeaf($categoryId) && ! self::isWeakLabel($leafName)) {
                $queries[] = self::sanitizeQuery($leafName);
            }

            $ancestors = $catalogue->ancestorIdsIncludingSelf($categoryId);
            if (count($ancestors) >= 2) {
                $parentId = $ancestors[count($ancestors) - 2];
                $parentName = $catalogue->categoryName($parentId);
                if ($parentName && ! self::isWeakLabel($parentName)) {
                    $queries[] = self::sanitizeQuery($parentName);
                }
            }

            if ($ancestors !== []) {
                $rootName = $catalogue->categoryName($ancestors[0]);
                if ($rootName) {
                    $queries[] = self::sanitizeQuery($rootName);
                }
            }

            $tail = Str::headline(str_replace('.', ' ', (string) Str::of($categoryId)->afterLast('.')));
            if ($tail !== '' && ! self::isWeakLabel($tail)) {
                $queries[] = self::sanitizeQuery($tail);
            }
        }

        $queries[] = self::sanitizeQuery(self::stripTitleAdjectives($listing->title));

        return array_values(array_unique(array_filter($queries)));
    }

    private static function isWeakLabel(string $label): bool
    {
        $normalized = mb_strtolower(trim($label));

        return $normalized === ''
            || str_contains($normalized, 'other')
            || $normalized === 'specify';
    }

    private static function sanitizeQuery(string $query): string
    {
        $query = preg_replace('/\([^)]*\)/', '', $query) ?? $query;
        $query = preg_replace('/\s+/', ' ', trim($query)) ?? $query;

        return Str::limit($query, 80, '');
    }

    private static function stripTitleAdjectives(string $title): string
    {
        foreach (self::TITLE_PREFIXES as $prefix) {
            if (str_starts_with($title, $prefix.' ')) {
                return substr($title, strlen($prefix) + 1);
            }
        }

        return $title;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private static function searchOpenverse(string $query): array
    {
        $key = mb_strtolower(trim($query));
        if ($key === '') {
            return [];
        }

        if (isset(self::$searchCache[$key])) {
            return self::$searchCache[$key];
        }

        try {
            $response = Http::timeout(25)
                ->retry(2, 250)
                ->withHeaders([
                    'User-Agent' => 'FODM-Marketplace/1.0 (https://onagidev.net; admin@onagidev.net)',
                ])
                ->get('https://api.openverse.engineering/v1/images/', [
                    'q' => $query,
                    'page_size' => 20,
                    'mature' => 'false',
                    'license' => 'cc0,pdm,by,by-sa',
                ]);

            if (! $response->successful()) {
                self::$searchCache[$key] = [];

                return [];
            }

            $results = array_values(array_filter(
                $response->json('results') ?? [],
                fn ($row) => is_array($row) && ! empty($row['url'])
            ));

            self::$searchCache[$key] = $results;

            return $results;
        } catch (\Throwable) {
            self::$searchCache[$key] = [];

            return [];
        }
    }

    /**
     * @param  list<array<string, mixed>>  $results
     * @param  list<string>  $usedUrls
     * @return array<string, mixed>|null
     */
    private static function pickResult(array $results, Listing $listing, int $index, array $usedUrls): ?array
    {
        $count = count($results);
        if ($count === 0) {
            return null;
        }

        $start = abs(crc32($listing->id.'|'.$listing->category_id.'|'.$index)) % $count;

        for ($offset = 0; $offset < $count; $offset++) {
            $candidate = $results[($start + $offset) % $count];
            $url = (string) ($candidate['url'] ?? '');
            if ($url !== '' && ! in_array($url, $usedUrls, true)) {
                return $candidate;
            }
        }

        return $results[$start] ?? null;
    }

    private static function downloadImage(string $url): ?string
    {
        try {
            $response = Http::timeout(35)
                ->retry(2, 300)
                ->withHeaders([
                    'User-Agent' => 'FODM-Marketplace/1.0 (https://onagidev.net; admin@onagidev.net)',
                ])
                ->get($url);

            if (! $response->successful()) {
                return null;
            }

            $type = (string) $response->header('Content-Type');
            if ($type !== '' && ! str_contains($type, 'image')) {
                return null;
            }

            $binary = $response->body();
            if ($binary === '' || strlen($binary) < 1500) {
                return null;
            }

            return $binary;
        } catch (\Throwable) {
            return null;
        }
    }

    public static function resetSearchCache(): void
    {
        self::$searchCache = [];
    }

    private static function writeGradientPlaceholder(Listing $listing, int $index): ?string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return null;
        }

        $width = 960;
        $height = 720;
        $image = imagecreatetruecolor($width, $height);
        if ($image === false) {
            return null;
        }

        $hash = md5($listing->category_id.'|'.$listing->id.'|'.$index);
        $r1 = hexdec(substr($hash, 0, 2));
        $g1 = hexdec(substr($hash, 2, 2));
        $b1 = hexdec(substr($hash, 4, 2));
        $r2 = hexdec(substr($hash, 6, 2));
        $g2 = hexdec(substr($hash, 8, 2));
        $b2 = hexdec(substr($hash, 10, 2));

        for ($y = 0; $y < $height; $y++) {
            $t = $y / max(1, $height - 1);
            $r = (int) ($r1 + ($r2 - $r1) * $t);
            $g = (int) ($g1 + ($g2 - $g1) * $t);
            $b = (int) ($b1 + ($b2 - $b1) * $t);
            $color = imagecolorallocate($image, $r, $g, $b);
            imageline($image, 0, $y, $width, $y, $color);
        }

        ob_start();
        $written = imagejpeg($image, null, 88);
        imagedestroy($image);
        if (! $written) {
            ob_end_clean();

            return null;
        }

        $binary = ob_get_clean();
        if ($binary === false || $binary === '') {
            return null;
        }

        $relative = sprintf(
            'marketplace/listings/%d/placeholder-%d-%s.jpg',
            $listing->id,
            $index,
            Str::lower(Str::random(6))
        );

        Storage::disk('public')->put($relative, $binary);

        return $relative;
    }
}