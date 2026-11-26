<?php

namespace App\Http\Controllers\Marketplace\Api;

use App\Http\Controllers\Controller;
use App\Services\Marketplace\CategoryCatalogue;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CategoryCatalogueController extends Controller
{
    public function index(Request $request, CategoryCatalogue $catalogue): JsonResponse
    {
        $listingType = $this->listingTypeQuery($request);

        return response()->json([
            'catalogue_version' => $catalogue->catalogueVersion(),
            'sha256' => $catalogue->sha256(),
            'categories' => $catalogue->rootsForApi($listingType, withCounts: false),
        ]);
    }

    public function children(string $id, Request $request, CategoryCatalogue $catalogue): JsonResponse
    {
        if (! $catalogue->node($id)) {
            throw new NotFoundHttpException();
        }

        $listingType = $this->listingTypeQuery($request);

        return response()->json([
            'parent_id' => $id,
            'children' => $catalogue->childrenForApi($id, $listingType, withCounts: false),
        ]);
    }

    private function listingTypeQuery(Request $request): ?string
    {
        $filter = $request->string('listing_type')->toString();

        return in_array($filter, ['product', 'service'], true) ? $filter : null;
    }

    public function form(string $id, CategoryCatalogue $catalogue): JsonResponse
    {
        $form = $catalogue->formForCategory($id);
        if (! $form) {
            throw new NotFoundHttpException();
        }

        return response()->json($form);
    }
}