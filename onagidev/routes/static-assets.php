<?php

use Illuminate\Support\Facades\Route;

/*
| HostPinacle and similar setups use public_html/index.php only; hero JPEGs live in
| Laravel's public/ folder and may not be copied to the web root. These routes serve
| them (and favicon) so the landing hero works after deploy without extra docroot files.
*/

Route::get('/favicon.svg', function () {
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