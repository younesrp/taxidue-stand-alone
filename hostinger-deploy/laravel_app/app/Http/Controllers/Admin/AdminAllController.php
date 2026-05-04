<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaxiDueReservation;
use App\Http\Controllers\FCMController;
use Illuminate\Http\Request;

class AdminAllController extends Controller
{
    public function index()
    {
        $sort = request('sort', 'created_desc');
        
        $allReservations = TaxiDueReservation::where('status', '!=', 'Terminé')->get()->map(function($reservation) {
            $reservation->site = 'Taxi Due';
            $reservation->site_badge = 'red';
            $reservation->site_type = 'due';
            $reservation->driver_id = 2;
            $booking = \App\Models\Booking::where('client_phone', $reservation->phone)
                ->where('driver_id', 2)
                ->latest()
                ->first();
            $reservation->booking_id = $booking ? $booking->id : null;
            return $reservation;
        });

        switch($sort) {
            case 'created_asc':
                $allReservations = $allReservations->sortBy('created_at');
                break;
            case 'pickup_desc':
                $allReservations = $allReservations->sortByDesc('datetime');
                break;
            case 'pickup_asc':
                $allReservations = $allReservations->sortBy('datetime');
                break;
            default:
                $allReservations = $allReservations->sortByDesc('created_at');
        }

        return view('admin.all', compact('allReservations'));
    }
    
    public function history()
    {
        $allReservations = TaxiDueReservation::where('status', 'Terminé')->get()->map(function($reservation) {
            $reservation->site = 'Taxi Due';
            $reservation->site_badge = 'red';
            $reservation->site_type = 'due';
            return $reservation;
        })->sortByDesc('completed_at');

        return view('admin.all-history', compact('allReservations'));
    }
    
    public function updateStatus(Request $request, $id)
    {
        $reservation = TaxiDueReservation::findOrFail($id);
        
        $data = ['status' => $request->status];
        
        if ($request->status == 'Démarré' && !$reservation->started_at) {
            $data['started_at'] = now();
        } elseif ($request->status == 'En place' && !$reservation->picked_up_at) {
            $data['picked_up_at'] = now();
        } elseif ($request->status == 'Terminé' && !$reservation->completed_at) {
            $data['completed_at'] = now();
        }
        
        $reservation->update($data);
        return back()->with('success', 'Statut mis à jour');
    }

    public function destroy($id)
    {
        TaxiDueReservation::findOrFail($id)->delete();
        return back()->with('success', 'Réservation supprimée');
    }

    public function export()
    {
        $reservations = TaxiDueReservation::all()->map(function($r) { 
            $r->site = 'Taxi Due'; 
            return $r; 
        })->sortByDesc('datetime');

        $filename = "all_reservations_" . date('Y-m-d_H-i-s') . ".csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];
        
        $callback = function() use($reservations) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Site', 'ID', 'Nom', 'Email', 'Telephone', 'Depart', 'Destination', 'Date', 'Statut', 'Message']);
            foreach ($reservations as $res) {
                fputcsv($file, [
                    $res->site, $res->id, $res->name, $res->email, $res->phone, $res->pickup, $res->destination, 
                    $res->datetime, $res->status, $res->message
                ]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }
    
    public function checkNewReservations(Request $request)
    {
        $lastCheck = $request->query('last_check');
        if (!$lastCheck) {
            return response()->json(['new_count' => 0, 'timestamp' => now()->toDateTimeString()]);
        }
        
        $newCount = TaxiDueReservation::where('created_at', '>', $lastCheck)->count();
        
        // Envoyer une notification FCM si de nouvelles réservations sont détectées
        if ($newCount > 0) {
            try {
                $fcmController = new FCMController();
                $fcmController->sendNewReservationNotification($newCount);
                
                \Log::info("Notification FCM envoyée pour $newCount nouvelle(s) réservation(s)");
            } catch (\Exception $e) {
                \Log::error("Erreur envoi notification FCM: " . $e->getMessage());
            }
        }
        
        return response()->json([
            'new_count' => $newCount,
            'timestamp' => now()->toDateTimeString()
        ]);
    }
}
