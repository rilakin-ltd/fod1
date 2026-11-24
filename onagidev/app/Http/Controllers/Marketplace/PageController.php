<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PageController extends Controller
{
    public function show(string $slug): View
    {
        $page = config("marketplace.static_pages.{$slug}");
        if (! $page) {
            throw new NotFoundHttpException();
        }

        return view('marketplace.pages.static', [
            'slug' => $slug,
            'page' => $page,
        ]);
    }
}