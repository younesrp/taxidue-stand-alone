<?php

namespace App\Services;

use Twilio\Rest\Client;

class TwilioService
{
    protected $client;
    protected $from;

    public function __construct()
    {
        $this->client = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );
        $this->from = config('services.twilio.from');
    }

    public function sendSMS($to, $message)
    {
        try {
            $this->client->messages->create($to, [
                'from' => $this->from,
                'body' => $message
            ]);
            return true;
        } catch (\Exception $e) {
            \Log::error('Twilio SMS Error: ' . $e->getMessage());
            return false;
        }
    }

    public function sendBookingConfirmation($booking)
    {
        $message = "Réservation confirmée! Distance: {$booking->distance_km}km, Prix: {$booking->price}€. Nous vous contacterons bientôt.";
        return $this->sendSMS($booking->client_phone, $message);
    }

    public function sendRideStarted($booking)
    {
        $message = "Chauffeur {$booking->driver->name} a démarré la course. Bonne route!";
        return $this->sendSMS($booking->client_phone, $message);
    }
}
