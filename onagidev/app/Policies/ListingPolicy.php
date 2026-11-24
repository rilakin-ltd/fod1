<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->sellerProfile !== null;
    }

    public function view(User $user, Listing $listing): bool
    {
        return $user->isAdmin() || $listing->seller_profile_id === $user->sellerProfile?->id;
    }

    public function create(User $user): bool
    {
        return $user->sellerProfile?->isActive() ?? false;
    }

    public function update(User $user, Listing $listing): bool
    {
        return $user->isAdmin() || $listing->seller_profile_id === $user->sellerProfile?->id;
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