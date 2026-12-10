<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\UpdateAccountDetailsRequest;
use App\Http\Requests\Marketplace\UpdateAccountPasswordRequest;
use App\Http\Requests\Marketplace\UpdateAccountPhoneRequest;
use App\Http\Requests\Marketplace\UpdateAccountProfilePhotosRequest;
use App\Services\Marketplace\EmailLoginOtpService;
use App\Services\Marketplace\UserProfileMediaUploader;
use App\Support\Marketplace\PendingEmailOtp;
use Illuminate\Support\Facades\Auth;
use App\Support\Marketplace\CoverAspect;
use App\Support\PhoneCountryCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __construct(
        private UserProfileMediaUploader $media,
        private EmailLoginOtpService $otpService,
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

    public function edit(): View
    {
        $user = auth()->user();

        return view('marketplace.account.edit', [
            'user' => $user,
            'phoneSplit' => app(PhoneCountryCatalog::class)->splitPhone($user->phone),
        ]);
    }

    public function updateDetails(UpdateAccountDetailsRequest $request): RedirectResponse
    {
        $user = $request->user();
        $newEmail = strtolower($request->string('email')->toString());
        $emailChanged = strcasecmp((string) $user->email, $newEmail) !== 0;

        $user->forceFill([
            'name' => $request->string('name')->toString(),
            'email' => $newEmail,
        ]);

        if ($emailChanged) {
            $user->forceFill(['email_verified_at' => null])->save();
            $fresh = $user->fresh();
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            PendingEmailOtp::start($fresh, false, PendingEmailOtp::PURPOSE_EMAIL_CHANGE);
            $this->otpService->issueAndSend($fresh);

            return redirect()
                ->route('marketplace.verify-email')
                ->with('status', 'Confirm the code we sent to '.$newEmail.' to finish updating your email.');
        }

        $user->save();

        return redirect()
            ->route('marketplace.account.edit')
            ->with('status', 'Account details updated.');
    }

    public function updatePassword(UpdateAccountPasswordRequest $request): RedirectResponse
    {
        $user = $request->user();
        $creating = $user->canSetPasswordWithoutCurrent();

        $user->forceFill([
            'password' => $request->string('password')->toString(),
            'password_set_at' => now(),
        ])->save();

        $message = $creating
            ? 'Password created. You can now sign in with email and password or Google.'
            : 'Password updated.';

        return redirect()
            ->route('marketplace.account.edit')
            ->with('status', $message);
    }

    public function updatePhone(UpdateAccountPhoneRequest $request): RedirectResponse
    {
        $request->user()->update([
            'phone' => $request->string('phone')->toString(),
        ]);

        return redirect()
            ->route('marketplace.account.edit')
            ->with('status', 'Phone number updated.');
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

        if ($request->filled('cover_aspect')) {
            $user->update([
                'cover_aspect' => CoverAspect::normalize($request->string('cover_aspect')->toString()),
            ]);
        }

        return redirect()
            ->route('marketplace.account.edit')
            ->with('status', 'Profile photos updated.');
    }
}