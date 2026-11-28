<?php

namespace App\Models;

use App\Enums\SellerStatus;
use App\Enums\SellerType;
use App\Support\Marketplace\ReservedPathSegments;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SellerProfile extends Model
{
    protected $fillable = [
        'user_id',
        'slug',
        'seller_type',
        'display_name',
        'avatar_path',
        'cover_path',
        'cover_aspect',
        'county_id',
        'constituency_id',
        'town',
        'building_name',
        'building_address',
        'latitude',
        'longitude',
        'floor',
        'shop_number',
        'description',
        'whatsapp',
        'website',
        'show_public_email',
        'show_public_phone',
        'status',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'seller_type' => SellerType::class,
            'status' => SellerStatus::class,
            'show_public_email' => 'boolean',
            'show_public_phone' => 'boolean',
            'verified_at' => 'datetime',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (SellerProfile $profile) {
            if (empty($profile->slug)) {
                $profile->slug = static::uniqueSlug(Str::slug($profile->display_name));
            }
        });
    }

    public static function uniqueSlug(string $base): string
    {
        $slug = $base ?: 'shop';
        $i = 1;
        while (
            static::query()->where('slug', $slug)->exists()
            || ReservedPathSegments::isReserved($slug)
        ) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function storefrontUrl(): string
    {
        return route('marketplace.shops.show', $this->slug);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function county(): BelongsTo
    {
        return $this->belongsTo(County::class);
    }

    public function constituency(): BelongsTo
    {
        return $this->belongsTo(Constituency::class);
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    /**
     * @return HasMany<SellerReview, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(SellerReview::class);
    }

    public function averageRating(): ?float
    {
        $avg = $this->reviews_avg_rating ?? $this->average_rating ?? null;

        return $avg !== null ? round((float) $avg, 1) : null;
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(SellerProfileMember::class);
    }

    public function isOwnedBy(User $user): bool
    {
        return $this->user_id === $user->id;
    }

    public function activePublishedListingsCount(): int
    {
        return $this->listings()
            ->where('status', \App\Enums\ListingStatus::Published)
            ->where('moderation_status', \App\Enums\ListingModerationStatus::Approved)
            ->count();
    }

    public function isActive(): bool
    {
        return $this->status === SellerStatus::Active;
    }

    public function isServiceOriented(): bool
    {
        return $this->seller_type?->isServiceOriented() ?? false;
    }

    public function usesPhysicalPremises(): bool
    {
        return $this->seller_type?->usesPhysicalPremises() ?? false;
    }

    public function formattedPhysicalPremises(): ?string
    {
        if ($this->latitude === null || $this->longitude === null) {
            return null;
        }

        $parts = array_filter([
            $this->building_name,
            $this->shop_number ? 'Shop '.$this->shop_number : null,
            $this->floor ? 'Floor '.$this->floor : null,
        ]);

        if ($parts !== []) {
            return implode(' · ', $parts);
        }

        return $this->building_address ?: null;
    }

    public function mapUrl(): ?string
    {
        if ($this->latitude === null || $this->longitude === null) {
            return null;
        }

        return 'https://www.openstreetmap.org/?mlat='.$this->latitude.'&mlon='.$this->longitude.'#map=18/'.$this->latitude.'/'.$this->longitude;
    }

    public function whatsappDigits(): string
    {
        return preg_replace('/\D+/', '', (string) $this->whatsapp) ?? '';
    }

    public function whatsappUrl(?string $prefillText = null): ?string
    {
        $digits = $this->whatsappDigits();
        if ($digits === '') {
            return null;
        }

        $url = 'https://wa.me/'.$digits;
        if ($prefillText !== null && trim($prefillText) !== '') {
            $url .= '?text='.rawurlencode($prefillText);
        }

        return $url;
    }

    public function whatsappUrlForListing(Listing $listing): ?string
    {
        $productUrl = route('marketplace.products.show', $listing->slug, absolute: true);
        $lines = [
            "Hello, I'm interested in this listing:",
            $listing->title,
            $productUrl,
        ];

        return $this->whatsappUrl(implode("\n", $lines));
    }

    public function avatarUrl(): ?string
    {
        return $this->avatar_path
            ? Storage::disk('public')->url($this->avatar_path)
            : null;
    }

    public function coverUrl(): ?string
    {
        return $this->cover_path
            ? Storage::disk('public')->url($this->cover_path)
            : null;
    }

    public function shopInitials(): string
    {
        $parts = preg_split('/\s+/', trim($this->display_name)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= Str::upper(Str::substr($part, 0, 1));
        }

        return $initials !== '' ? $initials : '?';
    }

    /**
     * Public storefront logo: shop avatar, then account avatar.
     */
    public function publicAvatarUrl(): ?string
    {
        return $this->avatarUrl() ?? $this->user?->avatarUrl();
    }

    /**
     * Public storefront cover: shop cover, then account cover.
     */
    public function publicCoverUrl(): ?string
    {
        return $this->coverUrl() ?? $this->user?->coverUrl();
    }

    public function publicCoverAspect(): string
    {
        if ($this->cover_path) {
            return \App\Support\Marketplace\CoverAspect::normalize($this->cover_aspect);
        }

        if ($this->user?->cover_path) {
            return \App\Support\Marketplace\CoverAspect::normalize($this->user->cover_aspect);
        }

        return 'banner-standard';
    }

    public function publicAvatarInitials(): string
    {
        if ($this->avatarUrl() || $this->user?->avatarUrl()) {
            return '';
        }

        return $this->shopInitials() !== '?' ? $this->shopInitials() : $this->user?->profileInitials() ?? '?';
    }
}