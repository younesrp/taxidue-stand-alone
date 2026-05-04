<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RideStarted extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $trackingUrl;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
        $this->trackingUrl = route('tracking.show', $booking->tracking_token);
    }

    public function build()
    {
        return $this->subject('Votre Course a Démarré - Suivez votre Chauffeur')
                    ->view('emails.ride-started');
    }
}
