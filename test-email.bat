@echo off
echo ========================================
echo TEST EMAIL - Reservation
echo ========================================
echo.

cd c:\laragon\www\taxidue.v2\my-app

php artisan tinker --execute="$r = App\Models\TaxiDueReservation::create(['name' => 'Test Client', 'phone' => '0612345678', 'pickup' => 'Casablanca Centre', 'destination' => 'Aeroport Mohammed V', 'datetime' => now()->addHours(2), 'message' => 'Test reservation']); Mail::to('Younesmouqla03@gmail.com')->send(new App\Mail\ReservationNotification($r)); echo 'Email envoye!'; $r->delete();"

echo.
echo ========================================
echo Verifiez votre email: Younesmouqla03@gmail.com
echo ========================================
pause
