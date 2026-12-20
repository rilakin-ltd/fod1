<?php

use App\Http\Controllers\Marketplace\AccountController;
use App\Http\Controllers\Marketplace\Api\CategoryCatalogueController;
use App\Http\Controllers\Marketplace\Api\ListingCatalogueController;
use App\Http\Controllers\Marketplace\EnquiryController;
use App\Http\Controllers\Marketplace\GeocodeController;
use App\Http\Controllers\Marketplace\FavouriteController;
use App\Http\Controllers\Marketplace\InboxAttachmentController;
use App\Http\Controllers\Marketplace\InboxController;
use App\Http\Controllers\Marketplace\Admin\CategoryCatalogueAdminController;
use App\Http\Controllers\Marketplace\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Marketplace\Admin\ListingModerationController;
use App\Http\Controllers\Marketplace\Auth\EmailOtpVerificationController;
use App\Http\Controllers\Marketplace\Auth\GoogleAuthController;
use App\Http\Controllers\Marketplace\Auth\LoginController;
use App\Http\Controllers\Marketplace\Auth\RegisterController;
use App\Http\Controllers\Marketplace\HomeController;
use App\Http\Controllers\Marketplace\ListingBrowseController;
use App\Http\Controllers\Marketplace\PageController;
use App\Http\Controllers\Marketplace\SellController;
use App\Http\Controllers\Marketplace\SellerReviewController;
use App\Http\Controllers\Marketplace\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Marketplace\Seller\ListingController as SellerListingController;
use App\Http\Controllers\Marketplace\Seller\ShopBrandingController;
use App\Http\Controllers\Marketplace\Seller\TeamController;
use App\Http\Controllers\Marketplace\Seller\WorkspaceController;
use App\Http\Controllers\Deploy\RunController;
use App\Http\Controllers\Marketplace\SellerOnboardingController;
use App\Support\Marketplace\MarketplaceSeo;
use Illuminate\Support\Facades\Route;

// Production apex hosts marketplace at /, not /marketplace (local XAMPP uses the prefix instead).
if (config('domains.routing_enabled')) {
    Route::get('/marketplace/{path?}', function (?string $path = null) {
        $path = trim((string) $path, '/');

        return redirect($path === '' ? '/' : '/'.$path, 301);
    })->where('path', '.*');
}

