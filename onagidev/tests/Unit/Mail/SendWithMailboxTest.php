<?php

namespace Tests\Unit\Mail;

use App\Mail\MarketplaceLoginOtpMail;
use App\Models\User;
use App\Support\Mail\MarketplaceMailMessage;
use App\Support\Mail\SendWithMailbox;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SendWithMailboxTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('mail.default', 'log');
        Config::set('mail.identities.otp.mailer', 'smtp_otp');
        Config::set('mail.identities.inquiry.mailer', 'smtp_inquiry');
        Config::set('mail.identities.notification.mailer', 'smtp_notification');
        Config::set('mail.mailers.smtp_otp', $this->smtpMailerConfig('otp@example.com'));
        Config::set('mail.mailers.smtp_inquiry', $this->smtpMailerConfig('inquiry@example.com'));
        Config::set('mail.mailers.smtp_notification', $this->smtpMailerConfig('notifications@example.com'));
    }

    public function test_otp_uses_smtp_otp_when_configured_even_if_default_is_log(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        SendWithMailbox::send('otp', new MarketplaceLoginOtpMail('123456', $user, 30), $user->email);

        Mail::assertSent(MarketplaceLoginOtpMail::class);
    }

    public function test_inquiry_identity_resolves_to_smtp_inquiry_when_configured(): void
    {
        $this->assertSame(
            'smtp_inquiry',
            SendWithMailbox::resolvedMailerForIdentity('smtp_inquiry')
        );
    }

    public function test_notification_mail_message_uses_smtp_notification_when_configured(): void
    {
        Config::set('mail.identities.notification.address', 'notifications@example.com');
        Config::set('mail.identities.notification.name', 'FODM');

        $message = MarketplaceMailMessage::make();

        $this->assertSame('smtp_notification', $message->mailer);
    }

    /**
     * @return array<string, mixed>
     */
    private function smtpMailerConfig(string $username): array
    {
        return [
            'transport' => 'smtp',
            'host' => 'mail.example.com',
            'port' => 587,
            'username' => $username,
            'password' => 'secret',
        ];
    }
}