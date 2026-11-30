<?php

namespace App\Mail;

use App\Models\Conversation;
use App\Models\Listing;
use App\Models\Message;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MarketplaceSellerInquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Conversation $conversation,
        public Message $message,
        public User $buyer,
        public ?Listing $listing,
        public string $chatUrl,
        public string $inboxUrl,
        public string $productUrl,
    ) {
    }

    public function envelope(): Envelope
    {
        $listingTitle = $this->listing?->title ?? 'a listing';

        return new Envelope(
            from: new Address(
                (string) config('mail.identities.inquiry.address', 'inquiry@onagidev.net'),
                (string) config('mail.identities.inquiry.name', 'FODM Enquiries'),
            ),
            subject: 'New enquiry: '.$listingTitle,
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'emails.marketplace-seller-inquiry',
        );
    }
}