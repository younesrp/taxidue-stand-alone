<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EstimationController extends Controller
{
    public function index()
    {
        return view('estimation');
    }
    
    public function calculate(Request $request)
    {
        $request->validate([
            'waypoints' => 'required|array|min:2',
            'waypoints.*.lat' => 'required|numeric',
            'waypoints.*.lng' => 'required|numeric',
        ]);
        
        // Construction de la chaîne de coordonnées OSRM : lng,lat;lng,lat...
        $coordsList = [];
        foreach ($request->waypoints as $wp) {
            $coordsList[] = $wp['lng'] . ',' . $wp['lat'];
        }
        $coordString = implode(';', $coordsList);
        
        // OSRM API pour calculer la route complète
        $url = "http://router.project-osrm.org/route/v1/driving/{$coordString}?overview=false";
        
        try {
            $response = Http::get($url);
            $data = $response->json();
            
            if (isset($data['routes'][0]['distance'])) {
                $distanceMeters = $data['routes'][0]['distance'];
                $distanceKm = round($distanceMeters / 1000, 2);
                
                // Tarif Jour : 3.15€ + 2.22€ / km
                $priceDay = round(3.15 + (2.22 * $distanceKm), 2);
                // Tarif Nuit : 3.15€ + 2.82€ / km
                $priceNight = round(3.15 + (2.82 * $distanceKm), 2);
                
                return response()->json([
                    'success' => true,
                    'distance' => $distanceKm,
                    'priceDay' => $priceDay,
                    'priceNight' => $priceNight
                ]);
            }
            
            return response()->json(['success' => false, 'message' => 'Route non trouvée'], 400);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erreur de calcul'], 500);
        }
    }
}
