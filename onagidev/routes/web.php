<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landingpage/index', ['seoPage' => 'home']);
});

Route::get('/about', function () {
    return view('landingpage/about', ['seoPage' => 'about']);
});

Route::get('/sitemap.xml', function () {
    return response()
        ->view('landingpage.sitemap')
        ->header('Content-Type', 'application/xml');
});

Route::get('/robots.txt', function () {
    $content = implode("\n", [
        'User-agent: *',
        'Allow: /',
        '',
        'Sitemap: ' . url('/sitemap.xml'),
    ]);

    return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
});
