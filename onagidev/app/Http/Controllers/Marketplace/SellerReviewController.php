<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\StoreSellerReviewRequest;
use App\Models\SellerProfile;
use App\Models\SellerReview;
use Illuminate\Http\RedirectResponse;

class SellerReviewController extends Controller
{
    public function store(StoreSellerReviewRequest $request, SellerProfile $sellerProfile): RedirectResponse
    {
        $user = $request->user();

        if ($sellerProfile->user_id === $user->id) {
            return back()->withErrors(['rating' => 'You cannot review your own shop.']);
        }

        SellerReview::query()->updateOrCreate(
            [
                'seller_profile_id' => $sellerProfile->id,
                'reviewer_id' => $user->id,
            ],
            [
                'rating' => (int) $request->integer('rating'),
                'comment' => $request->string('comment')->trim()->toString() ?: null,
            ]
        );

        return back()->with('status', 'Thank you — your review was saved.');
    }
}