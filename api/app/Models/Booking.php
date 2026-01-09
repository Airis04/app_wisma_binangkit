<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'homestay_id',
        'check_in',
        'check_out',
        'guests',
        'total_price',
        'status',
        'payment_id',
        'payment_url',
        'payment_token',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'total_price' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * Get the user that owns the booking.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the homestay for this booking.
     */
    public function homestay()
    {
        return $this->belongsTo(Homestay::class);
    }

    /**
     * Get the review for this booking.
     */
    public function review()
    {
        return $this->hasOne(Review::class);
    }

    /**
     * Calculate number of nights.
     */
    public function getNightsAttribute(): int
    {
        return $this->check_in->diffInDays($this->check_out);
    }

    /**
     * Check if booking is pending payment.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if booking is paid.
     */
    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }
}
