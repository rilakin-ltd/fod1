<?php

namespace App\Listeners\Marketplace;

use App\Enums\MessageKind;
use App\Events\Marketplace\ConversationMessageSent;
use App\Mail\MarketplaceSellerInquiryMail;
use App\Models\Conversation;
use App\Support\Mail\SendWithMailbox;
use Illuminate\Support\Facades\URL;

class NotifySellerOfInboxMessage
{
    public function handle(ConversationMessageSent $event): void
    {
        $message = $event->message;
        if ($message->kind !== MessageKind::Text) {
            return;
        }

        $conversation = Conversation::query()
            ->with(['listing', 'buyer', 'sellerProfile.user'])
            ->find($event->conversationId);

        if (! $conversation) {
            return;
        }

        if ((int) $message->sender_id !== (int) $conversation->buyer_id) {
            return;
        }

        $seller = $conversation->sellerProfile?->user;
        if (! $seller?->email) {
            return;
        }

        $buyer = $conversation->buyer;
        if (! $buyer) {
            return;
        }

        $listing = $conversation->listing;
        $chatUrl = URL::route('marketplace.inbox.show', $conversation, absolute: true);
        $inboxUrl = URL::route('marketplace.inbox.index', absolute: true);
        $productUrl = $listing
            ? URL::route('marketplace.products.show', $listing->slug, absolute: true)
            : $inboxUrl;

        $message->loadMissing('attachments');

        try {
            SendWithMailbox::send('inquiry', new MarketplaceSellerInquiryMail(
                $conversation,
                $message,
                $buyer,
                $listing,
                $chatUrl,
                $inboxUrl,
                $productUrl,
            ), $seller->email);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}