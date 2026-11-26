<?php

namespace App\Support\Marketplace;

use App\Enums\SellerMemberRole;
use App\Enums\SellerStatus;
use App\Models\SellerProfile;
use App\Models\SellerProfileMember;
use App\Models\User;

class SellerAccess
{
    public static function workspace(User $user): ?SellerProfile
    {
        $sessionId = session('seller_workspace_id');
        if ($sessionId && self::canAccess($user, (int) $sessionId)) {
            return SellerProfile::query()->find($sessionId);
        }

        if ($user->sellerProfile) {
            session(['seller_workspace_id' => $user->sellerProfile->id]);

            return $user->sellerProfile;
        }

        $membership = $user->sellerProfileMemberships()
            ->with('sellerProfile')
            ->whereHas('sellerProfile', fn ($q) => $q->where('status', SellerStatus::Active))
            ->first();

        if ($membership?->sellerProfile) {
            session(['seller_workspace_id' => $membership->seller_profile_id]);

            return $membership->sellerProfile;
        }

        return null;
    }

    public static function canAccess(User $user, int $sellerProfileId): bool
    {
        if ($user->sellerProfile?->id === $sellerProfileId) {
            return true;
        }

        return SellerProfileMember::query()
            ->where('seller_profile_id', $sellerProfileId)
            ->where('user_id', $user->id)
            ->exists();
    }

    public static function isOwner(User $user, SellerProfile $profile): bool
    {
        return $profile->user_id === $user->id;
    }

    public static function memberRole(User $user, SellerProfile $profile): ?SellerMemberRole
    {
        if (self::isOwner($user, $profile)) {
            return null;
        }

        return SellerProfileMember::query()
            ->where('seller_profile_id', $profile->id)
            ->where('user_id', $user->id)
            ->value('role');
    }

    public static function canManageBranding(User $user, SellerProfile $profile): bool
    {
        if (! self::canAccess($user, $profile->id)) {
            return false;
        }

        if (self::isOwner($user, $profile)) {
            return true;
        }

        $role = self::memberRole($user, $profile);

        return $role?->canManageBranding() ?? false;
    }

    public static function canManageTeam(User $user, SellerProfile $profile): bool
    {
        return self::isOwner($user, $profile);
    }

    public static function canManageListings(User $user, SellerProfile $profile): bool
    {
        if (! self::canAccess($user, $profile->id)) {
            return false;
        }

        if (self::isOwner($user, $profile)) {
            return true;
        }

        $role = self::memberRole($user, $profile);

        return $role?->canManageListings() ?? false;
    }

    /**
     * @return \Illuminate\Support\Collection<int, SellerProfile>
     */
    public static function accessibleProfiles(User $user)
    {
        $owned = $user->sellerProfile ? collect([$user->sellerProfile]) : collect();

        $memberProfiles = SellerProfile::query()
            ->whereIn('id', $user->sellerProfileMemberships()->pluck('seller_profile_id'))
            ->get();

        return $owned->merge($memberProfiles)->unique('id')->values();
    }
}