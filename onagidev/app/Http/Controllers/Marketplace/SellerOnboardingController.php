<?php

namespace App\Http\Controllers\Marketplace;

use App\Enums\SellerStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\SellerOnboardingRequest;
use App\Models\County;
use App\Models\MarketplaceSetting;
use App\Models\SellerProfile;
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

        return view('marketplace.seller.onboarding', [
            'sellerTypes' => \App\Enums\SellerType::options(),
            'counties' => County::query()->active()->ordered()->get(),
        ]);
    }

    public function store(SellerOnboardingRequest $request): RedirectResponse
    {
        $user = $request->user();
        if ($user->sellerProfile) {
            return redirect()->route('marketplace.sell');
        }

        $autoActivate = ! MarketplaceSetting::getBool('seller_verification', true);

        SellerProfile::query()->create([
            'user_id' => $user->id,
            'seller_type' => $request->string('seller_type')->toString(),
            'display_name' => $request->string('display_name')->toString(),
            'county_id' => $request->integer('county_id'),
            'town' => $request->string('town')->toString(),
            'description' => $request->string('description')->toString() ?: null,
            'whatsapp' => $request->string('whatsapp')->toString() ?: null,
            'website' => $request->string('website')->toString() ?: null,
            'show_public_email' => $request->boolean('show_public_email'),
            'show_public_phone' => $request->boolean('show_public_phone'),
            'status' => $autoActivate ? SellerStatus::Active : SellerStatus::Pending,
            'verified_at' => $autoActivate ? now() : null,
        ]);

        $user->update(['role' => UserRole::Seller]);

        return redirect()
            ->route('marketplace.account')
            ->with('status', $autoActivate
                ? 'Your seller profile is active. You can post products when listing tools are enabled.'
                : 'Your seller profile was submitted and is pending verification.');
    }
}