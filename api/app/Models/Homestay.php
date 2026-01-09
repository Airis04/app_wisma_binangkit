<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Homestay extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'latitude',
        'longitude',
        'description',
        'price_per_night',
        'rating',
        'review_count',
        'image',
        'category',
        'is_featured',
    ];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return [
            'price_per_night' => 'decimal:2',
            'rating' => 'decimal:1',
            'is_featured' => 'boolean',
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
        ];
    }

    /**
     * Get the full URL for the image.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        // If it's already a full URL, return as-is
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        // Otherwise, generate URL from storage
        return Storage::disk('public')->url($this->image);
    }

    /**
     * Get the bookmarks for this homestay.
     */
    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    /**
     * Get users who bookmarked this homestay.
     */
    public function bookmarkedBy()
    {
        return $this->belongsToMany(User::class, 'bookmarks')->withTimestamps();
    }

    /**
     * Get recently viewed records for this homestay.
     */
    public function recentlyViewed()
    {
        return $this->hasMany(RecentlyViewed::class);
    }

    /**
     * Check if homestay is bookmarked by a user.
     */
    public function isBookmarkedBy(?User $user): bool
    {
        if (!$user) return false;
        return $this->bookmarks()->where('user_id', $user->id)->exists();
    }

    /**
     * Get the gallery images for this homestay.
     */
    public function images()
    {
        return $this->hasMany(HomestayImage::class)->orderBy('sort_order');
    }

    /**
     * Get the facilities for this homestay.
     */
    public function facilities()
    {
        return $this->hasMany(HomestayFacility::class);
    }

    /**
     * Get the details for this homestay.
     */
    public function details()
    {
        return $this->hasMany(HomestayDetail::class);
    }

    /**
     * Get the reviews for this homestay.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class)->latest();
    }

    /**
     * Calculate average rating from reviews.
     */
    public function calculateRatingFromReviews(): float
    {
        $avgRating = $this->reviews()->avg('rating');
        return $avgRating ? round($avgRating, 1) : 0.0;
    }

    /**
     * Get actual review count from database.
     */
    public function getActualReviewCount(): int
    {
        return $this->reviews()->count();
    }
}
