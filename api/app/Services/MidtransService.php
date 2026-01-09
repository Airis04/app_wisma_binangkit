<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected ?string $serverKey;
    protected ?string $clientKey;
    protected bool $isProduction;
    protected string $baseUrl;

    public function __construct()
    {
        $this->serverKey = config('services.midtrans.server_key');
        $this->clientKey = config('services.midtrans.client_key');
        $this->isProduction = (bool) config('services.midtrans.is_production', false);
        $this->baseUrl = $this->isProduction 
            ? 'https://app.midtrans.com' 
            : 'https://app.sandbox.midtrans.com';
    }

    /**
     * Create Snap transaction token.
     */
    public function createSnapToken(Booking $booking): array
    {
        $url = $this->baseUrl . '/snap/v1/transactions';

        $payload = [
            'transaction_details' => [
                'order_id' => 'BOOKING-' . $booking->id . '-' . time(),
                'gross_amount' => (int) $booking->total_price,
            ],
            'customer_details' => [
                'first_name' => $booking->user->name,
                'email' => $booking->user->email,
                'phone' => $booking->user->phone ?? '',
            ],
            'item_details' => [
                [
                    'id' => 'homestay-' . $booking->homestay_id,
                    'price' => (int) ($booking->total_price / $booking->nights),
                    'quantity' => $booking->nights,
                    'name' => substr($booking->homestay->name, 0, 50),
                ],
            ],
            'callbacks' => [
                'finish' => config('app.url', 'http://localhost:8000') . '/booking/success',
                'unfinish' => config('app.url', 'http://localhost:8000') . '/my-bookings',
                'error' => config('app.url', 'http://localhost:8000') . '/my-bookings',
            ],
        ];

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                ->post($url, $payload);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'token' => $data['token'] ?? null,
                    'redirect_url' => $data['redirect_url'] ?? null,
                ];
            }

            Log::error('Midtrans Snap Error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'success' => false,
                'message' => 'Failed to create payment',
                'error' => $response->json(),
            ];
        } catch (\Exception $e) {
            Log::error('Midtrans Exception', [
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Handle notification from Midtrans.
     */
    public function handleNotification(array $notification): array
    {
        // Log incoming notification
        Log::info('Midtrans Notification Received', ['notification' => $notification]);

        $orderId = $notification['order_id'] ?? '';
        $transactionStatus = $notification['transaction_status'] ?? '';
        $fraudStatus = $notification['fraud_status'] ?? 'accept';

        // Extract booking ID from order_id (format: BOOKING-{id}-{timestamp})
        $parts = explode('-', $orderId);
        $bookingId = $parts[1] ?? null;

        if (!$bookingId) {
            Log::error('Invalid order ID format', ['order_id' => $orderId]);
            return ['success' => false, 'message' => 'Invalid order ID'];
        }

        $booking = Booking::find($bookingId);
        if (!$booking) {
            Log::error('Booking not found', ['booking_id' => $bookingId]);
            return ['success' => false, 'message' => 'Booking not found'];
        }

        $status = $this->mapTransactionStatus($transactionStatus, $fraudStatus);
        
        $booking->update([
            'status' => $status,
            'payment_id' => $notification['transaction_id'] ?? null,
            'paid_at' => $status === 'paid' ? now() : null,
        ]);

        Log::info('Booking status updated', [
            'booking_id' => $booking->id,
            'old_status' => $booking->getOriginal('status'),
            'new_status' => $status,
            'transaction_status' => $transactionStatus,
        ]);

        return [
            'success' => true,
            'booking' => $booking,
            'status' => $status,
        ];
    }

    /**
     * Map Midtrans transaction status to our booking status.
     */
    protected function mapTransactionStatus(string $transactionStatus, string $fraudStatus): string
    {
        if ($transactionStatus === 'capture' || $transactionStatus === 'settlement') {
            if ($fraudStatus === 'accept') {
                return 'paid';
            }
        }

        if (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            return 'cancelled';
        }

        return 'pending';
    }

    /**
     * Get client key for frontend.
     */
    public function getClientKey(): ?string
    {
        return $this->clientKey;
    }
}
