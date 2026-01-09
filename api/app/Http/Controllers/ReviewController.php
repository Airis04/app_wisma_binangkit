<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Booking;
use App\Models\Homestay;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    /**
     * Get reviews for a homestay.
     */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'homestay_id' => 'required|exists:homestays,id',
        ]);

        $reviews = Review::where('homestay_id', $request->homestay_id)
            ->with('user:id,name,avatar')
            ->latest()
            ->paginate(10);

        return response()->json($reviews);
    }

    /**
     * Submit a review for a completed booking.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $user = $request->user();
        $booking = Booking::findOrFail($request->booking_id);

        // Verify the booking belongs to the user
        if ($booking->user_id !== $user->id) {
            throw ValidationException::withMessages([
                'booking_id' => 'This booking does not belong to you.',
            ]);
        }

        // Verify booking is completed (checkout date has passed)
        if ($booking->check_out > now()) {
            throw ValidationException::withMessages([
                'booking_id' => 'You can only review after your checkout date.',
            ]);
        }

        // Check if already reviewed
        if (Review::where('booking_id', $booking->id)->exists()) {
            throw ValidationException::withMessages([
                'booking_id' => 'You have already reviewed this booking.',
            ]);
        }

        $review = Review::create([
            'homestay_id' => $booking->homestay_id,
            'user_id' => $user->id,
            'booking_id' => $booking->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        $review->load('user:id,name,avatar');

        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully!',
            'review' => $review,
        ], 201);
    }

    /**
     * Check if user can review a booking.
     */
    public function canReview(Request $request, Booking $booking): JsonResponse
    {
        $user = $request->user();

        // Check if booking belongs to user
        if ($booking->user_id !== $user->id) {
            return response()->json(['can_review' => false, 'reason' => 'Not your booking']);
        }

        // Check if checkout passed
        if ($booking->check_out > now()) {
            return response()->json(['can_review' => false, 'reason' => 'Checkout date not passed']);
        }

        // Check if already reviewed
        if (Review::where('booking_id', $booking->id)->exists()) {
            return response()->json(['can_review' => false, 'reason' => 'Already reviewed']);
        }

        return response()->json(['can_review' => true]);
    }

    /**
     * Get review for a booking (if exists).
     */
    public function getBookingReview(Request $request, Booking $booking): JsonResponse
    {
        $user = $request->user();

        // Check if booking belongs to user
        if ($booking->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $review = Review::where('booking_id', $booking->id)
            ->with('user:id,name')
            ->first();

        if (!$review) {
            return response()->json(['message' => 'Review not found'], 404);
        }

        return response()->json(['review' => $review]);
    }
}
