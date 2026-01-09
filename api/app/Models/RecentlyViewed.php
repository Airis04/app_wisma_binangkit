<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecentlyViewed extends Model
{
    use HasFactory;

    protected $table = 'recently_viewed';
    
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'homestay_id',
        'viewed_at',
    ];

    protected function casts(): array
    {
        return [
            'viewed_at' => 'datetime',
        ];
    }

    /**
     * Get the user that viewed the homestay.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the homestay that was viewed.
     */
    public function homestay()
    {
        return $this->belongsTo(Homestay::class);
    }
}
