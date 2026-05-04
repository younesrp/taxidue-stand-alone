# Gmail SMTP Configuration Guide for Taxi Booking System

## 🚀 Quick Setup (5 Minutes)

### Step 1: Generate Gmail App Password

1. Go to your Google Account: https://myaccount.google.com/
2. Click **Security** in the left menu
3. Enable **2-Step Verification** (if not already enabled)
4. After enabling 2FA, go back to Security
5. Scroll down to **App passwords** section
6. Click **App passwords**
7. Select:
   - App: **Mail**
   - Device: **Other (Custom name)** → Type "Laravel Taxi App"
8. Click **Generate**
9. **Copy the 16-character password** (e.g., `abcd efgh ijkl mnop`)

### Step 2: Configure .env File

Open `my-app/.env` and update these lines:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=Younesmouqla03@gmail.com
MAIL_PASSWORD=abcdefghijklmnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=Younesmouqla03@gmail.com
MAIL_FROM_NAME="Taxi DUE"
```

**Important:**
- Replace `MAIL_PASSWORD` with your 16-character App Password (remove spaces)
- Use your actual Gmail address for `MAIL_USERNAME` and `MAIL_FROM_ADDRESS`

### Step 3: Clear Config Cache

```bash
php artisan config:clear
php artisan cache:clear
```

### Step 4: Test Email Sending

```bash
php artisan tinker
```

Then run:
```php
Mail::raw('Test email from Taxi DUE', function($message) {
    $message->to('Younesmouqla03@gmail.com')
            ->subject('Test Email');
});
```

Check your inbox. If you receive the email, setup is complete! ✅

## 📧 System Email Flow

### 1. Booking Confirmation Email
**Trigger:** Client submits booking form
**Sent to:** Client's email
**Contains:**
- Booking details (pickup, destination, distance, price)
- Confirmation message
- Info about tracking link coming later

**Code Location:** `app/Http/Controllers/BookingController.php` line 56
```php
Mail::to($booking->client_email)->send(new BookingConfirmation($booking));
```

### 2. Ride Started Email with Tracking Link
**Trigger:** Driver clicks "Démarrer la course"
**Sent to:** Client's email
**Contains:**
- Driver information (name, phone)
- **Unique tracking link** (e.g., http://localhost:8000/tracking/abc123...)
- Instructions to track in real-time

**Code Location:** `app/Http/Controllers/DriverController.php` line 67
```php
Mail::to($booking->client_email)->send(new RideStarted($booking));
```

## 🧪 Complete Testing Flow

### Test 1: Booking Confirmation

1. Visit: `http://localhost:8000/booking/create`
2. Fill form:
   - Name: John Doe
   - Email: Younesmouqla03@gmail.com
   - Phone: +33612345678
   - Allow location access
   - Search destination: "Paris, France"
3. Submit booking
4. **Check email** → Should receive "Réservation Confirmée"

### Test 2: Tracking Link Email

1. Create a driver first:
```bash
php artisan tinker
```
```php
App\Models\Driver::create([
    'name' => 'Jean Dupont',
    'phone' => '+33612345678',
    'license_number' => 'DRV001',
    'status' => 'available'
]);
```

2. Assign driver to booking:
```php
$booking = App\Models\Booking::first();
$booking->update(['driver_id' => 1]);
```

3. Visit: `http://localhost:8000/driver/tracker`
4. Enter:
   - Driver ID: 1
   - Booking ID: 1
5. Click "Démarrer le suivi GPS"
6. Click "Démarrer la course"
7. **Check email** → Should receive "Votre Course a Démarré" with tracking link

### Test 3: Live Tracking

1. Open tracking link from email
2. Should see:
   - Live map with markers
   - Driver position (blue marker)
   - Pickup (green marker)
   - Destination (red marker)
   - ETA countdown
3. Keep driver tracker page open
4. Watch tracking page update every 3 seconds

## 🔧 Troubleshooting

### Problem: "Failed to authenticate on SMTP server"

