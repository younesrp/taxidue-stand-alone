# MINIMAL EMAIL TEST SETUP - Ready in 2 Minutes

## ✅ System Already Complete

All code is implemented and ready. Just configure email and test!

## 🚀 Quick Setup

### Step 1: Configure Gmail (1 minute)

Edit `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=Younesmouqla03@gmail.com
MAIL_PASSWORD=your-16-char-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=Younesmouqla03@gmail.com
MAIL_FROM_NAME="Taxi DUE Test"
```

**Get App Password:**
1. Visit: https://myaccount.google.com/security
2. Enable 2-Step Verification
3. Click "App passwords"
4. Select Mail → Other → Generate
5. Copy 16-character password (remove spaces)
6. Paste in `MAIL_PASSWORD`

### Step 2: Run Migrations (30 seconds)

```bash
php artisan migrate
php artisan config:clear
```

### Step 3: Create Test Data (30 seconds)

```bash
php artisan tinker
```

```php
// Create driver
App\Models\Driver::create([
    'name' => 'Test Driver',
    'phone' => '+33612345678',
    'license_number' => 'TEST001',
    'current_lat' => 49.3586,
    'current_lng' => 6.1686,
    'status' => 'available'
]);

// Create booking (email will be sent to Younesmouqla03@gmail.com)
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

## 🧪 Test Workflow (2 minutes)

### Test 1: Start Ride & Send Email

1. Visit: `http://localhost:8000/driver/tracker`
2. Enter Driver ID: `1`
3. Click "Charger les Réservations"
4. Select booking from dropdown
5. Click "Démarrer le Suivi GPS"
6. Click "Démarrer la Course"
7. **Check email at Younesmouqla03@gmail.com** ✅

### Test 2: Open Tracking Link

1. Open email
2. Click tracking link
3. See live map with:
   - Driver position (blue marker)
   - Pickup (green marker)
   - Destination (red marker)
   - ETA countdown
4. Map updates every 3 seconds ✅

### Test 3: End Ride & Expire Link

1. Go back to driver tracker
2. Click "Terminer la Course"
3. Try opening tracking link again
4. See "Lien expiré" page ✅

## 📧 Email Will Be Sent To

**Hardcoded recipient:** `Younesmouqla03@gmail.com`

The system automatically sends tracking link to this email when driver starts ride.

## 🗺️ What You'll See

### Email Content
```
Subject: Votre Course a Démarré - Suivez votre Chauffeur

🚗 Votre Course a Démarré!

Bonjour Test Client,

👤 Votre Chauffeur
Nom: Test Driver
Téléphone: +33612345678

[SUIVRE MA COURSE EN DIRECT] ← Click this button

✓ Position GPS en temps réel
✓ Temps d'arrivée estimé (ETA)
✓ Itinéraire sur la carte
✓ Mises à jour automatiques
```

### Tracking Page
- **Live Map**: Updates every 3 seconds
- **ETA**: Countdown in minutes
- **Driver Position**: Blue marker moving in real-time
- **Route**: Red line showing path

## 🔧 Quick Commands

```bash
# Clear everything and start fresh
php artisan migrate:fresh
php artisan config:clear
php artisan cache:clear

# Test email sending
php artisan tinker
Mail::raw('Test', function($m) { 
    $m->to('Younesmouqla03@gmail.com')->subject('Test'); 
});

# Check if email sent
# Look in storage/logs/laravel.log for errors
```

## 📱 URLs

- **Driver Tracker**: http://localhost:8000/driver/tracker
- **Tracking Link**: http://localhost:8000/tracking/{token} (from email)
- **Booking Form**: http://localhost:8000/booking/create

## ✅ Success Indicators

You'll know it works when:

1. ✅ Driver tracker loads bookings
2. ✅ "Start Ride" button sends email to Younesmouqla03@gmail.com
3. ✅ Email contains clickable tracking link
4. ✅ Tracking page shows live map
5. ✅ Map updates driver position every 3 seconds
6. ✅ ETA displays and counts down
7. ✅ "End Ride" expires the link
8. ✅ Expired link shows "Lien expiré" page

## 🐛 Troubleshooting

### Email not received?

```bash
# Check Laravel logs
tail -f storage/logs/laravel.log

# Verify Gmail credentials
php artisan tinker
config('mail.username'); // Should show: Younesmouqla03@gmail.com
config('mail.password'); // Should show your app password
```

### Tracking link not working?

```bash
# Check if token was generated
php artisan tinker
$booking = App\Models\Booking::first();
echo $booking->tracking_token; // Should show 32-character string
echo $booking->link_expires_at; // Should show future date
```

### Map not updating?

- Open browser console (F12)
- Check for JavaScript errors
- Verify driver location is updating in database

## 📊 Database Check

```bash
php artisan tinker

# Check booking has tracking token
$booking = App\Models\Booking::first();
echo "Token: " . $booking->tracking_token;
echo "Expires: " . $booking->link_expires_at;
echo "Status: " . $booking->status;

# Check driver location
$driver = App\Models\Driver::first();
echo "Lat: " . $driver->current_lat;
echo "Lng: " . $driver->current_lng;
```

## 🎯 Expected Flow

```
1. Driver opens /driver/tracker
   ↓
2. Loads bookings (shows Test Client booking)
   ↓
3. Selects booking
   ↓
4. Starts GPS tracking
   ↓
5. Clicks "Start Ride"
   ↓
6. System:
   - Generates token: abc123xyz...
   - Saves to database
   - Sends email to: Younesmouqla03@gmail.com
   - Shows success message
   ↓
7. Check email inbox
   ↓
8. Click tracking link
   ↓
9. See live map with driver position
   ↓
10. Driver clicks "End Ride"
    ↓
11. Link expires
    ↓
12. Tracking page shows "Lien expiré"
```

## 📝 Notes

- **Email recipient is hardcoded** in booking creation
- **All emails go to**: Younesmouqla03@gmail.com
- **No SMS/Twilio** required
- **Free APIs only**: OSRM, Nominatim, OpenStreetMap
- **Production ready**: Just change email in bookings

## 🎉 Ready to Test!

Everything is configured. Just:

1. Add Gmail App Password to `.env`
2. Run migrations
3. Create test data
4. Visit `/driver/tracker`
5. Start ride
6. Check email!

**Total setup time: 2 minutes**
