<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\StoreInboxMessageRequest;
use App\Models\Conversation;
use App\Models\SellerProfileMember;
use App\Services\Marketplace\ConversationService;
use App\Support\Marketplace\InboxMessagePresenter;
use App\Support\Marketplace\InboxRealtimeConfig;
use Illuminate\Http\JsonResponse;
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

        $managedSellerIds = SellerProfileMember::query()
            ->where('user_id', $user->id)
            ->pluck('seller_profile_id');
        if ($user->sellerProfile) {
            $managedSellerIds = $managedSellerIds->push($user->sellerProfile->id);
        }

        $conversations = Conversation::query()
            ->with(['listing.images', 'buyer', 'sellerProfile', 'latestMessage'])
            ->where(function ($query) use ($user, $managedSellerIds) {
                $query->where('buyer_id', $user->id);
                if ($managedSellerIds->isNotEmpty()) {
                    $query->orWhereIn('seller_profile_id', $managedSellerIds->unique());
                }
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

        $conversation->load(['listing.images', 'buyer', 'sellerProfile', 'messages.sender', 'messages.attachments']);
        $conversation->markReadFor($user);

        return view('marketplace.inbox.show', [
            'conversation' => $conversation,
            'inboxRealtime' => [
                'conversationId' => $conversation->id,
                'pollUrl' => route('marketplace.inbox.messages.poll', $conversation),
                'pollMs' => (int) config('marketplace.inbox.poll_interval_ms', 2000),
                'lastMessageId' => (int) ($conversation->messages->max('id') ?? 0),
                'viewerId' => $user->id,
                'echo' => InboxRealtimeConfig::echoClientConfig(),
            ],
        ]);
    }

    public function pollMessages(Request $request, Conversation $conversation): JsonResponse
    {
        $user = $request->user();
        if (! $conversation->includesUser($user)) {
            abort(403);
        }

        $afterId = max(0, (int) $request->query('after', 0));

        $messages = $conversation->messages()
            ->with(['sender', 'attachments'])
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->get();

        if ($messages->isNotEmpty()) {
            $conversation->markReadFor($user);
        }

        $conversation->loadMissing('listing.images');

        $lastId = $messages->max('id') ?? $afterId;

        return response()->json([
            'messages' => InboxMessagePresenter::payloadFor($messages, $conversation, $user),
            'last_id' => (int) $lastId,
        ]);
    }

    public function storeMessage(StoreInboxMessageRequest $request, Conversation $conversation): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        if (! $conversation->includesUser($user)) {
            abort(403);
        }

        $files = $request->file('attachments', []) ?? [];
        if (! is_array($files)) {
            $files = [$files];
        }

        $message = $this->conversations->appendMessage(
            $conversation,
            $user,
            $request->string('body')->toString(),
            $files
        );

        $conversation->loadMissing('listing.images');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => [
                    'id' => $message->id,
                    'html' => InboxMessagePresenter::bubbleHtml($message, $conversation, $user),
                ],
                'last_id' => (int) $message->id,
            ]);
        }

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