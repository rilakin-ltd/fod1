<?php

namespace App\Http\Controllers\Marketplace;

use App\Enums\SellerStatus;
use App\Enums\SellerType;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\SellerOnboardingRequest;
use App\Models\Constituency;
use App\Models\County;
use App\Models\MarketplaceSetting;
use App\Models\SellerProfile;
use App\Services\Marketplace\AccountLifecycleNotifier;
use App\Support\Marketplace\KenyaLocationsSync;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SellerOnboardingController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $user = auth()->user();
        if ($user->sellerProfile) {
            return redirect()->route('marketplace.sell');
        }

        if (County::query()->whereNotNull('iebc_code')->count() < 47
            || Constituency::query()->count() < 290) {
            KenyaLocationsSync::importFromJson();
        }

        $counties = County::query()->active()->ordered()->get();

        $constituenciesByCountyId = Constituency::query()
            ->orderBy('iebc_code')
            ->get(['id', 'county_id', 'iebc_code', 'name'])
            ->groupBy('county_id')
            ->map(fn ($group) => $group->values())
            ->all();

        return view('marketplace.seller.onboarding', [
            'sellerTypes' => SellerType::options(),
            'physicalPremisesTypes' => array_values(array_map(
                fn (SellerType $type) => $type->value,
                array_filter(SellerType::cases(), fn (SellerType $type) => $type->usesPhysicalPremises())
            )),
            'counties' => $counties,
            'constituenciesByCountyId' => $constituenciesByCountyId,
        ]);
    }

    public function store(SellerOnboardingRequest $request, AccountLifecycleNotifier $lifecycle): RedirectResponse
    {
        $user = $request->user();
        if ($user->sellerProfile) {
            return redirect()->route('marketplace.sell');
        }

        $autoActivate = ! MarketplaceSetting::getBool('seller_verification', true);
        $sellerType = SellerType::from($request->string('seller_type')->toString());
        $usesPremises = $sellerType->usesPhysicalPremises();

        $sellerProfile = SellerProfile::query()->create([
            'user_id' => $user->id,
            'seller_type' => $sellerType,
            'display_name' => $request->string('display_name')->toString(),
            'county_id' => $request->integer('county_id'),
            'constituency_id' => $request->integer('constituency_id'),
            'town' => $request->string('town')->toString(),
            'building_name' => $usesPremises ? $request->string('building_name')->toString() : null,
            'building_address' => $usesPremises ? $request->string('building_address')->toString() ?: null : null,
            'latitude' => $usesPremises ? $request->float('latitude') : null,
            'longitude' => $usesPremises ? $request->float('longitude') : null,
            'floor' => $usesPremises ? $request->string('floor')->toString() ?: null : null,
            'shop_number' => $usesPremises ? $request->string('shop_number')->toString() ?: null : null,
            'description' => $request->string('description')->toString() ?: null,
            'whatsapp' => $request->string('whatsapp')->toString() ?: null,
            'website' => $request->string('website')->toString() ?: null,
            'show_public_email' => $request->boolean('show_public_email'),
            'show_public_phone' => $request->boolean('show_public_phone'),
            'status' => $autoActivate ? SellerStatus::Active : SellerStatus::Pending,
            'verified_at' => $autoActivate ? now() : null,
        ]);

        $user->forceFill([
            'role' => UserRole::Seller,
            'phone' => $request->string('phone')->toString(),
        ])->save();

        $lifecycle->sellerShopCreated($user->fresh(), $sellerProfile, $autoActivate);

        return redirect()
            ->route('marketplace.account')
            ->with('status', $autoActivate
                ? 'Your seller profile is active. You can post products when listing tools are enabled.'
                : 'Your seller profile was submitted and is pending verification.');
    }
}