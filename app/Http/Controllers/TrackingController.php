<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function show($token)
    {
        $booking = Booking::with('driver')
            ->where('tracking_token', $token)
            ->first();

        if (!$booking) {
            return view('tracking.expired', ['message' => 'Lien de suivi invalide']);
        }

        if ($booking->link_expires_at && $booking->link_expires_at < now()) {
            return view('tracking.expired', ['message' => 'Lien de suivi expiré']);
        }

        if ($booking->status === 'completed') {
            return view('tracking.expired', ['message' => 'Course terminée - Lien expiré']);
        }

        return view('tracking.show', compact('booking'));
    }

    public function getLocation($token)
    {
        $booking = Booking::with('driver')
            ->where('tracking_token', $token)
            ->where('link_expires_at', '>', now())
            ->firstOrFail();

        if (!$booking->driver) {
            return response()->json(['error' => 'Aucun chauffeur assigné'], 404);
        }

        return response()->json([
            'driver_lat' => $booking->driver->current_lat,
            'driver_lng' => $booking->driver->current_lng,
            'pickup_lat' => $booking->pickup_lat,
            'pickup_lng' => $booking->pickup_lng,
            'dest_lat' => $booking->dest_lat,
            'dest_lng' => $booking->dest_lng,
            'status' => $booking->status,
            'eta_minutes' => $booking->eta_minutes,
            'driver_name' => $booking->driver->name
        ]);
    }
}
