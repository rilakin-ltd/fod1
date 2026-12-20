<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class StaticAssetController extends Controller
{
    public function faviconIco(Request $request): BinaryFileResponse
    {
        if ($this->isMarketplaceHost($request)) {
            return $this->fileFromPublic((string) config('marketplace.favicon', 'images/lunamart-favicon-32.png'), 'image/png', 86400);
        }

        return $this->fileFromPublic('favicon.svg', 'image/svg+xml', 86400);
    }

    public function faviconSvg(Request $request): BinaryFileResponse
    {
        if ($this->isMarketplaceHost($request)) {
            return $this->fileFromPublic((string) config('marketplace.favicon', 'images/lunamart-favicon-32.png'), 'image/png', 86400);
        }

        return $this->fileFromPublic('favicon.svg', 'image/svg+xml', 86400);
    }

    public function landingHeroImage(string $filename): BinaryFileResponse
    {
        $filename = basename($filename);
        if (! preg_match('/\.jpe?g$/i', $filename)) {
            abort(404);
        }

        return $this->fileFromPublic('landingpage/imgs/'.$filename, 'image/jpeg', 31536000, true);
    }

    public function publicImage(string $filename): BinaryFileResponse
    {
        $filename = basename($filename);
        if (! preg_match('/\.(png|jpe?g|svg|webp)$/i', $filename)) {
            abort(404);
        }

        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $mime = match ($extension) {
            'svg' => 'image/svg+xml',
            'webp' => 'image/webp',
            'jpg', 'jpeg' => 'image/jpeg',
            default => 'image/png',
        };

        return $this->fileFromPublic('images/'.$filename, $mime, 31536000, true);
    }

    private function isMarketplaceHost(Request $request): bool
    {
        if (! filter_var(config('domains.routing_enabled'), FILTER_VALIDATE_BOOLEAN)) {
            return false;
        }

        $configured = parse_url((string) config('domains.marketplace_url', ''), PHP_URL_HOST)
            ?: (string) config('domains.marketplace', '');

        return strcasecmp($request->getHost(), $configured) === 0;
    }

    private function fileFromPublic(
        string $relativePath,
        string $contentType,
        int $maxAgeSeconds,
        bool $immutable = false,
    ): BinaryFileResponse {
        $path = public_path($relativePath);
        abort_unless(is_file($path), 404);

        $cacheControl = 'public, max-age='.$maxAgeSeconds;
        if ($immutable) {
            $cacheControl .= ', immutable';
        }

        return response()->file($path, [
            'Content-Type' => $contentType,
            'Cache-Control' => $cacheControl,
        ]);
    }
}