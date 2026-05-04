<?php

namespace App\Http\Controllers;

use App\Models\TaxiDueReservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReservationNotification;
use App\Http\Controllers\FCMController;


class ReservationController extends Controller
{
    public function store(Request $request)
    {
        \Log::info('Nouvelle réservation reçue pour : ' . $request->input('name'));
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'pickup' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'datetime' => 'required|date',
            'message' => 'nullable|string',
        ]);

        $reservation = TaxiDueReservation::create($validated);

        // Assigner automatiquement au driver_id 2 (TaxiDue)
        \App\Models\Booking::create([
            'client_name' => $validated['name'],
            'client_email' => 'taxiuno@example.com',
            'client_phone' => $validated['phone'],
            'pickup_lat' => 0,
            'pickup_lng' => 0,
            'pickup_address' => $validated['pickup'],
            'dest_lat' => 0,
            'dest_lng' => 0,
            'dest_address' => $validated['destination'],
            'distance_km' => 0,
            'price' => 0,
            'status' => 'pending',
            'driver_id' => 2
        ]);


        // Envoyer la notification push aux abonnés
        $this->sendRealtimeNotification($reservation);

        return redirect()->route('home')->with('success', 'Votre réservation a été enregistrée avec succès !');
    }
    
    private function sendRealtimeNotification($reservation)
    {
        // Créer une notification dans la base de données pour le système en temps réel
        $notificationData = [
            'type' => 'new_reservation',
            'title' => 'Nouvelle Réservation Taxi DUE',
            'message' => "Réservation de {$reservation->name} - {$reservation->pickup} → {$reservation->destination}",
            'data' => [
                'reservation_id' => $reservation->id,
                'name' => $reservation->name,
                'phone' => $reservation->phone,
                'pickup' => $reservation->pickup,
                'destination' => $reservation->destination,
                'datetime' => $reservation->datetime->format('d/m H:i'),
                'created_at' => $reservation->created_at->toISOString()
            ]
        ];
        
        // Logger pour le debugging
        \Log::info('Notification envoyée:', $notificationData);
        
        // Stocker dans une session pour les clients connectés
        session(['last_notification' => $notificationData]);
        
        // Envoi de la vraie notification Push via Firebase
        try {
            $fcm = new FCMController();
            $fcm->sendNotification(
                '🚕 Nouvelle Réservation Taxi DUE',
                "De {$reservation->name} ({$reservation->phone}) : {$reservation->pickup} vers {$reservation->destination}"
            );
        } catch (\Exception $e) {
            \Log::error("Erreur FCM lors de la réservation: " . $e->getMessage());
        }

        return $notificationData;
    }
}
