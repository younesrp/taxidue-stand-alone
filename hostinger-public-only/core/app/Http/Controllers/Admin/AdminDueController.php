<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaxiDueReservation;
use Illuminate\Http\Request;

class AdminDueController extends Controller
{
    public function index()
    {
        $sort = request('sort', 'created_desc');
        
        $query = TaxiDueReservation::where('status', '!=', 'Terminé');
        
        switch($sort) {
            case 'created_asc':
                $query->orderBy('created_at', 'asc');
                break;
            case 'pickup_desc':
                $query->orderBy('datetime', 'desc');
                break;
            case 'pickup_asc':
                $query->orderBy('datetime', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }
        
        $reservations = $query->get();
        return view('admin.due', compact('reservations'));
    }
    
    public function history()
    {
        $reservations = TaxiDueReservation::where('status', 'Terminé')
            ->orderBy('completed_at', 'desc')
            ->get();
        return view('admin.due-history', compact('reservations'));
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
        $reservations = TaxiDueReservation::all();
        $filename = "taxidue_reservations_" . date('Y-m-d_H-i-s') . ".csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];
        
        $callback = function() use($reservations) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Nom', 'Email', 'Telephone', 'Depart', 'Destination', 'Date', 'Statut', 'Message']);
            foreach ($reservations as $res) {
                fputcsv($file, [
                    $res->id, $res->name, $res->email, $res->phone, $res->pickup, $res->destination, 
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
        
        return response()->json([
            'new_count' => $newCount,
            'timestamp' => now()->toDateTimeString()
        ]);
    }
}
