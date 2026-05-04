<?php

namespace App\Mail;

use App\Models\TaxiDueReservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservationNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $reservation;

    public function __construct(TaxiDueReservation $reservation)
    {
        $this->reservation = $reservation;
    }

    public function build()
    {
        return $this->subject('Nouvelle Réservation Taxi DUE')
                    ->view('emails.reservation-notification');
    }
}
