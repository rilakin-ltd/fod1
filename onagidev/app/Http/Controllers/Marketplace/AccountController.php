<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();
        $user->loadMissing('sellerProfile.county');

        return view('marketplace.account.show', [
            'user' => $user,
        ]);
    }
}