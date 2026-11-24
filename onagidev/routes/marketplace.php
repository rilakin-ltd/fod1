<?php

use App\Http\Controllers\Marketplace\HomeController;
use App\Http\Controllers\Marketplace\ListingBrowseController;
use App\Http\Controllers\Marketplace\PageController;
use Illuminate\Support\Facades\Route;

Route::name('marketplace.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('/products', [ListingBrowseController::class, 'index'])->name('products.index');
    Route::get('/categories', [ListingBrowseController::class, 'categories'])->name('categories.index');
    Route::get('/categories/{slug}', [ListingBrowseController::class, 'category'])->name('categories.show');
    Route::get('/products/{slug}', [ListingBrowseController::class, 'show'])->name('products.show');

    Route::get('/shops', [ListingBrowseController::class, 'shops'])->name('shops.index');
    Route::get('/shops/{slug}', [ListingBrowseController::class, 'shop'])->name('shops.show');

    Route::get('/locations', [ListingBrowseController::class, 'locations'])->name('locations.index');

    Route::get('/page/{slug}', [PageController::class, 'show'])->name('pages.show');

    Route::view('/register', 'marketplace.auth.placeholder', [
        'title' => 'Create account',
        'heading' => 'Registration',
        'message' => 'Account registration will be available in the next development phase.',
    ])->name('register');

    Route::view('/login', 'marketplace.auth.placeholder', [
        'title' => 'Sign in',
        'heading' => 'Sign in',
        'message' => 'Authentication will be available in the next development phase.',
    ])->name('login');

    Route::view('/sell', 'marketplace.auth.placeholder', [
        'title' => 'Post a product',
        'heading' => 'Post a product',
        'message' => 'Seller onboarding and listing tools are coming soon.',
    ])->name('sell');
});