<?php

namespace App\Http\Controllers\Marketplace\Seller;

use App\Enums\SellerMemberRole;
use App\Http\Controllers\Controller;
use App\Models\SellerProfileMember;
use App\Models\User;
use App\Support\Marketplace\SellerAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class TeamController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $seller = $user->sellerWorkspace();
        abort_if(! $seller, 404);

        $seller->load(['owner', 'members.user']);

        return view('marketplace.seller.team', [
            'seller' => $seller,
            'canManageTeam' => SellerAccess::canManageTeam($user, $seller),
            'roles' => SellerMemberRole::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $seller = $user->sellerWorkspace();
        abort_if(! $seller, 404);

        if (! SellerAccess::canManageTeam($user, $seller)) {
            throw new AccessDeniedHttpException();
        }

        $data = $request->validate([
            'email' => ['required', 'email', 'max:191'],
            'role' => ['required', Rule::enum(SellerMemberRole::class)],
        ]);

        $memberUser = User::query()->where('email', $data['email'])->first();
        if (! $memberUser) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'No account found with that email. They need to register first.']);
        }

        if ($memberUser->id === $seller->user_id) {
            return back()->withErrors(['email' => 'The shop owner is already on this team.']);
        }

        if ($memberUser->id === $user->id) {
            return back()->withErrors(['email' => 'You cannot invite yourself.']);
        }

        SellerProfileMember::query()->updateOrCreate(
            [
                'seller_profile_id' => $seller->id,
                'user_id' => $memberUser->id,
            ],
            [
                'role' => $data['role'],
                'invited_by_user_id' => $user->id,
            ]
        );

        return back()->with('status', $memberUser->name.' can now help manage this shop.');
    }

    public function destroy(Request $request, SellerProfileMember $member): RedirectResponse
    {
        $user = $request->user();
        $seller = $user->sellerWorkspace();
        abort_if(! $seller, 404);

        if (! SellerAccess::canManageTeam($user, $seller)) {
            throw new AccessDeniedHttpException();
        }

        if ($member->seller_profile_id !== $seller->id) {
            abort(404);
        }

        $member->delete();

        return back()->with('status', 'Team member removed.');
    }
}