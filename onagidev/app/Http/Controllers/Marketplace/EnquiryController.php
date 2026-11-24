<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Services\Marketplace\ConversationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function __construct(private ConversationService $conversations)
    {
    }

    public function store(Request $request, string $slug): RedirectResponse
    {
        $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $listing = Listing::query()
            ->with('sellerProfile')
            ->where('slug', $slug)
            ->publicCatalog()
            ->firstOrFail();

        $conversation = $this->conversations->startOrContinue(
            $request->user(),
            $listing,
            $request->string('body')->toString()
        );

        return redirect()
            ->route('marketplace.inbox.show', $conversation)
            ->with('status', 'Your enquiry was sent to the seller.');
    }
}