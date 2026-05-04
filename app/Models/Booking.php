<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'client_name', 'client_phone', 'client_email',
        'pickup_lat', 'pickup_lng', 'pickup_address',
        'dest_lat', 'dest_lng', 'dest_address',
        'distance_km', 'price', 'driver_id', 'status',
        'tracking_token', 'eta_minutes', 'link_expires_at',
        'started_at', 'completed_at'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'link_expires_at' => 'datetime',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