**Solution:**
1. Verify App Password is correct (16 characters, no spaces)
2. Ensure 2-Step Verification is enabled
3. Try regenerating App Password
4. Check if "Less secure app access" is OFF (should be OFF, use App Password instead)

### Problem: "Connection could not be established with host smtp.gmail.com"

**Solution:**
1. Check internet connection
2. Verify port 587 is not blocked by firewall
3. Try port 465 with `MAIL_ENCRYPTION=ssl`
4. Ensure `php_openssl` extension is enabled

### Problem: Emails not received

**Solution:**
1. Check spam/junk folder
2. Verify email address is correct
3. Check Laravel logs: `storage/logs/laravel.log`
4. Test with tinker command (see Step 4 above)

### Problem: "Address in mailbox given [] does not comply with RFC 2822"

**Solution:**
1. Ensure `MAIL_FROM_ADDRESS` is set in `.env`
2. Run `php artisan config:clear`
3. Verify email format is valid

## 📝 Email Templates

### Booking Confirmation
**File:** `resources/views/emails/booking-confirmation.blade.php`
**Subject:** Réservation Confirmée - Taxi DUE
**Preview:**
```
🚕 Réservation Confirmée

Bonjour John Doe,
Votre réservation a été confirmée avec succès!

Détails de la Course:
Départ: 123 Rue Example, Paris
Destination: 456 Avenue Test, Lyon
Distance: 450 km
Prix estimé: 450 €
```

### Ride Started
**File:** `resources/views/emails/ride-started.blade.php`
**Subject:** Votre Course a Démarré - Suivez votre Chauffeur
**Preview:**
```
🚗 Votre Course a Démarré!

Bonjour John Doe,
Bonne nouvelle! Votre chauffeur a démarré la course.

👤 Votre Chauffeur
Nom: Jean Dupont
Téléphone: +33612345678

[SUIVRE MA COURSE EN DIRECT] ← Big button with tracking link

✓ Position GPS en temps réel
✓ Temps d'arrivée estimé (ETA)
✓ Itinéraire sur la carte
✓ Mises à jour automatiques
```

## 🔐 Security Notes

1. **Never commit .env file** to Git
2. **App Password** is safer than regular password
3. **Tracking tokens** are 32-character random strings
4. **Links expire** after 24 hours or when ride completes
5. **No authentication** required for tracking (public access via token)

## 📊 Database Schema

### bookings table (relevant fields)
```sql
client_email VARCHAR(255)
tracking_token VARCHAR(64) UNIQUE NULLABLE
eta_minutes INT NULLABLE
link_expires_at TIMESTAMP NULLABLE
status ENUM('pending', 'accepted', 'started', 'completed', 'cancelled')
```

## 🎯 Production Checklist

Before deploying to production:

- [ ] Use real domain in tracking links (not localhost)
- [ ] Enable queue for emails: `Mail::to($email)->queue(...)`
- [ ] Set up email monitoring (track delivery rates)
- [ ] Add email verification for bookings
- [ ] Implement rate limiting on tracking endpoints
- [ ] Use HTTPS (required for geolocation)
- [ ] Monitor `storage/logs/laravel.log` for errors
- [ ] Set up email bounce handling
- [ ] Add unsubscribe link (if sending marketing emails)
- [ ] Test with multiple email providers (Gmail, Outlook, Yahoo)

## 📞 Support

If emails still don't work after following this guide:

1. Check Laravel logs: `tail -f storage/logs/laravel.log`
2. Test SMTP connection:
   ```bash
   telnet smtp.gmail.com 587
   ```
3. Verify PHP mail configuration:
   ```bash
   php -i | grep mail
   ```
4. Try Mailtrap for testing: https://mailtrap.io/

## ✅ Success Indicators

You'll know everything works when:

1. ✅ Booking form submission sends confirmation email
2. ✅ Driver starting ride sends tracking link email
3. ✅ Tracking link opens live map page
4. ✅ Map updates driver position every 3 seconds
5. ✅ ETA countdown displays and updates
6. ✅ Link expires when ride completes

---

**System is ready!** Just configure Gmail App Password and start testing.

For detailed system documentation, see: `EMAIL_TRACKING_README.md`
