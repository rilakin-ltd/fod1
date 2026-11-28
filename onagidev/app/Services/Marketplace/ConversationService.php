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

        $sellerProfileId = (int) $listing->seller_profile_id;

        $conversation = Conversation::query()
            ->where('buyer_id', $buyer->id)
            ->where('seller_profile_id', $sellerProfileId)
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->first();

        if (! $conversation) {
            $conversation = Conversation::query()->create([
                'buyer_id' => $buyer->id,
                'seller_profile_id' => $sellerProfileId,
                'listing_id' => $listing->id,
            ]);
            $this->appendListingIntro($conversation, $buyer, $listing);
        } else {
            if (! $this->hasListingIntroFor($conversation, $listing)) {
                $this->appendListingIntro($conversation, $buyer, $listing);
            }
            if ((int) $conversation->listing_id !== (int) $listing->id) {
                $conversation->update(['listing_id' => $listing->id]);
            }
        }

        $this->appendMessage($conversation, $buyer, $body);

        return $conversation->fresh(['listing', 'buyer', 'sellerProfile']);
    }

    private function hasListingIntroFor(Conversation $conversation, Listing $listing): bool
    {
        $listingUrl = route('marketplace.products.show', $listing->slug);

        return $conversation->messages()
            ->where('kind', MessageKind::ListingIntro)
            ->where('body', 'like', '%'.$listingUrl.'%')
            ->exists();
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

        if ($attachments === [] && $body !== '') {
            $duplicate = Message::query()
                ->where('conversation_id', $conversation->id)
                ->where('sender_id', $sender->id)
                ->where('kind', MessageKind::Text)
                ->where('body', $body)
                ->where('created_at', '>=', now()->subSeconds(12))
                ->orderByDesc('id')
                ->first();

            if ($duplicate) {
                return $duplicate->load(['sender', 'attachments']);
            }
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
        try {
            event(new ConversationMessageSent($message, (int) $conversation->id));
        } catch (\Throwable $e) {
            report($e);
        }

        return $message;
    }
}