# Real-Time Taxi Booking System with SMS Notifications

Complete Laravel 10+ taxi booking system with live driver tracking and Twilio SMS notifications.

## Features

✅ **Client Booking System**
- Auto-detect pickup location via browser geolocation
- Search destination using OpenStreetMap Nominatim API
- Automatic distance calculation via OSRM API
- Price estimation at $1/km
- SMS confirmation upon booking

✅ **Live Driver Tracking**
- Real-time GPS location updates every 5 seconds
- Client dashboard with live map showing driver position
- Route visualization on OpenStreetMap

✅ **SMS Notifications (Twilio)**
- Booking confirmation SMS to client
- "Driver started ride" SMS when driver begins journey

✅ **Driver Management**
- Driver location tracker interface
- Start/complete ride functionality
- Automatic status updates

## Installation

### 1. Install Dependencies

```bash
composer require twilio/sdk
```

### 2. Database Setup

Run migrations:

```bash
php artisan migrate
```

This creates:
- `drivers` table (name, phone, license, GPS coordinates, status)
- `bookings` table (client info, pickup/dest coordinates, distance, price, status)
- Adds `role` column to `users` table (admin, driver, client)

### 3. Twilio Configuration

Add to `.env`:

```env
TWILIO_SID=your_twilio_account_sid
TWILIO_TOKEN=your_twilio_auth_token
TWILIO_FROM=your_twilio_phone_number
```

Get free trial credentials from: https://www.twilio.com/try-twilio

### 4. Create Test Driver

```bash
php artisan tinker
```

```php
App\Models\Driver::create([
    'name' => 'John Doe',
    'phone' => '+33612345678',
    'license_number' => 'DRV001',
    'status' => 'available'
]);
```

## Usage

### Client: Book a Ride

1. Visit: `/booking/create`
2. Browser will request location permission (auto-detect pickup)
3. Search and select destination
4. View distance and price estimate
5. Enter name and phone number
6. Submit booking
7. Receive SMS confirmation
8. Redirected to tracking page

### Driver: Update Location & Start Ride

1. Visit: `/driver/tracker`
2. Enter your Driver ID (from database)
3. Click "Démarrer le suivi GPS" to start location tracking
4. When assigned a booking, enter Booking ID
5. Click "Démarrer la course" → Client receives SMS
6. Click "Terminer la course" when finished

### Client: Track Ride

1. After booking, automatically redirected to `/booking/{id}/track`
2. Map shows:
   - Green marker: Pickup location
   - Red marker: Destination
   - Blue marker: Driver's live location (updates every 5 seconds)
   - Red route line between pickup and destination

## Routes

### Booking Routes
- `GET /booking/create` - Booking form
- `POST /booking/store` - Create booking
- `GET /booking/{id}/track` - Live tracking page
- `GET /booking/{id}/driver-location` - API endpoint for driver location

### Driver Routes
- `GET /driver/tracker` - Driver GPS tracker interface
- `POST /driver/location` - Update driver location
- `POST /driver/ride/{id}/start` - Start ride (sends SMS)
- `POST /driver/ride/{id}/complete` - Complete ride

## Database Schema

### drivers
```
id, name, phone, license_number, current_lat, current_lng, status, timestamps
```

### bookings
```
id, client_name, client_phone, 
pickup_lat, pickup_lng, pickup_address,
dest_lat, dest_lng, dest_address,
distance_km, price, driver_id, status,
started_at, completed_at, timestamps
```

## API Usage (Free)

- **OSRM**: Distance calculation - `http://router.project-osrm.org/route/v1/driving/`
- **Nominatim**: Geocoding/reverse geocoding - `https://nominatim.openstreetmap.org/`
- **Leaflet**: Map rendering - `https://unpkg.com/leaflet@1.9.4/`
- **OpenStreetMap**: Map tiles - `https://{s}.tile.openstreetmap.org/`

## SMS Messages

**Booking Confirmation:**
```
Réservation confirmée! Distance: 15.5km, Prix: 15.5€. Nous vous contacterons bientôt.
```

**Ride Started:**
```
Chauffeur John Doe a démarré la course. Bonne route!
```

## Testing

1. Create a driver in database
2. Visit `/booking/create` on desktop/mobile
3. Allow location access
4. Search destination (e.g., "Paris, France")
5. Submit booking with valid phone number (Twilio format: +33...)
6. Open `/driver/tracker` in another tab/device
7. Enter driver ID and booking ID
8. Start GPS tracking
9. Click "Démarrer la course"
10. Check client's tracking page - driver marker should appear and move

## Twilio Free Trial Limits

- $15.50 credit
- Can only send SMS to verified phone numbers
- Add test numbers in Twilio Console → Phone Numbers → Verified Caller IDs

## Files Created

**Models:**
- `app/Models/Driver.php`
- `app/Models/Booking.php`

**Controllers:**
- `app/Http/Controllers/BookingController.php`
- `app/Http/Controllers/DriverController.php`

**Services:**
- `app/Services/TwilioService.php`

**Views:**
- `resources/views/booking/create.blade.php`
- `resources/views/booking/track.blade.php`
- `resources/views/driver/tracker.blade.php`

**Migrations:**
- `database/migrations/2024_01_15_000001_create_drivers_table.php`
- `database/migrations/2024_01_15_000002_create_bookings_table.php`
- `database/migrations/2024_01_15_000003_add_role_to_users_table.php`

**Config:**
- `config/services_twilio.php`

## Troubleshooting

**SMS not sending:**
- Check Twilio credentials in `.env`
- Verify phone number format: +[country code][number]
- Check Twilio console for error logs

**Geolocation not working:**
- Must use HTTPS in production
- Check browser permissions
- Test on mobile device

**Driver location not updating:**
- Check browser console for errors
- Verify driver ID exists in database
- Ensure GPS tracking is started

## Production Deployment

1. Use HTTPS (required for geolocation)
2. Add Twilio production credentials
3. Consider rate limiting for API calls
4. Add authentication middleware for driver routes
5. Implement proper error handling and logging

## License

Private project - Taxi DUE © 2024
