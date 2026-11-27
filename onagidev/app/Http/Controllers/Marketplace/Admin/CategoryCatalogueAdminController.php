<?php

namespace App\Http\Controllers\Marketplace\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Services\Marketplace\CategoryCatalogue;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryCatalogueAdminController extends Controller
{
    public function index(Request $request, CategoryCatalogue $catalogue): View
    {
        $q = $request->string('q')->trim()->toString();
        $searchResults = $q !== '' ? $catalogue->searchNodes($q) : [];

        $roots = [];
        foreach ($catalogue->index()['roots'] as $rootId) {
            $node = $catalogue->node($rootId);
            if ($node) {
                $roots[] = [
                    'id' => $rootId,
                    'name' => (string) ($node['name'] ?? $rootId),
                    'slug' => $node['slug'] ?? null,
                    'active' => (bool) ($node['active'] ?? true),
                    'child_count' => count($node['child_ids'] ?? []),
                ];
            }
        }

        usort($roots, fn (array $a, array $b) => strcasecmp($a['name'], $b['name']));

        return view('marketplace.admin.categories.index', [
            'snapshot' => $catalogue->adminCatalogueSnapshot(),
            'roots' => $roots,
            'searchQuery' => $q,
            'searchResults' => $searchResults,
        ]);
    }

    public function show(string $id, CategoryCatalogue $catalogue): View
    {
        $node = $catalogue->node($id);
        abort_unless($node !== null, 404);

        $children = [];
        foreach ($node['child_ids'] ?? [] as $childId) {
            $child = $catalogue->node($childId);
            if (! $child) {
                continue;
            }
            $children[] = $catalogue->navigationPayload($child, withCounts: false);
        }

        usort($children, fn (array $a, array $b) => strcasecmp($a['name'], $b['name']));

        $aliases = $catalogue->index()['aliases_by_parent'][$id] ?? [];

        $breadcrumb = [];
        foreach ($catalogue->ancestorIdsIncludingSelf($id) as $ancestorId) {
            $ancestor = $catalogue->node($ancestorId);
            $breadcrumb[] = [
                'id' => $ancestorId,
                'name' => (string) ($ancestor['name'] ?? $ancestorId),
            ];
        }

        $form = $catalogue->formForCategory($id);
        $listingCounts = [
            'all' => Listing::query()->where('category_id', $id)->count(),
            'published' => Listing::query()->publicCatalog()->where('category_id', $id)->count(),
            'subtree_published' => $catalogue->publishedListingCountForNode($id),
        ];

        return view('marketplace.admin.categories.show', [
            'nodeId' => $id,
            'node' => $node,
            'children' => $children,
            'aliases' => $aliases,
            'breadcrumb' => $breadcrumb,
            'form' => $form,
            'listingCounts' => $listingCounts,
        ]);
    }
}