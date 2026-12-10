<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Support\Marketplace\SellerAccess;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'google_id',
        'phone',
        'avatar_path',
        'cover_path',
        'cover_aspect',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password_set_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'last_seen_at' => 'datetime',
        ];
    }

    public function usesGoogleSignIn(): bool
    {
        return filled($this->google_id);
    }

    public function hasPasswordLogin(): bool
    {
        return $this->password_set_at !== null;
    }

    public function canSetPasswordWithoutCurrent(): bool
    {
        return $this->usesGoogleSignIn() && ! $this->hasPasswordLogin();
    }

    public function hasVerifiedEmail(): bool
    {
        return $this->email_verified_at !== null;
    }

    public function sellerProfile(): HasOne
    {
        return $this->hasOne(SellerProfile::class);
    }

    public function sellerProfileMemberships(): HasMany
    {
        return $this->hasMany(SellerProfileMember::class);
    }

    public function sellerWorkspace(): ?SellerProfile
    {
        return SellerAccess::workspace($this);
    }

    public function hasSellerAccess(): bool
    {
        return $this->sellerProfile !== null
            || $this->sellerProfileMemberships()->exists();
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isSeller(): bool
    {
        return $this->role === UserRole::Seller
            || $this->sellerProfile !== null
            || $this->sellerProfileMemberships()->exists();
    }

    public function buyerConversations(): HasMany
    {
        return $this->hasMany(Conversation::class, 'buyer_id');
    }

    public function listingFavourites(): HasMany
    {
        return $this->hasMany(ListingFavourite::class);
    }

    public function favouriteListingIds(): array
    {
        return $this->bookmarkedListingIds();
    }

    /**
     * @return list<int>
     */
    public function likedListingIds(): array
    {
        return $this->listingFavourites()
            ->where('type', \App\Enums\ListingFavouriteType::Like)
            ->pluck('listing_id')
            ->all();
    }

    /**
     * @return list<int>
     */
    public function bookmarkedListingIds(): array
    {
        return $this->listingFavourites()
            ->where('type', \App\Enums\ListingFavouriteType::Bookmark)
            ->pluck('listing_id')
            ->all();
    }

    public function likedListingsCount(): int
    {
        return $this->listingFavourites()
            ->where('type', \App\Enums\ListingFavouriteType::Like)
            ->count();
    }

    public function bookmarkedListingsCount(): int
    {
        return $this->listingFavourites()
            ->where('type', \App\Enums\ListingFavouriteType::Bookmark)
            ->count();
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

    public function profileInitials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= Str::upper(Str::substr($part, 0, 1));
        }

        return $initials !== '' ? $initials : '?';
    }
}