Route::name('marketplace.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('/robots.txt', function () {
        $sitemap = route('marketplace.sitemap', absolute: true);
        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            '',
            'Sitemap: '.$sitemap,
        ]);

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    })->name('robots');

    Route::get('/sitemap.xml', function () {
        $urls = MarketplaceSeo::sitemapEntries();
        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];
        foreach ($urls as $entry) {
            $loc = htmlspecialchars($entry['url'], ENT_XML1 | ENT_COMPAT, 'UTF-8');
            $lines[] = '  <url><loc>'.$loc.'</loc></url>';
        }
        $lines[] = '</urlset>';

        return response(implode("\n", $lines), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    })->name('sitemap');

    Route::get('/products', [ListingBrowseController::class, 'index'])->name('products.index');
    Route::get('/products/results', [ListingBrowseController::class, 'results'])
        ->middleware('throttle:90,1')
        ->name('products.results');
    Route::get('/products/filters', [ListingBrowseController::class, 'filters'])->name('products.filters');
    Route::get('/categories', [ListingBrowseController::class, 'categories'])->name('categories.index');
    Route::get('/categories/{slug}', [ListingBrowseController::class, 'category'])->name('categories.show');
    Route::get('/products/{slug}', [ListingBrowseController::class, 'show'])->name('products.show');

    Route::get('/shops', [ListingBrowseController::class, 'shops'])->name('shops.index');
    Route::get('/shops/{slug}', function (string $slug) {
        return redirect()->route('marketplace.shops.show', $slug, 301);
    })->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*');

    Route::get('/locations', [ListingBrowseController::class, 'locations'])->name('locations.index');

    Route::prefix('api')->name('api.')->middleware('throttle:120,1')->group(function () {
        Route::get('/categories', [CategoryCatalogueController::class, 'index'])->name('categories.index');
        Route::get('/categories/{id}/children', [CategoryCatalogueController::class, 'children'])
            ->where('id', '.*')
            ->name('categories.children');
        Route::get('/categories/{id}/form', [CategoryCatalogueController::class, 'form'])
            ->where('id', '.*')
            ->name('categories.form');
        Route::get('/listings', [ListingCatalogueController::class, 'index'])->name('listings.index');
    });

    Route::get('/page/{slug}', [PageController::class, 'show'])->name('pages.show');

    Route::middleware('guest')->group(function () {
        Route::get('/register', [RegisterController::class, 'create'])->name('register');
        Route::post('/register', [RegisterController::class, 'store'])
            ->middleware('throttle:8,1')
            ->name('register.store');
        Route::get('/login', [LoginController::class, 'create'])->name('login');
        Route::post('/login', [LoginController::class, 'store'])->name('login.store');
        Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
            ->middleware('throttle:20,1')
            ->name('auth.google.redirect');
    });

    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
        ->middleware('throttle:20,1')
        ->name('auth.google.callback');

    Route::get('/verify-email', [EmailOtpVerificationController::class, 'show'])->name('verify-email');
    Route::post('/verify-email', [EmailOtpVerificationController::class, 'store'])
        ->middleware('throttle:8,1')
        ->name('verify-email.store');
    Route::post('/verify-email/resend', [EmailOtpVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verify-email.resend');
    Route::post('/verify-email/cancel', [EmailOtpVerificationController::class, 'cancel'])->name('verify-email.cancel');

    Route::middleware(['auth', 'marketplace.email_verified'])->group(function () {
        Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
        Route::get('/account', [AccountController::class, 'show'])->name('account');
        Route::get('/account/edit', [AccountController::class, 'edit'])->name('account.edit');
        Route::post('/account/details', [AccountController::class, 'updateDetails'])->name('account.details.update');
        Route::post('/account/password', [AccountController::class, 'updatePassword'])->name('account.password.update');
        Route::post('/account/profile-photos', [AccountController::class, 'updateProfilePhotos'])->name('account.profile-photos.update');
        Route::post('/account/phone', [AccountController::class, 'updatePhone'])->name('account.phone.update');
        Route::get('/seller/onboarding', [SellerOnboardingController::class, 'create'])->name('seller.onboarding');
        Route::post('/seller/onboarding', [SellerOnboardingController::class, 'store'])->name('seller.onboarding.store');

        Route::middleware('throttle:20,1')->prefix('geocode')->name('geocode.')->group(function () {
            Route::get('/search', [GeocodeController::class, 'search'])->name('search');
            Route::get('/reverse', [GeocodeController::class, 'reverse'])->name('reverse');
        });
        Route::get('/sell', SellController::class)->name('sell');

        Route::get('/saved', [FavouriteController::class, 'index'])->name('saved.index');
        Route::post('/favourites/{listing}', [FavouriteController::class, 'toggle'])->name('favourites.toggle');

        Route::get('/inbox/attachments/{attachment}', [InboxAttachmentController::class, 'show'])
            ->middleware('throttle:120,1')
            ->name('inbox.attachments.show');

        Route::get('/inbox', [InboxController::class, 'index'])->name('inbox.index');
        Route::get('/inbox/summary/poll', [InboxController::class, 'pollInboxSummary'])->name('inbox.summary.poll');
        Route::get('/inbox/unread/poll', [InboxController::class, 'pollUnreadCount'])->name('inbox.unread.poll');
        Route::get('/inbox/{conversation}', [InboxController::class, 'show'])->name('inbox.show');
        Route::get('/inbox/{conversation}/messages/poll', [InboxController::class, 'pollMessages'])->name('inbox.messages.poll');
        Route::post('/inbox/{conversation}/typing', [InboxController::class, 'pulseTyping'])->name('inbox.typing');
        Route::post('/inbox/{conversation}/messages', [InboxController::class, 'storeMessage'])
            ->middleware('throttle:40,1')
            ->name('inbox.messages.store');
        Route::post('/inbox/{conversation}/archive', [InboxController::class, 'archive'])->name('inbox.archive');

        Route::post('/products/{slug}/enquiry', [EnquiryController::class, 'store'])
            ->middleware('throttle:15,1')
            ->name('products.enquiry');

        Route::post('/{sellerProfile}/review', [SellerReviewController::class, 'store'])
            ->name('shops.reviews.store')
            ->middleware('throttle:10,1')
            ->where('sellerProfile', '[a-z0-9]+(?:-[a-z0-9]+)*');

        Route::middleware('seller.active')->prefix('seller')->name('seller.')->group(function () {
            Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');
            Route::get('/branding', [ShopBrandingController::class, 'edit'])->name('branding.edit');
            Route::post('/branding', [ShopBrandingController::class, 'update'])->name('branding.update');
            Route::get('/team', [TeamController::class, 'index'])->name('team.index');
            Route::post('/team', [TeamController::class, 'store'])->name('team.store');
            Route::delete('/team/{member}', [TeamController::class, 'destroy'])->name('team.destroy');
            Route::post('/workspace', [WorkspaceController::class, 'switch'])->name('workspace.switch');
            Route::get('/listings', [SellerListingController::class, 'index'])->name('listings.index');
            Route::get('/listings/create', [SellerListingController::class, 'create'])->name('listings.create');
            Route::post('/listings', [SellerListingController::class, 'store'])->name('listings.store');
            Route::get('/listings/{listing}/edit', [SellerListingController::class, 'edit'])->name('listings.edit');
            Route::put('/listings/{listing}', [SellerListingController::class, 'update'])->name('listings.update');
            Route::delete('/listings/{listing}', [SellerListingController::class, 'destroy'])->name('listings.destroy');
            Route::post('/listings/{listing}/submit', [SellerListingController::class, 'submit'])->name('listings.submit');
            Route::post('/listings/{listing}/sold', [SellerListingController::class, 'markSold'])->name('listings.sold');
            Route::delete('/listings/{listing}/images/{image}', [SellerListingController::class, 'destroyImage'])->name('listings.images.destroy');
        });

        Route::prefix('admin')->name('admin.')->middleware('marketplace.admin')->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::get('/categories', [CategoryCatalogueAdminController::class, 'index'])->name('categories.index');
            Route::get('/categories/{id}', [CategoryCatalogueAdminController::class, 'show'])
                ->where('id', '.*')
                ->name('categories.show');
            Route::get('/listings/pending', [ListingModerationController::class, 'index'])->name('listings.pending');
            Route::post('/listings/{listing}/approve', [ListingModerationController::class, 'approve'])->name('listings.approve');
            Route::post('/listings/{listing}/reject', [ListingModerationController::class, 'reject'])->name('listings.reject');
        });
    });

    Route::post('/_deploy/run', RunController::class)
        ->middleware('throttle:5,1')
        ->name('deploy.run');

    /*
    | Public storefront - must stay last (single-segment seller slug).
    | e.g. /marketplace/tech-solutions-ke or https://onagidev.net/tech-solutions-ke
    */
    Route::get('/{slug}', [ListingBrowseController::class, 'shop'])
        ->name('shops.show')
        ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*');
});