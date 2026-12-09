<?php

namespace App\Services\Marketplace;

use App\Models\SellerProfile;
use App\Models\User;
use App\Notifications\Marketplace\SellerShopCreatedNotification;
use App\Notifications\Marketplace\WelcomeAccountNotification;

class AccountLifecycleNotifier
{
    public function welcomeNewAccount(User $user): void
    {
        $user->notify(new WelcomeAccountNotification);
    }

    public function sellerShopCreated(User $user, SellerProfile $sellerProfile, bool $activeImmediately): void
    {
        $user->notify(new SellerShopCreatedNotification($sellerProfile, $activeImmediately));
    }
}