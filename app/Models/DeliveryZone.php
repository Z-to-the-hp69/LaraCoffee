<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DeliveryZone extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'distance_km' => 'float',
        'latitude' => 'float',
        'longitude' => 'float',
        'calculated_at' => 'datetime',
    ];

    public function township()
    {
        return $this->belongsTo(Township::class);
    }
}

