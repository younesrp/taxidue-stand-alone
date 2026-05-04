<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Booking;
use Illuminate\Http\Request;

class DriverBookingController extends Controller
{
    public function getBookings($driverId)
    {
        $driver = Driver::findOrFail($driverId);
        
        $bookings = Booking::where(function($query) use ($driverId) {
            $query->where('driver_id', $driverId)
                  ->orWhere('status', 'pending');
        })
        ->whereIn('status', ['pending', 'accepted', 'started'])
        ->orderBy('created_at', 'desc')
        ->get();

        return response()->json(['bookings' => $bookings]);
    }
}
