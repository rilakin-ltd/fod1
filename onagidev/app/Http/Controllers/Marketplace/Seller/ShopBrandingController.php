<?php

namespace App\Http\Controllers\Marketplace\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\UpdateSellerShopPhotosRequest;
use App\Services\Marketplace\SellerProfileMediaUploader;
use App\Support\Marketplace\CoverAspect;
use App\Support\Marketplace\SellerAccess;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Illuminate\View\View;

class ShopBrandingController extends Controller
{
    public function __construct(
        private SellerProfileMediaUploader $media,
    ) {
    }

    public function edit(): View
    {
        $user = auth()->user();
        $seller = $user->sellerWorkspace();
        abort_if(! $seller, 404);
        if (! SellerAccess::canManageBranding($user, $seller)) {
            throw new AccessDeniedHttpException();
        }

        return view('marketplace.seller.branding', [
            'seller' => $seller,
        ]);
    }

    public function update(UpdateSellerShopPhotosRequest $request): RedirectResponse
    {
        $user = $request->user();
        $seller = $user->sellerWorkspace();
        abort_if(! $seller, 404);
        if (! SellerAccess::canManageBranding($user, $seller)) {
            throw new AccessDeniedHttpException();
        }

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

        if ($request->filled('shop_cover_aspect')) {
            $seller->update([
                'cover_aspect' => CoverAspect::normalize($request->string('shop_cover_aspect')->toString()),
            ]);
        }

        return redirect()
            ->route('marketplace.seller.branding.edit')
            ->with('status', 'Shop photos updated.');
    }
}