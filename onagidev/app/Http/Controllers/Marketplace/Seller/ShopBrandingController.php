<?php

namespace App\Http\Controllers\Marketplace\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\UpdateSellerShopPhotosRequest;
use App\Services\Marketplace\SellerProfileMediaUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ShopBrandingController extends Controller
{
    public function __construct(
        private SellerProfileMediaUploader $media,
    ) {
    }

    public function edit(): View
    {
        $seller = auth()->user()->sellerProfile;

        return view('marketplace.seller.branding', [
            'seller' => $seller,
        ]);
    }

    public function update(UpdateSellerShopPhotosRequest $request): RedirectResponse
    {
        $seller = $request->user()->sellerProfile;
        abort_if(! $seller, 404);

        if ($request->boolean('remove_shop_avatar')) {
            $this->media->deleteAvatar($seller);
        }

        if ($request->boolean('remove_shop_cover')) {
            $this->media->deleteCover($seller);
        }

        if ($request->hasFile('shop_avatar')) {
            $this->media->storeAvatar($seller, $request->file('shop_avatar'));
        }

        if ($request->hasFile('shop_cover')) {
            $this->media->storeCover($seller, $request->file('shop_cover'));
        }

        return redirect()
            ->route('marketplace.seller.branding.edit')
            ->with('status', 'Shop photos updated.');
    }
}