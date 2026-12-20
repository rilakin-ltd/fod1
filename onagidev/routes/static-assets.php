<?php

use App\Http\Controllers\StaticAssetController;
use Illuminate\Support\Facades\Route;

/*
| HostPinacle uses public_html/index.php only. These routes serve public/ assets when
| symlinks are missing and remain route-cacheable (no closures).
*/

Route::get('/favicon.ico', [StaticAssetController::class, 'faviconIco'])->name('static.favicon-ico');
Route::get('/favicon.svg', [StaticAssetController::class, 'faviconSvg'])->name('static.favicon');
Route::get('/landingpage/imgs/{filename}', [StaticAssetController::class, 'landingHeroImage'])
    ->where('filename', '.+')
    ->name('static.landing-hero-image');
Route::get('/images/{filename}', [StaticAssetController::class, 'publicImage'])
    ->where('filename', '.+')
    ->name('static.public-image');