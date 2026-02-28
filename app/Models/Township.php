<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Township extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function shippingRate()
    {
        return $this->hasOne(ShippingRate::class);
    }

    public function deliveryZone()
    {
        return $this->hasOne(DeliveryZone::class);
    }
}
