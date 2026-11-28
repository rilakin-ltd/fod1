<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\StoreInboxMessageRequest;
use App\Models\Conversation;
use App\Models\User;
use App\Services\Marketplace\ConversationService;
use App\Support\Marketplace\InboxConversationQuery;
use App\Support\Marketplace\InboxStats;
use App\Support\Marketplace\InboxMessagePresenter;
use App\Support\Marketplace\InboxPresence;
use App\Support\Marketplace\InboxRealtimeConfig;
use App\Support\Marketplace\InboxSidebarPresenter;
use App\Support\Marketplace\InboxTyping;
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
        InboxPresence::touch($user);

        $conversations = InboxConversationQuery::forUser($user, $request->boolean('archived'))
            ->paginate(20);

        return view('marketplace.inbox.index', [
            'conversations' => $conversations,
            'activeConversationId' => null,
            'inboxSummaryPoll' => [
                'url' => route('marketplace.inbox.summary.poll'),
                'pollMs' => (int) config('marketplace.inbox.poll_interval_ms', 2000),
                'activeConversationId' => null,
            ],
        ]);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $user = $request->user();
        if (! $conversation->includesUser($user)) {
            abort(403);
        }

        $conversation->load(['listing.images', 'buyer', 'sellerProfile.user', 'messages.sender', 'messages.attachments']);
        InboxPresence::touch($user);
        $conversation->markDeliveredFor($user);
        $conversation->markReadFor($user);

        $conversationSidebar = InboxConversationQuery::forUser($user)
            ->limit(40)
            ->get();

        return view('marketplace.inbox.show', [
            'conversation' => $conversation,
            'conversationSidebar' => $conversationSidebar,
            'activeConversationId' => $conversation->id,
            'counterpartyContact' => $conversation->counterpartyContact($user),
            'inboxSummaryPoll' => [
                'url' => route('marketplace.inbox.summary.poll'),
                'pollMs' => (int) config('marketplace.inbox.poll_interval_ms', 2000),
                'activeConversationId' => $conversation->id,
            ],
            'inboxRealtime' => [
                'conversationId' => $conversation->id,
                'pollUrl' => route('marketplace.inbox.messages.poll', $conversation),
                'typingUrl' => route('marketplace.inbox.typing', $conversation),
                'summaryPollUrl' => route('marketplace.inbox.summary.poll'),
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

        InboxPresence::touch($user);

        $afterId = max(0, (int) $request->query('after', 0));
        $markRead = $request->boolean('read');

        $messages = $conversation->messages()
            ->with(['sender', 'attachments'])
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->get();

        $conversation->markDeliveredFor($user);
        if ($markRead) {
            $conversation->markReadFor($user);
        }

        $conversation->loadMissing('listing.images');

        $lastId = $messages->max('id') ?? $afterId;
        $counterparty = $conversation->counterpartyUser($user);

        return response()->json([
            'messages' => InboxMessagePresenter::payloadFor($messages, $conversation, $user),
            'last_id' => (int) $lastId,
            'unread_count' => InboxStats::unreadCount($user),
            'receipts' => InboxMessagePresenter::receiptUpdatesFor($conversation, $user),
            'typing' => InboxTyping::isTyping($conversation, $user),
            'typing_label' => InboxTyping::typingLabel($conversation, $user),
            'presence' => InboxPresence::payload(
                $counterparty instanceof User ? $counterparty->fresh() : $counterparty
            ),
        ]);
    }

    public function pollInboxSummary(Request $request): JsonResponse
    {
        $user = $request->user();
        InboxPresence::touch($user);

        $activeId = max(0, (int) $request->query('active', 0));
        $activeConversationId = $activeId > 0 ? $activeId : null;

        $conversations = InboxConversationQuery::forUser($user)
            ->limit(50)
            ->get();

        return response()->json([
            'conversations' => InboxSidebarPresenter::payloadFor(
                $conversations,
                $user,
                $activeConversationId
            ),
            'unread_count' => InboxStats::unreadCount($user),
        ]);
    }

    public function pollUnreadCount(Request $request): JsonResponse
    {
        $user = $request->user();
        InboxPresence::touch($user);

        return response()->json([
            'unread_count' => InboxStats::unreadCount($user),
        ]);
    }

    public function pulseTyping(Request $request, Conversation $conversation): JsonResponse
    {
        $user = $request->user();
        if (! $conversation->includesUser($user)) {
            abort(403);
        }

        InboxPresence::touch($user);
        InboxTyping::pulse($conversation, $user);

        return response()->json(['ok' => true]);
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

        InboxPresence::touch($user);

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
                'unread_count' => InboxStats::unreadCount($user),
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