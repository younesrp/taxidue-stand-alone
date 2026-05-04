<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Booking;
use App\Mail\RideStarted;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class DriverController extends Controller
{
    public function updateLocation(Request $request)
    {
        $validated = $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $driver = Driver::findOrFail($validated['driver_id']);
        $driver->update([
            'current_lat' => $validated['lat'],
            'current_lng' => $validated['lng']
        ]);

        // Update ETA for active bookings
        $activeBooking = Booking::where('driver_id', $driver->id)
            ->where('status', 'started')
            ->first();

        if ($activeBooking) {
            $eta = $this->calculateETA(
                $validated['lat'],
                $validated['lng'],
                $activeBooking->dest_lat,
                $activeBooking->dest_lng
            );
            $activeBooking->update(['eta_minutes' => $eta]);
        }

        return response()->json(['success' => true]);
    }

    public function startRide(Request $request, $bookingId)
    {
        $booking = Booking::with('driver')->findOrFail($bookingId);
        
        // Generate unique tracking token
        $token = Str::random(32);
        
        $booking->update([
            'status' => 'started',
            'started_at' => now(),
            'tracking_token' => $token,
            'link_expires_at' => now()->addHours(24)
        ]);

        // Calculate initial ETA
        if ($booking->driver) {
            $eta = $this->calculateETA(
                $booking->driver->current_lat,
                $booking->driver->current_lng,
                $booking->dest_lat,
                $booking->dest_lng
            );
            $booking->update(['eta_minutes' => $eta]);
        }

        // Send email with tracking link
        // Mail::to($booking->client_email)->send(new RideStarted($booking));
        
        return response()->json([
            'success' => true,
            'message' => 'Course démarrée!',
            'tracking_url' => route('tracking.show', $token)
        ]);
    }

    public function completeRide($bookingId)
    {
        $booking = Booking::findOrFail($bookingId);
        
        $booking->update([
            'status' => 'completed',
            'completed_at' => now(),
            'link_expires_at' => now()
        ]);

        if ($booking->driver) {
            $booking->driver->update(['status' => 'available']);
        }



        return response()->json(['success' => true, 'message' => 'Course terminée']);
    }

    public function driverArrived($bookingId)
    {
        $booking = Booking::findOrFail($bookingId);
        
        return response()->json(['success' => true, 'message' => 'Chauffeur arrivé']);
    }

    private function calculateETA($fromLat, $fromLng, $toLat, $toLng)
    {
        try {
            $url = "http://router.project-osrm.org/route/v1/driving/{$fromLng},{$fromLat};{$toLng},{$toLat}?overview=false";
            $response = Http::get($url);
            $data = $response->json();
            
            if (isset($data['routes'][0]['duration'])) {
                return round($data['routes'][0]['duration'] / 60); // Convert seconds to minutes
            }
        } catch (\Exception $e) {
            \Log::error('ETA calculation error: ' . $e->getMessage());
        }
        
        return null;
    }
}
