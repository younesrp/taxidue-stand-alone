<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Mail\BookingConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\FCMController;

class BookingController extends Controller
{
    private const EUROPE_MIN_LAT = 34.5;
    private const EUROPE_MAX_LAT = 71.5;
    private const EUROPE_MIN_LNG = -25.0;
    private const EUROPE_MAX_LNG = 45.0;

    public function create()
    {
        return view('booking.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_phone' => 'required|string|max:20',
            'client_email' => 'required|email',
            'pickup_lat' => 'required|numeric',
            'pickup_lng' => 'required|numeric',
            'pickup_address' => 'required|string',
            'dest_lat' => 'required|numeric',
            'dest_lng' => 'required|numeric',
            'dest_address' => 'required|string',
        ]);

        if (
            !$this->isInEuropeBounds((float) $validated['pickup_lat'], (float) $validated['pickup_lng']) ||
            !$this->isInEuropeBounds((float) $validated['dest_lat'], (float) $validated['dest_lng'])
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'region' => 'Les reservations sont limitees a l Europe.',
                ]);
        }

        // Calculate distance using OSRM
        $url = "https://router.project-osrm.org/route/v1/driving/{$validated['pickup_lng']},{$validated['pickup_lat']};{$validated['dest_lng']},{$validated['dest_lat']}?overview=false";
        
        $response = Http::get($url);
        $data = $response->json();
        
        if (!isset($data['routes'][0]['distance'])) {
            return back()->withErrors(['error' => 'Impossible de calculer la distance']);
        }

        $distanceKm = round($data['routes'][0]['distance'] / 1000, 2);
        $price = round($distanceKm * 1, 2);

        $booking = Booking::create([
            'client_name' => $validated['client_name'],
            'client_phone' => $validated['client_phone'],
            'client_email' => $validated['client_email'],
            'pickup_lat' => $validated['pickup_lat'],
            'pickup_lng' => $validated['pickup_lng'],
            'pickup_address' => $validated['pickup_address'],
            'dest_lat' => $validated['dest_lat'],
            'dest_lng' => $validated['dest_lng'],
            'dest_address' => $validated['dest_address'],
            'distance_km' => $distanceKm,
            'price' => $price,
            'status' => 'pending'
        ]);

        // Send confirmation email
        Mail::to($booking->client_email)->send(new BookingConfirmation($booking));

        // Envoi de la notification Push via Firebase
        try {
            $fcm = new FCMController();
            $fcm->sendNotification(
                '🚕 Nouvelle Réservation (Site)',
                "Client: {$booking->client_name} - De: {$booking->pickup_address} vers: {$booking->dest_address}"
            );
        } catch (\Exception $e) {
            \Log::error("Erreur FCM lors du Booking: " . $e->getMessage());
        }

        return redirect()->route('booking.success', $booking->id)
            ->with('success', 'Réservation confirmée! Un email vous a été envoyé.');
    }

    public function success($id)
    {
        $booking = Booking::findOrFail($id);
        return view('booking.success', compact('booking'));
    }

    public function track($id)
    {
        $booking = Booking::with('driver')->findOrFail($id);
        return view('booking.track', compact('booking'));
    }

    public function getDriverLocation($id)
    {
        $booking = Booking::with('driver')->findOrFail($id);
        
        if (!$booking->driver) {
            return response()->json(['error' => 'Aucun chauffeur assigné'], 404);
        }

        return response()->json([
            'lat' => $booking->driver->current_lat,
            'lng' => $booking->driver->current_lng,
            'status' => $booking->status,
            'eta' => $booking->eta_minutes
        ]);
    }

    private function isInEuropeBounds(float $lat, float $lng): bool
    {
        return $lat >= self::EUROPE_MIN_LAT
            && $lat <= self::EUROPE_MAX_LAT
            && $lng >= self::EUROPE_MIN_LNG
            && $lng <= self::EUROPE_MAX_LNG;
    }
}
