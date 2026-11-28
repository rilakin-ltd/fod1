<?php

namespace App\Models;

use App\Enums\ListingFavouriteType;
use App\Enums\ListingCondition;
use App\Enums\ListingModerationStatus;
use App\Enums\ListingOfferType;
use App\Enums\ListingStatus;
use App\Enums\PriceType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Services\Marketplace\CategoryCatalogue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Listing extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'seller_profile_id',
        'offer_type',
        'category_id',
        'category_catalogue_version',
        'listing_type',
        'listing_attributes',
        'price_mode',
        'currency',
        'payment_basis',
        'county_id',
        'town',
        'title',
        'slug',
        'description',
        'service_specialty',
        'price',
        'compare_at_price',
        'price_type',
        'condition',
        'stock_quantity',
        'status',
        'moderation_status',
        'rejection_reason',
        'views_count',
        'published_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'offer_type' => ListingOfferType::class,
            'price_type' => PriceType::class,
            'condition' => ListingCondition::class,
            'status' => ListingStatus::class,
            'moderation_status' => ListingModerationStatus::class,
            'listing_attributes' => 'array',
            'stock_quantity' => 'integer',
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Listing $listing) {
            if (empty($listing->slug)) {
                $listing->slug = static::uniqueSlug(Str::slug($listing->title));
            }
        });
    }

    public static function uniqueSlug(string $base): string
    {
        $slug = $base ?: 'listing';
        $i = 1;
        while (static::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }

    public function sellerProfile(): BelongsTo
    {
        return $this->belongsTo(SellerProfile::class);
    }

    public function county(): BelongsTo
    {
        return $this->belongsTo(County::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ListingImage::class)->orderBy('sort_order');
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function favourites(): HasMany
    {
        return $this->hasMany(ListingFavourite::class);
    }

    public function isFavouritedBy(?User $user): bool
    {
        return $this->isBookmarkedBy($user);
    }

    public function isLikedBy(?User $user): bool
    {
        return $this->hasFavouriteType($user, ListingFavouriteType::Like);
    }

    public function isBookmarkedBy(?User $user): bool
    {
        return $this->hasFavouriteType($user, ListingFavouriteType::Bookmark);
    }

    public function hasFavouriteType(?User $user, ListingFavouriteType $type): bool
    {
        if (! $user) {
            return false;
        }

        return $this->favourites()
            ->where('user_id', $user->id)
            ->where('type', $type)
            ->exists();
    }

    public function coverImage(): ?ListingImage
    {
        return $this->images->firstWhere('is_cover', true) ?? $this->images->first();
    }

    public function coverUrl(): ?string
    {
        $cover = $this->coverImage();

        return $cover ? Storage::disk('public')->url($cover->path) : null;
    }

    public function catalogueCategoryName(): ?string
    {
        if (! $this->category_id) {
            return null;
        }

        return app(CategoryCatalogue::class)->categoryName($this->category_id);
    }

    public function catalogueCategoryBreadcrumb(): string
    {
        if (! $this->category_id) {
            return '';
        }

        return app(CategoryCatalogue::class)->breadcrumbLabel($this->category_id);
    }

    public function isService(): bool
    {
        if ($this->listing_type === 'service') {
            return true;
        }

        return $this->offer_type === ListingOfferType::Service;
    }

    public function metaLine(): string
    {
        $parts = [$this->county?->name];

        if ($this->isService()) {
            $parts[] = 'Service';
            if ($this->service_specialty) {
                $parts[] = $this->service_specialty;
            }
        } else {
            $parts[] = $this->condition?->label() ?? '';
            $stock = $this->stockLabel();
            if ($stock) {
                $parts[] = $stock;
            }
        }

        return implode(' · ', array_filter($parts));
    }

    public function stockLabel(): ?string
    {
        if ($this->isService() || $this->stock_quantity === null) {
            return null;
        }

        if ($this->stock_quantity === 0) {
            return 'Out of stock';
        }

        return $this->stock_quantity === 1
            ? '1 in stock'
            : number_format($this->stock_quantity) . ' in stock';
    }

    public function isInStock(): bool
    {
        if ($this->isService()) {
            return true;
        }

        return $this->stock_quantity === null || $this->stock_quantity > 0;
    }

    public function hasDiscount(): bool
    {
        return $this->compare_at_price !== null
            && $this->price !== null
            && (float) $this->compare_at_price > (float) $this->price;
    }

    public function discountPercent(): ?int
    {
        if (! $this->hasDiscount()) {
            return null;
        }

        $old = (float) $this->compare_at_price;
        $new = (float) $this->price;

        return (int) round((1 - ($new / $old)) * 100);
    }

    public function currencySymbol(): string
    {
        return (string) config('marketplace.currency_symbol', 'KSh');
    }

    public function formattedPrice(): string
    {
        $symbol = $this->currencySymbol();

        return match ($this->price_type) {
            PriceType::Contact => 'Contact for price',
            PriceType::Negotiable => $this->price !== null
                ? $symbol . ' ' . number_format((float) $this->price) . ' · Negotiable'
                : 'Negotiable',
            default => $this->price !== null
                ? $symbol . ' ' . number_format((float) $this->price)
                : $symbol . ' -',
        };
    }

    public function formattedCompareAtPrice(): ?string
    {
        if (! $this->hasDiscount()) {
            return null;
        }

        return $this->currencySymbol().' '.number_format((float) $this->compare_at_price);
    }

    /**
     * @param  Builder<Listing>  $query
     */
    public function scopePublicCatalog(Builder $query): Builder
    {
        return $query
            ->where('status', ListingStatus::Published)
            ->where('moderation_status', ListingModerationStatus::Approved)
            ->where(function (Builder $q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });
    }

    /**
     * @param  Builder<Listing>  $query
     */
    public function scopeRecentPublic(Builder $query): Builder
    {
        return $query->publicCatalog()->latest('published_at');
    }
}