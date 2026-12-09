<?php

namespace App\Support\Mail;

use Illuminate\Notifications\Messages\MailMessage;

class MarketplaceMailMessage
{
    public static function make(): MailMessage
    {
        return (new MailMessage)
            ->mailer((string) config('mail.identities.notification.mailer', 'smtp'))
            ->from(
                (string) config('mail.identities.notification.address'),
                (string) config('mail.identities.notification.name'),
            );
    }
}