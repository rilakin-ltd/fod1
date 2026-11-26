<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SellController extends Controller
{
    public function __invoke(): View|RedirectResponse
    {
        $user = auth()->user();
        if (! $user->sellerWorkspace() && ! $user->hasSellerAccess()) {
            return redirect()->route('marketplace.seller.onboarding');
        }

        return redirect()->route('marketplace.seller.dashboard');
    }
}