<?php

namespace App\Services\Marketplace;

use App\Models\SellerProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SellerProfileMediaUploader
{
    public function storeAvatar(SellerProfile $profile, UploadedFile $file): void
    {
        $this->deleteAvatar($profile);

        $path = $file->store('marketplace/shops/'.$profile->id.'/avatar', 'public');
        $profile->update(['avatar_path' => $path]);
    }

    public function storeCover(SellerProfile $profile, UploadedFile $file): void
    {
        $this->deleteCover($profile);

        $path = $file->store('marketplace/shops/'.$profile->id.'/cover', 'public');
        $profile->update(['cover_path' => $path]);
    }

    public function deleteAvatar(SellerProfile $profile): void
    {
        if ($profile->avatar_path) {
            Storage::disk('public')->delete($profile->avatar_path);
            $profile->update(['avatar_path' => null]);
        }
    }

    public function deleteCover(SellerProfile $profile): void
    {
        if ($profile->cover_path) {
            Storage::disk('public')->delete($profile->cover_path);
            $profile->update(['cover_path' => null]);
        }
    }
}