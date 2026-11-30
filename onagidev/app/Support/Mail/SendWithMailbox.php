<?php

namespace App\Support\Mail;

use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Support\Facades\Mail;

class SendWithMailbox
{
    /**
     * @param  string  $mailbox  Key in config/mail.php identities (e.g. otp, notification)
     */
    public static function send(string $mailbox, Mailable $mailable, mixed $to): void
    {
        $default = (string) config('mail.default', 'smtp');

        if (in_array($default, ['log', 'array'], true)) {
            Mail::to($to)->send($mailable);

            return;
        }

        $mailer = (string) config("mail.identities.{$mailbox}.mailer", 'smtp');
        Mail::mailer($mailer)->to($to)->send($mailable);
    }
}