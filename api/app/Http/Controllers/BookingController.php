<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Homestay;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    protected MidtransService $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    /**
     * Get user's bookings.
     */
    public function index(Request $request): JsonResponse
    {
        $bookings = $request->user()
            ->bookings()
            ->with(['homestay', 'review'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Add can_review flag
        $bookings->getCollection()->transform(function ($booking) {
            $booking->can_review = $booking->check_out < now() && !$booking->review;
            return $booking;
        });

        return response()->json($bookings);
    }

    /**
     * Create new booking.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'homestay_id' => 'required|exists:homestays,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1|max:10',
        ]);

        $homestay = Homestay::findOrFail($validated['homestay_id']);
        
        // Calculate total price
        $checkIn = \Carbon\Carbon::parse($validated['check_in']);
        $checkOut = \Carbon\Carbon::parse($validated['check_out']);
        $nights = $checkIn->diffInDays($checkOut);
        $totalPrice = $nights * $homestay->price_per_night;

        // Create booking
        $booking = $request->user()->bookings()->create([
            'homestay_id' => $homestay->id,
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'guests' => $validated['guests'],
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        // Create Midtrans snap token
        $snapResult = $this->midtransService->createSnapToken($booking);

        if ($snapResult['success']) {
            $booking->update([
                'payment_token' => $snapResult['token'],
                'payment_url' => $snapResult['redirect_url'],
            ]);

            return response()->json([
                'message' => 'Booking created successfully',
                'booking' => $booking->load('homestay'),
                'payment' => [
                    'token' => $snapResult['token'],
                    'redirect_url' => $snapResult['redirect_url'],
                    'client_key' => $this->midtransService->getClientKey(),
                ],
            ], 201);
        }

        return response()->json([
            'message' => 'Booking created but payment setup failed',
            'booking' => $booking->load('homestay'),
            'payment_error' => $snapResult['message'] ?? 'Unknown error',
        ], 201);
    }

    /**
     * Get booking detail.
     */
    public function show(Request $request, Booking $booking): JsonResponse
    {
        // Ensure user owns this booking
        if ($booking->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'booking' => $booking->load('homestay'),
            'payment' => [
                'token' => $booking->payment_token,
                'redirect_url' => $booking->payment_url,
                'client_key' => $this->midtransService->getClientKey(),
            ],
        ]);
    }

    /**
     * Check booking payment status.
     */
    public function checkStatus(Request $request, Booking $booking): JsonResponse
    {
        // Ensure user owns this booking
        if ($booking->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'booking_id' => $booking->id,
            'status' => $booking->status,
            'is_paid' => $booking->isPaid(),
            'paid_at' => $booking->paid_at,
            'payment_id' => $booking->payment_id,
        ]);
    }

    /**
     * Handle Midtrans notification callback.
     */
    public function handleNotification(Request $request): JsonResponse
    {
        $notification = $request->all();
        
        $result = $this->midtransService->handleNotification($notification);

        if ($result['success']) {
            return response()->json(['message' => 'OK']);
        }

        return response()->json(['message' => $result['message']], 400);
    }

    /**
     * Cancel booking.
     */
    public function cancel(Request $request, Booking $booking): JsonResponse
    {
        // Ensure user owns this booking
        if ($booking->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (!$booking->isPending()) {
            return response()->json(['message' => 'Cannot cancel this booking'], 400);
        }

        $booking->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'Booking cancelled',
            'booking' => $booking,
        ]);
    }

    /**
     * Get Midtrans client key for frontend.
     */
    public function getPaymentConfig(): JsonResponse
    {
        return response()->json([
            'client_key' => $this->midtransService->getClientKey(),
            'is_production' => config('services.midtrans.is_production', false),
        ]);
    }
}
