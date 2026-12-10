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
        $identityMailer = (string) config("mail.identities.{$mailbox}.mailer", 'smtp');
        $mailer = self::resolvedMailerForIdentity($identityMailer);

        Mail::mailer($mailer)->to($to)->send($mailable);
    }

    public static function resolvedMailerForIdentity(string $identityMailer): string
    {
        if (self::smtpMailerReady($identityMailer)) {
            return $identityMailer;
        }

        return (string) config('mail.default', 'smtp');
    }

    public static function smtpMailerReady(string $mailerName): bool
    {
        /** @var array<string, mixed>|null $mailer */
        $mailer = config("mail.mailers.{$mailerName}");

        if (! is_array($mailer) || ($mailer['transport'] ?? '') !== 'smtp') {
            return false;
        }

        $host = trim((string) ($mailer['host'] ?? ''));
        $username = trim((string) ($mailer['username'] ?? ''));
        $password = (string) ($mailer['password'] ?? '');

        return $host !== ''
            && $host !== '127.0.0.1'
            && $username !== ''
            && $password !== '';
    }
}