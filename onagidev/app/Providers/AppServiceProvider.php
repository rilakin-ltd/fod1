<?php

namespace App\Providers;

use App\Events\Marketplace\ConversationMessageSent;
use App\Listeners\Marketplace\NotifySellerOfInboxMessage;
use App\Models\Listing;
use App\Policies\ListingPolicy;
use App\Services\Marketplace\CategoryCatalogue;
use App\Services\Marketplace\CategoryCatalogueValidator;
use App\Services\Marketplace\CategoryFormResolver;
use App\Services\Marketplace\ListingCatalogueAttributesValidator;
use App\Support\Marketplace\InboxStats;
use App\Support\PhoneCountryCatalog;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Event;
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
        $this->app->singleton(CategoryCatalogueValidator::class);
        $this->app->singleton(CategoryFormResolver::class);
        $this->app->singleton(CategoryCatalogue::class);
        $this->app->singleton(ListingCatalogueAttributesValidator::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('marketplace.partials.pagination');
        Paginator::defaultSimpleView('marketplace.partials.pagination');

        Broadcast::routes(['middleware' => ['web', 'auth']]);

        Gate::policy(Listing::class, ListingPolicy::class);

        Event::listen(ConversationMessageSent::class, NotifySellerOfInboxMessage::class);

        // Only pin APP_URL when generating URLs from Artisan (emails, queue). Web requests
        // should use the current host so OAuth and links work on onagidev.net vs localhost.
        if (app()->runningInConsole() && config('app.url')) {
            URL::forceRootUrl(config('app.url'));
        }

        View::composer(['marketplace.partials.header', 'marketplace.partials.mobile-nav'], function ($view) {
            $user = auth()->user();
            $view->with('inboxUnreadCount', $user ? InboxStats::unreadCount($user) : 0);
        });

        View::composer([
            'marketplace.partials.phone-field',
            'marketplace.partials.phone-country-picker-script',
        ], function ($view) {
            $catalog = app(PhoneCountryCatalog::class);
            $view->with('phoneCountries', $catalog->countries());
            $view->with('phoneDefaultCountry', $catalog->defaultCountryCode());
        });
    }
}
