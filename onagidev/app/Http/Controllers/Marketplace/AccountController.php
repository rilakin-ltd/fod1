<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\UpdateAccountProfilePhotosRequest;
use App\Services\Marketplace\UserProfileMediaUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __construct(
        private UserProfileMediaUploader $media,
    ) {
    }

    public function show(): View
    {
        $user = auth()->user();
        $user->loadMissing('sellerProfile.county');

        return view('marketplace.account.show', [
            'user' => $user,
            'likesCount' => $user->likedListingsCount(),
            'bookmarksCount' => $user->bookmarkedListingsCount(),
        ]);
    }

    public function updateProfilePhotos(UpdateAccountProfilePhotosRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($request->boolean('remove_avatar')) {
            $this->media->deleteAvatar($user);
        }

        if ($request->boolean('remove_cover')) {
            $this->media->deleteCover($user);
        }

        if ($request->hasFile('avatar')) {
            $this->media->storeAvatar($user, $request->file('avatar'));
        }

        if ($request->hasFile('cover')) {
            $this->media->storeCover($user, $request->file('cover'));
        }

        return redirect()
            ->route('marketplace.account')
            ->with('status', 'Profile photos updated.');
    }
}