<?php

namespace App\Support\Marketplace;

use App\Enums\MessageKind;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;

class InboxMessagePresenter
{
    public static function bubbleHtml(Message $message, Conversation $conversation, User $viewer): string
    {
        return view('marketplace.inbox.partials.message-bubble', [
            'message' => $message,
            'conversation' => $conversation,
            'viewerId' => $viewer->id,
        ])->render();
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Message>|iterable<Message>  $messages
     * @return list<array{id: int, html: string}>
     */
    public static function payloadFor(iterable $messages, Conversation $conversation, User $viewer): array
    {
        $items = [];
        foreach ($messages as $message) {
            $message->loadMissing(['sender', 'attachments']);
            $items[] = [
                'id' => (int) $message->id,
                'html' => self::bubbleHtml($message, $conversation, $viewer),
            ];
        }

        return $items;
    }

    /**
     * @return list<array{id: int, status: string}>
     */
    public static function receiptUpdatesFor(Conversation $conversation, User $viewer): array
    {
        $messages = $conversation->messages()
            ->where('sender_id', $viewer->id)
            ->where('kind', '!=', MessageKind::ListingIntro)
            ->orderByDesc('id')
            ->limit(80)
            ->get(['id', 'delivered_at', 'read_at']);

        $updates = [];
        foreach ($messages as $message) {
            $updates[] = [
                'id' => (int) $message->id,
                'status' => $message->receiptStatusForSender()->value,
            ];
        }

        return $updates;
    }
}