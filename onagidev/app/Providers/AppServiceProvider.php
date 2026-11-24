<?php

namespace App\Providers;

use App\Models\Listing;
use App\Policies\ListingPolicy;
use App\Support\Marketplace\InboxStats;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Listing::class, ListingPolicy::class);

        if (config('app.url')) {
            URL::forceRootUrl(config('app.url'));
        }

        View::composer(['marketplace.partials.header', 'marketplace.partials.mobile-nav'], function ($view) {
            $user = auth()->user();
            $view->with('inboxUnreadCount', $user ? InboxStats::unreadCount($user) : 0);
        });
    }
}
