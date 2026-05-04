<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class FCMController extends Controller
{
    /**
     * Enregistrer un token FCM
     */
    public function storeToken(Request $request)
    {
        try {
            $request->validate([
                'token' => 'required|string',
                'device_info' => 'nullable|array'
            ]);

            $token = $request->input('token');
            $deviceInfo = $request->input('device_info', []);

            // Supprimer les anciens tokens pour le même device
            DB::table('fcm_tokens')
                ->where('user_agent', $deviceInfo['userAgent'] ?? '')
                ->delete();

            // Insérer le nouveau token
            DB::table('fcm_tokens')->insert([
                'token' => $token,
                'user_agent' => $deviceInfo['userAgent'] ?? '',
                'platform' => $deviceInfo['platform'] ?? '',
                'language' => $deviceInfo['language'] ?? '',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            Log::info('Token FCM enregistré', ['token' => substr($token, 0, 20) . '...']);

            return response()->json(['success' => true, 'message' => 'Token enregistré']);
        } catch (\Exception $e) {
            Log::error('Erreur enregistrement token FCM', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Erreur'], 500);
        }
    }

    /**
     * Envoyer une notification push
     */
    public function sendNotification($title, $body, $data = [])
    {
        try {
            // Récupérer tous les tokens actifs
            $tokens = DB::table('fcm_tokens')->pluck('token')->toArray();

            if (empty($tokens)) {
                Log::warning('Aucun token FCM trouvé');
                return false;
            }

            // Configuration Firebase (remplacer avec vos vraies clés)
            $serverKey = 'AAAA你的服务器密钥'; // Clé serveur Firebase
            $fcmUrl = 'https://fcm.googleapis.com/fcm/send';

            $client = new Client();

            // Préparer la notification
            $notification = [
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                    'icon' => url('/image/image2.png'),
                    'badge' => url('/image/image2.png'),
                    'sound' => 'default',
                    'click_action' => url('/admin/due')
                ],
                'data' => array_merge($data, [
                    'url' => url('/admin/due'),
                    'click_action' => url('/admin/due')
                ]),
                'registration_ids' => $tokens,
                'priority' => 'high',
                'content_available' => true,
                'mutable_content' => true
            ];

            $response = $client->post($fcmUrl, [
                'headers' => [
                    'Authorization' => 'key=' . $serverKey,
                    'Content-Type' => 'application/json'
                ],
                'json' => $notification
            ]);

            $responseData = json_decode($response->getBody(), true);

            Log::info('Notification FCM envoyée', [
                'success_count' => $responseData['success'] ?? 0,
                'failure_count' => $responseData['failure'] ?? 0,
                'tokens_count' => count($tokens)
            ]);

            // Nettoyer les tokens invalides
            if (isset($responseData['results'])) {
                $this->cleanupInvalidTokens($tokens, $responseData['results']);
            }

            return $responseData['success'] > 0;

        } catch (RequestException $e) {
            Log::error('Erreur envoi notification FCM', [
                'error' => $e->getMessage(),
                'response' => $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : null
            ]);
            return false;
        } catch (\Exception $e) {
            Log::error('Erreur inattendue notification FCM', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Nettoyer les tokens FCM invalides
     */
    private function cleanupInvalidTokens($tokens, $results)
    {
        foreach ($results as $index => $result) {
            if (isset($result['error'])) {
                $token = $tokens[$index];
                
                // Supprimer les tokens invalides
                if (in_array($result['error'], ['InvalidRegistration', 'NotRegistered'])) {
                    DB::table('fcm_tokens')
                        ->where('token', $token)
                        ->delete();
                    
                    Log::info('Token FCM invalide supprimé', ['token' => substr($token, 0, 20) . '...']);
                }
            }
        }
    }

    /**
     * Envoyer une notification de nouvelle réservation
     */
    public function sendNewReservationNotification($reservationCount = 1)
    {
        $title = '🚕 Taxi DUE - Nouvelle Réservation';
        $body = $reservationCount > 1 
            ? "$reservationCount nouvelles réservations reçues!" 
            : "Nouvelle réservation reçue!";

        return $this->sendNotification($title, $body, [
            'type' => 'new_reservation',
            'count' => $reservationCount
        ]);
    }

    /**
     * Récupérer tous les tokens FCM
     */
    public function getTokens()
    {
        try {
            $tokens = DB::table('fcm_tokens')
                ->select('id', 'token', 'user_agent', 'platform', 'language', 'is_active', 'created_at', 'updated_at')
                ->orderBy('created_at', 'desc')
                ->get();
            
            return response()->json($tokens);
        } catch (\Exception $e) {
            Log::error('Erreur récupération tokens FCM', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Erreur récupération tokens'], 500);
        }
    }

    /**
     * Tester l'envoi de notification
     */
    public function testNotification()
    {
        $title = '🧪 Test Notification';
        $body = 'Ceci est un test de notification push';

        $success = $this->sendNotification($title, $body, [
            'type' => 'test',
            'timestamp' => now()->timestamp
        ]);

        return response()->json([
            'success' => $success,
            'message' => $success ? 'Notification de test envoyée' : 'Échec envoi notification'
        ]);
    }
}
