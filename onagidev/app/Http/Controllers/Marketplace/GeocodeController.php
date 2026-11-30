<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Support\Marketplace\NominatimClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GeocodeController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $query = mb_substr(trim((string) $request->query('q', '')), 0, 120);

        return response()->json([
            'results' => NominatimClient::search($query),
        ]);
    }

    public function reverse(Request $request): JsonResponse
    {
        $lat = $request->float('lat');
        $lng = $request->float('lng');

        $result = NominatimClient::reverse($lat, $lng);

        if ($result === null) {
            return response()->json(['message' => 'Could not resolve this location.'], 422);
        }

        return response()->json(['result' => $result]);
    }
}