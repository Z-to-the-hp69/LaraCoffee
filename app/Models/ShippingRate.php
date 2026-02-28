<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ShippingRate extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function township()
    {
        return $this->belongsTo(Township::class);
    }
}

