<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
| HostPinacle and similar setups use public_html/index.php only; hero JPEGs live in
| Laravel's public/ folder and may not be copied to the web root. These routes serve
| them (and favicon) so the landing hero works after deploy without extra docroot files.
*/

Route::get('/favicon.ico', function (Request $request) {
    $path = public_path('favicon.svg');

    if (config('domains.routing_enabled')
        && $request->getHost() === config('domains.marketplace')) {
        $path = public_path((string) config('marketplace.favicon', 'images/lunamart-favicon-32.png'));

        return response()->file($path, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    abort_unless(is_file($path), 404);

    return response()->file($path, [
        'Content-Type' => 'image/svg+xml',
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->name('static.favicon-ico');

Route::get('/favicon.svg', function (Request $request) {
    if (config('domains.routing_enabled')
        && $request->getHost() === config('domains.marketplace')) {
        $path = public_path((string) config('marketplace.favicon', 'images/lunamart-favicon-32.png'));

        return response()->file($path, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    $path = public_path('favicon.svg');
    abort_unless(is_file($path), 404);

    return response()->file($path, [
        'Content-Type' => 'image/svg+xml',
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->name('static.favicon');

Route::get('/landingpage/imgs/{filename}', function (string $filename) {
    $filename = basename($filename);
    if (! preg_match('/\.jpe?g$/i', $filename)) {
        abort(404);
    }

    $path = public_path('landingpage/imgs/'.$filename);
    abort_unless(is_file($path), 404);

    return response()->file($path, [
        'Content-Type' => 'image/jpeg',
        'Cache-Control' => 'public, max-age=31536000, immutable',
    ]);
})->where('filename', '.+')->name('static.landing-hero-image');

Route::get('/images/{filename}', function (string $filename) {
    $filename = basename($filename);
    if (! preg_match('/\.(png|jpe?g|svg|webp)$/i', $filename)) {
        abort(404);
    }

    $path = public_path('images/'.$filename);
    abort_unless(is_file($path), 404);

    $mime = match (strtolower(pathinfo($filename, PATHINFO_EXTENSION))) {
        'svg' => 'image/svg+xml',
        'webp' => 'image/webp',
        'jpg', 'jpeg' => 'image/jpeg',
        default => 'image/png',
    };

    return response()->file($path, [
        'Content-Type' => $mime,
        'Cache-Control' => 'public, max-age=31536000, immutable',
    ]);
})->where('filename', '.+')->name('static.public-image');