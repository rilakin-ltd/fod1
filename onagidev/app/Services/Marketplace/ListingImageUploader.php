<?php

namespace App\Services\Marketplace;

use App\Models\Listing;
use App\Models\ListingImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ListingImageUploader
{
    public function maxImages(): int
    {
        return 5;
    }

    /**
     * @param  list<UploadedFile>  $files
     */
    public function storeMany(Listing $listing, array $files): void
    {
        $existing = $listing->images()->count();
        $allowed = max(0, $this->maxImages() - $existing);

        foreach (array_slice($files, 0, $allowed) as $index => $file) {
            $path = $file->store("marketplace/listings/{$listing->id}", 'public');
            $isCover = $listing->images()->doesntExist() && $index === 0;

            ListingImage::query()->create([
                'listing_id' => $listing->id,
                'path' => $path,
                'sort_order' => $existing + $index,
                'is_cover' => $isCover,
            ]);
        }
    }

    public function deleteImage(ListingImage $image): void
    {
        Storage::disk('public')->delete($image->path);
        $wasCover = $image->is_cover;
        $listingId = $image->listing_id;
        $image->delete();

        if ($wasCover) {
            $next = ListingImage::query()->where('listing_id', $listingId)->orderBy('sort_order')->first();
            if ($next) {
                $next->update(['is_cover' => true]);
            }
        }
    }
}