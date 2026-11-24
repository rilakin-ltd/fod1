<?php

namespace App\Http\Controllers\Marketplace\Admin;

use App\Enums\ListingModerationStatus;
use App\Enums\ListingStatus;
use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Services\Marketplace\ListingPublisher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ListingModerationController extends Controller
{
    public function __construct(private ListingPublisher $publisher)
    {
        $this->middleware(function ($request, $next) {
            if (! $request->user()?->isAdmin()) {
                abort(403);
            }

            return $next($request);
        });
    }

    public function index(): View
    {
        $pending = Listing::query()
            ->with(['sellerProfile', 'category', 'county'])
            ->where('moderation_status', ListingModerationStatus::Pending)
            ->whereIn('status', [ListingStatus::Pending, ListingStatus::Draft])
            ->latest()
            ->paginate(20);

        return view('marketplace.admin.listings.pending', [
            'listings' => $pending,
        ]);
    }

    public function approve(Listing $listing): RedirectResponse
    {
        $this->publisher->approve($listing);

        return back()->with('status', 'Listing approved and published.');
    }

    public function reject(Request $request, Listing $listing): RedirectResponse
    {
        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        $this->publisher->reject($listing, $request->string('rejection_reason')->toString());

        return back()->with('status', 'Listing rejected.');
    }
}