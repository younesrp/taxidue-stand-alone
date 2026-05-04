<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Reservation;

$reservations = [
    [
        'name' => 'Jean Dupont',
        'phone' => '+33 6 12 34 56 78',
        'pickup' => 'Villerupt Centre',
        'destination' => 'Aéroport Luxembourg',
        'datetime' => '2024-12-25 10:00:00',
        'message' => 'Besoin aide bagages'
    ],
    [
        'name' => 'Marie Martin',
        'phone' => '+33 6 98 76 54 32',
        'pickup' => 'Thionville Gare',
        'destination' => 'Luxembourg Ville',
        'datetime' => '2024-12-26 14:30:00',
        'message' => null
    ],
    [
        'name' => 'Pierre Dubois',
        'phone' => '+33 7 11 22 33 44',
        'pickup' => 'Longwy',
        'destination' => 'Thionville',
        'datetime' => '2024-12-27 08:00:00',
        'message' => 'Transport médical'
    ]
];

foreach ($reservations as $data) {
    Reservation::create($data);
}

echo "✅ 3 réservations de test créées avec succès!\n";
