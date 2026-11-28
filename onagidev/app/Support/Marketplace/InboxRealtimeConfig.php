<?php

namespace App\Support\Marketplace;

class InboxRealtimeConfig
{
    /**
     * @return array<string, mixed>|null
     */
    public static function echoClientConfig(): ?array
    {
        $driver = (string) config('broadcasting.default', 'null');
        if ($driver === 'reverb' && filled(env('REVERB_APP_KEY'))) {
            $host = env('REVERB_HOST', 'localhost');
            $port = (int) env('REVERB_PORT', 8080);
            $scheme = env('REVERB_SCHEME', 'http');

            return [
                'driver' => 'reverb',
                'key' => (string) env('REVERB_APP_KEY'),
                'wsHost' => $host,
                'wsPort' => $port,
                'wssPort' => $port,
                'forceTLS' => $scheme === 'https',
                'enabledTransports' => $scheme === 'https' ? ['wss'] : ['ws'],
                'authEndpoint' => url('/broadcasting/auth'),
            ];
        }

        if ($driver === 'pusher' && filled(env('PUSHER_APP_KEY'))) {
            return [
                'driver' => 'pusher',
                'key' => (string) env('PUSHER_APP_KEY'),
                'cluster' => (string) env('PUSHER_APP_CLUSTER', 'mt1'),
                'authEndpoint' => url('/broadcasting/auth'),
            ];
        }

        return null;
    }
}