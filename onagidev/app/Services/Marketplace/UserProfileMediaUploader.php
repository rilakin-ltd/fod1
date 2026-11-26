<?php

namespace App\Services\Marketplace;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserProfileMediaUploader
{
    public function storeAvatar(User $user, UploadedFile $file): void
    {
        $this->deleteAvatar($user);

        $path = $file->store('marketplace/profiles/'.$user->id, 'public');
        $user->update(['avatar_path' => $path]);
    }

    public function storeCover(User $user, UploadedFile $file): void
    {
        $this->deleteCover($user);

        $path = $file->store('marketplace/covers/'.$user->id, 'public');
        $user->update(['cover_path' => $path]);
    }

    public function deleteAvatar(User $user): void
    {
        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
            $user->update(['avatar_path' => null]);
        }
    }

    public function deleteCover(User $user): void
    {
        if ($user->cover_path) {
            Storage::disk('public')->delete($user->cover_path);
            $user->update(['cover_path' => null]);
        }
    }

    public function importAvatarFromUrl(User $user, string $url, bool $replace = false): bool
    {
        if (! $replace && $user->avatar_path) {
            return false;
        }

        $url = $this->normalizeRemoteAvatarUrl($url);

        try {
            $response = Http::timeout(20)
                ->withHeaders(['Accept' => 'image/*'])
                ->get($url);

            if (! $response->successful()) {
                return false;
            }

            $contentType = (string) $response->header('Content-Type');
            if ($contentType !== '' && ! str_starts_with($contentType, 'image/')) {
                return false;
            }

            $extension = match (true) {
                str_contains($contentType, 'png') => 'png',
                str_contains($contentType, 'webp') => 'webp',
                str_contains($contentType, 'gif') => 'gif',
                default => 'jpg',
            };

            $this->deleteAvatar($user);

            $path = 'marketplace/profiles/'.$user->id.'/google-'.Str::uuid().'.'.$extension;
            Storage::disk('public')->put($path, $response->body());
            $user->update(['avatar_path' => $path]);

            return true;
        } catch (\Throwable) {
            return false;
        }
    }

    private function normalizeRemoteAvatarUrl(string $url): string
    {
        if (! str_contains($url, 'googleusercontent.com')) {
            return $url;
        }

        $normalized = preg_replace('/=s\d+(-c)?(\?.*)?$/', '=s512', $url);

        return is_string($normalized) && $normalized !== '' ? $normalized : $url;
    }
}