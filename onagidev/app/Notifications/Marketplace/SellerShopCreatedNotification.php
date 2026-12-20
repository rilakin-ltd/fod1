<?php

namespace App\Notifications\Marketplace;

use App\Models\SellerProfile;
use App\Support\Mail\MarketplaceMailMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SellerShopCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public SellerProfile $sellerProfile,
        public bool $activeImmediately,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): \Illuminate\Notifications\Messages\MailMessage
    {
        $shopName = $this->sellerProfile->display_name;
        $name = trim((string) $notifiable->name);
        $greeting = $name !== '' ? "Congratulations {$name}!" : 'Congratulations!';

        $message = MarketplaceMailMessage::make()
            ->subject($this->activeImmediately
                ? "Your shop “{$shopName}” is live"
                : "Shop “{$shopName}” submitted for review")
            ->greeting($greeting);

        $brand = (string) config('marketplace.short_name', 'LunaMart');

        if ($this->activeImmediately) {
            $message->line("Your seller profile “{$shopName}” is active on {$brand}.")
                ->line('You can add listings, manage your storefront, and start connecting with buyers.')
                ->action('Seller dashboard', route('marketplace.seller.dashboard'));
        } else {
            $message->line("We received your shop profile “{$shopName}”.")
                ->line('Our team will review it shortly. You will be notified when your shop is approved and listings can go live.')
                ->action('View account', route('marketplace.account'));
        }

        return $message->line('Thank you for building with '.$brand.'.');
    }

    public function toArray(object $notifiable): array
    {
        $shopName = $this->sellerProfile->display_name;

        if ($this->activeImmediately) {
            return [
                'kind' => 'seller_shop_active',
                'title' => 'Your shop is live',
                'message' => "“{$shopName}” is active. Head to your seller dashboard to add listings.",
                'url' => route('marketplace.seller.dashboard'),
            ];
        }

        return [
            'kind' => 'seller_shop_pending',
            'title' => 'Shop submitted',
            'message' => "“{$shopName}” is pending verification. We will notify you when it is approved.",
            'url' => route('marketplace.account'),
        ];
    }
}