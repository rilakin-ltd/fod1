<?php

namespace App\Services\Marketplace;

use App\Enums\MessageKind;
use App\Events\Marketplace\ConversationMessageSent;
use App\Models\Conversation;
use App\Models\Listing;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\UploadedFile;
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

        if ($conversation->wasRecentlyCreated) {
            $this->appendListingIntro($conversation, $buyer, $listing);
        }

        $this->appendMessage($conversation, $buyer, $body);

        return $conversation->fresh(['listing', 'buyer', 'sellerProfile']);
    }

    public function appendListingIntro(Conversation $conversation, User $buyer, ?Listing $listing = null): Message
    {
        $listing ??= $conversation->listing ?? Listing::query()->with('images')->find($conversation->listing_id);
        $productUrl = $listing
            ? route('marketplace.products.show', $listing->slug)
            : route('marketplace.products.index');

        $introBody = $listing
            ? "Customer contacted you about this product:\n{$productUrl}"
            : "Customer contacted you about a listing:\n{$productUrl}";

        $message = Message::query()->create([
            'conversation_id' => $conversation->id,
            'sender_id' => $buyer->id,
            'kind' => MessageKind::ListingIntro,
            'body' => $introBody,
        ]);

        $conversation->update([
            'last_message_at' => now(),
            'archived_at' => null,
        ]);

        return $message;
    }

    /**
     * @param  list<UploadedFile>  $attachments
     */
    public function appendMessage(Conversation $conversation, User $sender, string $body, array $attachments = []): Message
    {
        if (! $conversation->includesUser($sender)) {
            abort(403);
        }

        $body = trim($body);
        $attachments = array_values(array_filter($attachments, fn ($file) => $file instanceof UploadedFile));

        if ($body === '' && $attachments === []) {
            throw ValidationException::withMessages([
                'body' => 'Message cannot be empty.',
            ]);
        }

        $message = Message::query()->create([
            'conversation_id' => $conversation->id,
            'sender_id' => $sender->id,
            'kind' => MessageKind::Text,
            'body' => $body,
        ]);

        if ($attachments !== []) {
            app(MessageAttachmentUploader::class)->attachMany($conversation, $message, $attachments);
        }

        $conversation->update([
            'last_message_at' => now(),
            'archived_at' => null,
        ]);

        $message->load(['sender', 'attachments']);
        event(new ConversationMessageSent($message, (int) $conversation->id));

        return $message;
    }
}