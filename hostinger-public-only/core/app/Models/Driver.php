<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = [
        'name', 'phone', 'license_number', 
        'current_lat', 'current_lng', 'status'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
