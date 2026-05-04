<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

class FCMController extends Controller
{
    /**
     * Store VAPID Push Subscription
     */
    public function storeVapidSubscription(Request $request)
    {
        try {
            $subscription = $request->input('subscription');
            if (!$subscription || !isset($subscription['endpoint'])) {
                return response()->json(['success' => false, 'message' => 'Invalid subscription'], 400);
            }

            // We use the fcm_tokens table to store the subscription JSON in the user_agent field
            // because fcm_tokens.token is limited to 255 chars, but user_agent is TEXT.
            $endpoint = $subscription['endpoint'];
            $tokenHash = md5($endpoint); // Unique identifier for the token column

            DB::table('fcm_tokens')->updateOrInsert(
                ['token' => $tokenHash],
                [
                    'user_agent' => json_encode($subscription), // Store the full JSON here
                    'platform' => 'VAPID',
                    'updated_at' => now()
                ]
            );

            return response()->json(['success' => true]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function storeToken(Request $request)
    {
        try {
            $token = $request->input('token');
            if (!$token) return response()->json(['success' => false]);

            DB::table('fcm_tokens')->updateOrInsert(
                ['token' => $token],
                [
                    'user_agent' => substr($request->header('User-Agent'), 0, 255),
                    'updated_at' => now()
                ]
            );

            \Log::info("FCM: Nouveau token enregistré ou mis à jour: $token");

            return response()->json(['success' => true]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    private function getGoogleAccessToken()
    {
        $clientEmail = "firebase-adminsdk-fbsvc@taxid-a13ba.iam.gserviceaccount.com";
        
        $privateKey = <<<EOT
-----BEGIN PRIVATE KEY-----
MIIEvgIBADANBgkqhkiG9w0BAQEFAASCBKgwggSkAgEAAoIBAQDAQUtKOlwJIxH6
tftqw8wR+wDxuJWQyLxL+ol2/GDD+kEdiwrX6tOZdZbtWncEVsqQUWPDMJy7vnzA
p9JEtBOS9tXEPDpHsRIsxXdJa1bD2kDTchDjFJ+/K3KyaWyAN2qsEdMZT9v8LELZ
O/blSwqQGgizLR0lPmx0XqYHcZuexlKTRHRFVvG8dBB/FxsQYsHSmRtvH6gRx/2T
AW78uL8SQ7nxch072e0pcd1S57dvn519U3QstX4J4s/yG7Yplo97bgAZ/zSKsiVO
JhpT3rTzDtRd+xpS/YmkAESgFi9Xs/0H3Jb304gc8aPG8E8oRzqJ9XeaXvZoM7+U
3Fdc07pXAgMBAAECggEAEMMgn14rPBi0rplDTHG5zy+FS43+bFs0H6O+bINgpHWj
S8IdtemhfVXFTPiAO/6dNqwB+Li6UZwwIFQBfz/8HOoshSmDI1EK9qBY4CvdqsHS
uRzO4B2iN/a/z1JlxWAPiuUa9LADzB7HzUzvH9rFFv9OFuEuE1s39YVzEF8VZGhb
azSGdInhW5wtC+Poh0Q/2vSxRR/c4o7JBK3wy219rVmNfZg/uj1wJmEYBGuz3z6/
cG7QOkftEMK5WNddf14PHLpdxNNZamolpfEvCfBQVwuYyo+QhJBZ95Aiv3q9zbYE
PYmVMNlrcKrZx5JwBhDwSkCnlIWHxBHeWgo4AJp10QKBgQDvLpJh7NF9960dMjlH
UFjxz5iQh/JcLQ1ggCSKJZA6IBRfEnADWvOh3kBiITym0BXcE4qU3QCApW7pIvTc
sHDREHDtcy64ZL+RLXzAYuB0bGKXust+3kiJ/yfH/0jSMx1evH5s0HKRe2d93YSv
Jl3YrK9yZWbXEhb7cznmU2YrBQKBgQDNxgIxewEFfQZcZ0HOlw3iU58h5RC2UyLu
o0Mn+4ZgFLebEO34byOn3QN/EZo0x+wFXsCCbp0YPjN4nXqdUNhkxzcGUok9E8cH
LP1bPDNJETRDh6lU14B3cu5tDd+s3uJWF9pp199K8ebeY3O1Ia2ZonNeIaeOGv1i
vEQs/X1mqwKBgQDTYDchr6acSoyFJuOT8KAKY8qSwHIhn/cYd2bTZ8sEc2FNe//e
Fz0EqmP/1RvC2FbZPbPVR1KwXoOcKbZ4ar3pJTyHvKlncDIUXTzI0RlICpk/Omeo
4Uz+F67SgvuaOG4WUULxa240v/iANYqTN7bsTABpes/d9jC1W+mpcb7y+QKBgENV
SMByNIpcN+mirCjyystFe6v2rbpLiAG4kLAToQvtm4r1Rjll/K/gJVW+J8yfor67
G5lSorsdF3Cfb1Ds9HI9seayuU+wGg9iDGF/WHTPWV/Dk4g8oD/17sjmokuJ/1wW
oBTEW7/FWjtpJaKeq5S7UK77qj1Y3ZMicdia9h7TAoGBAKSX1qIU+K+xnuR+R7lD
eipXYYDVmGQocZVxEBN1eKTsGZRatEkNzKarNQQEcnkzJStcvp4vazgHzIsjCKGZ
v0EQ3PdnKWVL85Vp+DwmPSLCk/Wxr+Ow8x1bsZM6b6lVFGvgNZd/UUqHy5bCAZAR
0hcRwfL8LB1kRYuDPlZCgeEJ
-----END PRIVATE KEY-----
EOT;

        $header = base64_encode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $payload = base64_encode(json_encode([
            'iss' => $clientEmail,
            'scope' => 'https://www.googleapis.com/auth/cloud-platform',
            'aud' => 'https://oauth2.googleapis.com/token',
            'iat' => time(),
            'exp' => time() + 3600
        ]));

        $signature = '';
        openssl_sign($header . '.' . $payload, $signature, $privateKey, 'SHA256');
        $jwt = $header . '.' . $payload . '.' . base64_encode($signature);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer', 'assertion' => $jwt]));
        $res = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($res, true);
        return $data['access_token'] ?? null;
    }

    public function sendNotification($title, $body, $data = [])
    {
        $this->sendVapidNotifications($title, $body, $data);
        $this->sendFcmNotifications($title, $body, $data);
        return true;
    }

    private function sendVapidNotifications($title, $body, $data = [])
    {
        try {
            $subscriptions = DB::table('fcm_tokens')->where('platform', 'VAPID')->get();
            if ($subscriptions->isEmpty()) return;

            $auth = [
                'VAPID' => [
                    'subject' => 'mailto:admin@taxidue.fr',
                    'publicKey' => env('VAPID_PUBLIC_KEY'),
                    'privateKey' => env('VAPID_PRIVATE_KEY'),
                ],
            ];

            $webPush = new WebPush($auth);
            $payload = json_encode([
                'title' => $title,
                'body' => $body,
                'data' => $data
            ]);

            foreach ($subscriptions as $sub) {
                $subData = json_decode($sub->user_agent, true);
                if (!$subData) continue;

                $webPush->queueNotification(
                    Subscription::create($subData),
                    $payload
                );
            }

            foreach ($webPush->flush() as $report) {
                if (!$report->isSuccess()) {
                    if ($report->isSubscriptionExpired()) {
                        DB::table('fcm_tokens')->where('user_agent', $report->getEndpoint())->delete();
                    }
                    \Log::warning("[VAPID] Push failed: " . $report->getReason());
                }
            }
        } catch (\Throwable $e) {
            \Log::error("[VAPID] Error: " . $e->getMessage());
        }
    }

    private function sendFcmNotifications($title, $body, $data = [])
    {
        $accessToken = $this->getGoogleAccessToken();
        $devices = DB::table('fcm_tokens')->where('platform', '!=', 'VAPID')->orWhereNull('platform')->pluck('token')->toArray();
        if (empty($devices)) return;
        
        $projectId = "taxid-a13ba";
        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

        foreach ($devices as $deviceToken) {
            $msg = [
                'message' => [
                    'token' => $deviceToken,
                    'notification' => ['title' => $title, 'body' => $body]
                ]
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer $accessToken", "Content-Type: application/json"]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($msg));
            $response = curl_exec($ch);
            curl_close($ch);
            
            $result = json_decode($response, true);
            if (isset($result['error'])) {
                if (isset($result['error']['status']) && $result['error']['status'] === 'NOT_FOUND') {
                    DB::table('fcm_tokens')->where('token', $deviceToken)->delete();
                }
            }
        }
    }

    public function testNotification()
    {
        $this->sendNotification('Diagnostic Taxi DUE', 'Si vous voyez ceci, votre Android est prêt !');
        return response()->json([
            'success' => true,
            'message' => 'Diagnostic envoyé.'
        ]);
    }

    public function getTokens()
    {
        $tokens = DB::table('fcm_tokens')->get();
        return response()->json(['tokens' => $tokens]);
    }

    public function getLogs()
    {
        $logPath = storage_path('logs/laravel.log');
        if (!file_exists($logPath)) return response()->json(['logs' => 'Aucun log trouvé.']);
        
        $lines = file($logPath);
        $filtered = array_filter($lines, function($line) {
            $l = strtolower($line);
            return str_contains($l, 'fcm') || str_contains($l, 'vapid') || str_contains($l, 'error');
        });

        $lastLogs = implode("", array_slice($filtered, -20)); 
        return response()->json(['logs' => $lastLogs ?: 'Aucun log récent.']);
    }
}
