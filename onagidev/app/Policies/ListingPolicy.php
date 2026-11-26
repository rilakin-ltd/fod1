<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Listing;
use App\Models\User;
use App\Support\Marketplace\SellerAccess;

class ListingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->sellerWorkspace() !== null
            || $user->hasSellerAccess();
    }

    public function view(User $user, Listing $listing): bool
    {
        return $user->isAdmin() || SellerAccess::canManageListings($user, $listing->sellerProfile);
    }

    public function create(User $user): bool
    {
        $workspace = $user->sellerWorkspace();

        return $workspace?->isActive()
            && SellerAccess::canManageListings($user, $workspace);
    }

    public function update(User $user, Listing $listing): bool
    {
        return $user->isAdmin() || SellerAccess::canManageListings($user, $listing->sellerProfile);
    }

    public function delete(User $user, Listing $listing): bool
    {
        return $this->update($user, $listing);
    }

    public function moderate(User $user): bool
    {
        return $user->role === UserRole::Admin;
    }
}