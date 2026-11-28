<?php

namespace App\Support\Marketplace;

use Illuminate\Support\Facades\Http;

class NominatimClient
{
    private const BASE = 'https://nominatim.openstreetmap.org';

    /**
     * @return list<array{display_name: string, lat: float, lon: float, name: string|null}>
     */
    public static function search(string $query, ?string $country = 'ke'): array
    {
        $query = trim($query);
        if ($query === '') {
            return [];
        }

        $response = Http::withHeaders([
            'User-Agent' => config('marketplace.geocoding_user_agent'),
            'Accept-Language' => 'en',
        ])->get(self::BASE.'/search', [
            'q' => $query,
            'format' => 'json',
            'limit' => 8,
            'countrycodes' => $country,
            'addressdetails' => 1,
        ]);

        if (! $response->successful()) {
            return [];
        }

        /** @var list<array<string, mixed>> $rows */
        $rows = $response->json();

        return array_values(array_map(function (array $row) {
            $name = self::placeName($row);

            return [
                'display_name' => (string) ($row['display_name'] ?? $name),
                'name' => $name,
                'lat' => (float) ($row['lat'] ?? 0),
                'lon' => (float) ($row['lon'] ?? 0),
            ];
        }, $rows));
    }

    /**
     * @return array{display_name: string, name: string|null, lat: float, lon: float}|null
     */
    public static function reverse(float $lat, float $lng): ?array
    {
        $response = Http::withHeaders([
            'User-Agent' => config('marketplace.geocoding_user_agent'),
            'Accept-Language' => 'en',
        ])->get(self::BASE.'/reverse', [
            'lat' => $lat,
            'lon' => $lng,
            'format' => 'json',
            'addressdetails' => 1,
            'zoom' => 18,
        ]);

        if (! $response->successful()) {
            return null;
        }

        /** @var array<string, mixed> $row */
        $row = $response->json();
        $name = self::placeName($row);

        return [
            'display_name' => (string) ($row['display_name'] ?? $name ?? ''),
            'name' => $name,
            'lat' => (float) ($row['lat'] ?? $lat),
            'lon' => (float) ($row['lon'] ?? $lng),
        ];
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private static function placeName(array $row): ?string
    {
        $address = $row['address'] ?? null;
        if (is_array($address)) {
            foreach (['building', 'commercial', 'retail', 'amenity', 'shop', 'office', 'name'] as $key) {
                if (! empty($address[$key])) {
                    return (string) $address[$key];
                }
            }
        }

        $name = $row['name'] ?? null;

        return $name !== null && $name !== '' ? (string) $name : null;
    }
}