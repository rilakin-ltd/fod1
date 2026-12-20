<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MarketplaceLoginOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $code,
        public User $user,
        public int $ttlMinutes,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                (string) config('mail.identities.otp.address', 'otp@onagidev.net'),
                (string) config('mail.identities.otp.name', config('marketplace.short_name', 'LunaMart')),
            ),
            subject: 'Your '.config('marketplace.short_name', 'LunaMart').' sign-in code',
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'emails.marketplace-login-otp',
        );
    }
}