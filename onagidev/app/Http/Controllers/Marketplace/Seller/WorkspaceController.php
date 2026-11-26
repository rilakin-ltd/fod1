<?php

namespace App\Http\Controllers\Marketplace\Seller;

use App\Http\Controllers\Controller;
use App\Support\Marketplace\SellerAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WorkspaceController extends Controller
{
    public function switch(Request $request): RedirectResponse
    {
        $request->validate([
            'seller_profile_id' => ['required', 'integer'],
        ]);

        $user = $request->user();
        $profileId = (int) $request->input('seller_profile_id');

        if (! SellerAccess::canAccess($user, $profileId)) {
            abort(403);
        }

        $request->session()->put('seller_workspace_id', $profileId);

        return back()->with('status', 'Switched shop workspace.');
    }
}