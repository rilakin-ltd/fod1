<?php

namespace App\Services\Marketplace;

use App\Models\Conversation;
use App\Models\Listing;
use App\Models\Message;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class ConversationService
{
    public function startOrContinue(User $buyer, Listing $listing, string $body): Conversation
    {
        $listing->loadMissing('sellerProfile.user');
        $sellerUserId = $listing->sellerProfile?->user_id;

        if (! $sellerUserId) {
            throw ValidationException::withMessages([
                'listing' => 'This listing has no valid seller profile.',
            ]);
        }

        if ($sellerUserId === $buyer->id) {
            throw ValidationException::withMessages([
                'message' => 'You cannot send an enquiry on your own listing.',
            ]);
        }

        $conversation = Conversation::query()->firstOrCreate(
            [
                'buyer_id' => $buyer->id,
                'listing_id' => $listing->id,
            ],
            [
                'seller_profile_id' => $listing->seller_profile_id,
            ]
        );

        $this->appendMessage($conversation, $buyer, $body);

        return $conversation->fresh(['listing', 'buyer', 'sellerProfile']);
    }

    public function appendMessage(Conversation $conversation, User $sender, string $body): Message
    {
        if (! $conversation->includesUser($sender)) {
            abort(403);
        }

        $body = trim($body);
        if ($body === '') {
            throw ValidationException::withMessages([
                'body' => 'Message cannot be empty.',
            ]);
        }

        $message = Message::query()->create([
            'conversation_id' => $conversation->id,
            'sender_id' => $sender->id,
            'body' => $body,
        ]);

        $conversation->update([
            'last_message_at' => now(),
            'archived_at' => null,
        ]);

        return $message;
    }
}