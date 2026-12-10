<?php

namespace App\Support\Mail;

use Illuminate\Notifications\Messages\MailMessage;

class MarketplaceMailMessage
{
    public static function make(): MailMessage
    {
        $notificationMailer = (string) config('mail.identities.notification.mailer', 'smtp');
        $mailer = SendWithMailbox::resolvedMailerForIdentity($notificationMailer);

        return (new MailMessage)
            ->mailer($mailer)
            ->from(
                (string) config('mail.identities.notification.address'),
                (string) config('mail.identities.notification.name'),
            );
    }
}