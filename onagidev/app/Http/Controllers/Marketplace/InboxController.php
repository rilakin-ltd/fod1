<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Services\Marketplace\ConversationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InboxController extends Controller
{
    public function __construct(private ConversationService $conversations)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        $conversations = Conversation::query()
            ->with(['listing.images', 'buyer', 'sellerProfile', 'latestMessage'])
            ->where(function ($query) use ($user) {
                $query->where('buyer_id', $user->id)
                    ->orWhereHas('sellerProfile', fn ($q) => $q->where('user_id', $user->id));
            })
            ->when($request->boolean('archived'), fn ($q) => $q->whereNotNull('archived_at'))
            ->when(! $request->boolean('archived'), fn ($q) => $q->whereNull('archived_at'))
            ->orderByDesc('last_message_at')
            ->paginate(20);

        return view('marketplace.inbox.index', [
            'conversations' => $conversations,
        ]);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $user = $request->user();
        if (! $conversation->includesUser($user)) {
            abort(403);
        }

        $conversation->load(['listing.images', 'buyer', 'sellerProfile', 'messages.sender']);
        $conversation->markReadFor($user);

        return view('marketplace.inbox.show', [
            'conversation' => $conversation,
        ]);
    }

    public function storeMessage(Request $request, Conversation $conversation): RedirectResponse
    {
        $user = $request->user();
        if (! $conversation->includesUser($user)) {
            abort(403);
        }

        $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $this->conversations->appendMessage($conversation, $user, $request->string('body')->toString());

        return redirect()
            ->route('marketplace.inbox.show', $conversation)
            ->with('status', 'Message sent.');
    }

    public function archive(Request $request, Conversation $conversation): RedirectResponse
    {
        $user = $request->user();
        if (! $conversation->includesUser($user)) {
            abort(403);
        }

        $conversation->update(['archived_at' => now()]);

        return redirect()
            ->route('marketplace.inbox.index')
            ->with('status', 'Conversation archived.');
    }
}