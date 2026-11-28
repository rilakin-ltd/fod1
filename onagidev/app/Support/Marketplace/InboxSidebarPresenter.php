<?php

namespace App\Support\Marketplace;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class InboxSidebarPresenter
{
    /**
     * @param  Collection<int, Conversation>|iterable<Conversation>  $conversations
     * @return list<array<string, mixed>>
     */
    public static function payloadFor(iterable $conversations, User $viewer, ?int $activeConversationId = null): array
    {
        $items = [];
        foreach ($conversations as $conversation) {
            $items[] = self::itemFor($conversation, $viewer, $activeConversationId);
        }

        usort($items, function (array $a, array $b) {
            return ($b['last_message_ts'] ?? 0) <=> ($a['last_message_ts'] ?? 0);
        });

        return $items;
    }

    /**
     * @return array<string, mixed>
     */
    public static function itemFor(Conversation $conversation, User $viewer, ?int $activeConversationId = null): array
    {
        /** @var Message|null $latest */
        $latest = $conversation->relationLoaded('latestMessage')
            ? $conversation->latestMessage
            : $conversation->latestMessage()->first();

        $receipt = null;
        $receiptHtml = null;
        if ($latest && (int) $latest->sender_id === (int) $viewer->id && ! $latest->isListingIntro()) {
            $receipt = $latest->receiptStatusForSender()->value;
            $receiptHtml = view('marketplace.inbox.partials.message-receipt', [
                'message' => $latest,
            ])->render();
        }

        $counterparty = $conversation->counterpartyUser($viewer);
        $preview = $latest
            ? Str::limit($latest->inboxPreviewText($conversation->listing), 56)
            : '';

        return [
            'id' => (int) $conversation->id,
            'url' => route('marketplace.inbox.show', $conversation),
            'title' => Str::limit($conversation->listing?->title ?? 'Conversation', 42),
            'party' => ($viewer->id === $conversation->buyer_id ? 'To' : 'From').': '.$conversation->otherPartyName($viewer),
            'preview' => $preview,
            'time' => $conversation->last_message_at?->diffForHumans() ?? '',
            'last_message_ts' => $conversation->last_message_at?->timestamp ?? 0,
            'receipt' => $receipt,
            'receipt_html' => $receiptHtml,
            'typing' => InboxTyping::isTyping($conversation, $viewer),
            'is_active' => $activeConversationId !== null && (int) $activeConversationId === (int) $conversation->id,
            'presence' => InboxPresence::payload($counterparty),
            'unread_count' => (int) ($conversation->unread_messages_count ?? 0),
        ];
    }
}