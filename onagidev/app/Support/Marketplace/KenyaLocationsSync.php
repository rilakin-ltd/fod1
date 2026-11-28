<?php

namespace App\Support\Marketplace;

use App\Models\Constituency;
use App\Models\County;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class KenyaLocationsSync
{
    /**
     * Import counties and constituencies from the JSON catalogue into the database.
     *
     * @return array{counties: int, constituencies: int}
     */
    public static function importFromJson(?string $path = null): array
    {
        $path = $path ?? config('marketplace.kenya_locations_path');

        if (! File::isFile($path)) {
            throw new \RuntimeException("Kenya locations file not found: {$path}");
        }

        /** @var array<string, mixed> $decoded */
        $decoded = json_decode(File::get($path), true, flags: JSON_THROW_ON_ERROR);
        $rows = $decoded['counties'] ?? [];

        $countyCount = 0;
        $constituencyCount = 0;

        foreach ($rows as $row) {
            $iebcCode = (string) ($row['code'] ?? '');
            $name = (string) ($row['name'] ?? '');
            if ($iebcCode === '' || $name === '') {
                continue;
            }

            $slug = self::countySlug($row);

            $county = County::query()->where('iebc_code', $iebcCode)->first()
                ?? County::query()->where('slug', $slug)->first()
                ?? new County;

            $county->fill([
                'iebc_code' => $iebcCode,
                'name' => $name,
                'slug' => $slug,
                'sort_order' => (int) $iebcCode,
                'is_active' => true,
            ]);
            $county->save();
            $countyCount++;

            foreach ($row['constituencies'] ?? [] as $constituencyRow) {
                $conCode = (string) ($constituencyRow['code'] ?? '');
                $conName = (string) ($constituencyRow['name'] ?? '');
                if ($conCode === '' || $conName === '') {
                    continue;
                }

                $conSlug = (string) ($constituencyRow['slug'] ?? Str::slug($conName));

                Constituency::query()->updateOrCreate(
                    ['iebc_code' => $conCode],
                    [
                        'county_id' => $county->id,
                        'name' => $conName,
                        'slug' => $conSlug,
                    ],
                );
                $constituencyCount++;
            }
        }

        return [
            'counties' => $countyCount,
            'constituencies' => $constituencyCount,
        ];
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private static function countySlug(array $row): string
    {
        $slug = (string) ($row['slug'] ?? Str::slug((string) ($row['name'] ?? '')));

        if ($slug === 'nairobi-city') {
            return 'nairobi';
        }

        return $slug;
    }
}