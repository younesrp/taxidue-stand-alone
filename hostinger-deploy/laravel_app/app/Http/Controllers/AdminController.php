<?php

namespace App\Http\Controllers;

use App\Models\TaxiDueReservation;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $reservations = TaxiDueReservation::orderBy('datetime', 'desc')->get();
        
        // Toujours afficher la vue mobile pour l'app PWA
        // Détecter si c'est un appareil mobile ou si c'est lancé depuis PWA
        $userAgent = request()->header('User-Agent');
        $isPWA = request()->query('source') === 'pwa';
        $isMobile = preg_match('/(android|iphone|ipod|ipad|mobile|phone|touch)/i', $userAgent);
        
        // Si c'est PWA ou mobile, utiliser la vue mobile
        if ($isPWA || $isMobile) {
            return view('admin-mobile', compact('reservations'));
        }
        
        return view('admin', compact('reservations'));
    }
    
    public function checkNewReservations()
    {
        $count = TaxiDueReservation::count();
        $notification = session('last_notification');
        
        // Nettoyer la notification après l'avoir envoyée
        if ($notification) {
            session()->forget('last_notification');
        }
        
        return response()->json([
            'count' => $count,
            'notification' => $notification
        ]);
    }
    
    public function updateStatus(Request $request, $id)
    {
        $reservation = TaxiDueReservation::findOrFail($id);
        $reservation->status = $request->status;
        
        if ($request->status == 'Démarré' && !$reservation->started_at) {
            $reservation->started_at = now();
        } elseif ($request->status == 'En place' && !$reservation->picked_up_at) {
            $reservation->picked_up_at = now();
        } elseif ($request->status == 'Terminé' && !$reservation->completed_at) {
            $reservation->completed_at = now();
        }
        
        $reservation->save();
        
        return response()->json(['success' => true]);
    }
    
    public function destroy($id)
    {
        TaxiDueReservation::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }
    
    public function pushSubscribe(Request $request)
    {
        // Sauvegarder l'abonnement push pour les notifications
        $subscription = $request->all();
        
        // Pour l'instant, juste logger l'abonnement
        \Log::info('Push subscription:', $subscription);
        
        return response()->json(['success' => true]);
    }
}
