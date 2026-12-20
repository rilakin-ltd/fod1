<?php

namespace App\Notifications\Marketplace;

use App\Support\Mail\MarketplaceMailMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WelcomeAccountNotification extends Notification
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): \Illuminate\Notifications\Messages\MailMessage
    {
        $name = trim((string) $notifiable->name);
        $greeting = $name !== '' ? "Hello {$name}," : 'Hello,';

        $brand = (string) config('marketplace.seo.site_name', config('marketplace.short_name', 'LunaMart'));

        return MarketplaceMailMessage::make()
            ->subject('Welcome to '.$brand)
            ->greeting($greeting)
            ->line('Your account is ready. You can browse products, save favourites, message sellers, and upgrade to a shop whenever you are ready to sell.')
            ->action('Open your account', route('marketplace.account'))
            ->line('Thank you for joining '.$brand.'.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'kind' => 'welcome',
            'title' => 'Welcome to '.config('marketplace.seo.site_name', config('marketplace.short_name', 'LunaMart')),
            'message' => 'Your account is ready. Browse products, save favourites, and message sellers - or open a shop when you are ready to sell.',
            'url' => route('marketplace.account'),
        ];
    }
}