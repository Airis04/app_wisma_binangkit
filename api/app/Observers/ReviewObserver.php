<?php

namespace App\Observers;

use App\Models\Review;

class ReviewObserver
{
    /**
     * Handle the Review "created" event.
     */
    public function created(Review $review): void
    {
        $this->updateHomestayRating($review);
    }

    /**
     * Handle the Review "updated" event.
     */
    public function updated(Review $review): void
    {
        $this->updateHomestayRating($review);
    }

    /**
     * Handle the Review "deleted" event.
     */
    public function deleted(Review $review): void
    {
        $this->updateHomestayRating($review);
    }

    /**
     * Update homestay rating and review count based on all reviews.
     */
    private function updateHomestayRating(Review $review): void
    {
        $homestay = $review->homestay;
        
        // Calculate average rating from all reviews
        $avgRating = $homestay->reviews()->avg('rating');
        $reviewCount = $homestay->reviews()->count();
        
        // Update homestay
        $homestay->update([
            'rating' => $avgRating ? round($avgRating, 1) : 0.0,
            'review_count' => $reviewCount,
        ]);
    }
}
