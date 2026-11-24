<?php

use Illuminate\Support\Facades\Route;

Route::name('landing.')->group(function () {
    Route::get('/', function () {
        return view('landingpage.index', ['seoPage' => 'home']);
    })->name('home');

    Route::get('/about', function () {
        return view('landingpage.about', ['seoPage' => 'about']);
    })->name('about');

    Route::get('/sitemap.xml', function () {
        return response()
            ->view('landingpage.sitemap')
            ->header('Content-Type', 'application/xml');
    })->name('sitemap');

    Route::get('/robots.txt', function () {
        $sitemap = rtrim(config('domains.landing_url'), '/') . '/sitemap.xml';
        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            '',
            'Sitemap: ' . $sitemap,
        ]);

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    })->name('robots');
});