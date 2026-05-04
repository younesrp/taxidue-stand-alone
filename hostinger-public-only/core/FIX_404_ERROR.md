# FIX 404 ERROR - Run These Commands

## Quick Fix (30 seconds)

```bash
# Clear all caches
php artisan route:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Verify route exists
php artisan route:list | grep bookings
```

## Expected Output

You should see:
```
GET|HEAD  driver/{id}/bookings ... DriverBookingController@getBookings
```

## If Still 404

Check if driver ID exists:

```bash
php artisan tinker
```

```php
// Check if driver exists
App\Models\Driver::find(1);

// If null, create driver
App\Models\Driver::create([
    'name' => 'Test Driver',
    'phone' => '+33612345678',
    'license_number' => 'TEST001',
    'current_lat' => 49.3586,
    'current_lng' => 6.1686,
    'status' => 'available'
]);

// Verify it was created
App\Models\Driver::first();
```

## Test the Route

Visit in browser:
```
http://localhost:8000/driver/1/bookings
```

Should return JSON:
```json
{
  "bookings": []
}
```

## Create Test Booking

```bash
php artisan tinker
```

```php
App\Models\Booking::create([
    'client_name' => 'Test Client',
    'client_email' => 'Younesmouqla03@gmail.com',
    'client_phone' => '+33612345678',
    'pickup_lat' => 49.3586,
    'pickup_lng' => 6.1686,
    'pickup_address' => 'Thionville, France',
    'dest_lat' => 48.8566,
    'dest_lng' => 2.3522,
    'dest_address' => 'Paris, France',
    'distance_km' => 320,
    'price' => 320,
    'driver_id' => 1,
    'status' => 'pending'
]);
```

Now visit `/driver/1/bookings` again - should show the booking!

## Alternative: Use Artisan Serve

If using `php artisan serve`:

```bash
# Stop the server (Ctrl+C)
# Clear caches
php artisan route:clear
php artisan config:clear
# Restart server
php artisan serve
```

## Check Laravel Logs

If still not working:

```bash
tail -f storage/logs/laravel.log
```

Then try loading `/driver/1/bookings` and check for errors.

## Verify Controller is Loaded

```bash
php artisan tinker
```

```php
// Check if controller exists
class_exists('App\Http\Controllers\DriverBookingController');
// Should return: true

// Check if method exists
method_exists('App\Http\Controllers\DriverBookingController', 'getBookings');
// Should return: true
```

## Complete Reset (if needed)

```bash
composer dump-autoload
php artisan route:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

Then restart your server.

## Success Check

After fixing, you should be able to:

1. ✅ Visit `/driver/tracker`
2. ✅ Enter Driver ID: 1
3. ✅ Click "Charger les Réservations"
4. ✅ See bookings in dropdown
5. ✅ Select booking
6. ✅ Start ride

The 404 error should be gone!
