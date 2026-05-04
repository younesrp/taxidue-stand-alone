<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// Copier les données de reservations vers taxi_due_reservations
$reservations = DB::table('reservations')->get();

foreach ($reservations as $reservation) {
    DB::table('taxi_due_reservations')->insert([
        'name' => $reservation->name,
        'phone' => $reservation->phone,
        'pickup' => $reservation->pickup,
        'destination' => $reservation->destination,
        'datetime' => $reservation->datetime,
        'message' => $reservation->message,
        'created_at' => $reservation->created_at,
        'updated_at' => $reservation->updated_at,
    ]);
}

echo "✅ " . $reservations->count() . " réservations migrées vers taxi_due_reservations\n";
