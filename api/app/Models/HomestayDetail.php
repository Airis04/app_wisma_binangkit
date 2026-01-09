<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomestayDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'homestay_id',
        'key',
        'value',
        'icon',
    ];

    public function homestay()
    {
        return $this->belongsTo(Homestay::class);
    }
}
