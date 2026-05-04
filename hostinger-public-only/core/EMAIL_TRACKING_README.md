# Email-Based Real-Time Taxi Tracking System

Complete Laravel 10+ system with live GPS tracking via unique email links - **NO SMS/Twilio required**.

## ✅ Features

- **Auto-geolocation** for pickup location
- **Searchable destination** with OpenStreetMap
- **Email notifications** (booking confirmation + tracking link)
- **Unique secure tracking links** per ride
- **Real-time GPS tracking** with live map updates
- **ETA calculation** and countdown display
- **Auto-expiring links** after ride completion
- **Free APIs only** (OSRM, Nominatim, Leaflet, OpenStreetMap)

## 📦 Installation

### 1. Run Migrations

```bash
php artisan migrate
```

Creates:
- `drivers` table with GPS coordinates
- `bookings` table with tracking tokens and ETA
- Adds `client_email`, `tracking_token`, `eta_minutes`, `link_expires_at` columns

### 2. Configure Email (Laravel Mail)

Add to `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Taxi DUE"
```

**For Gmail:**
1. Enable 2-factor authentication
2. Generate App Password: https://myaccount.google.com/apppasswords
3. Use app password in `MAIL_PASSWORD`

**For Mailtrap (testing):**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
```

### 3. Create Test Driver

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

## 🚀 How It Works

### Step 1: Client Books Ride

1. Visit `/booking/create`
2. Browser auto-detects pickup location (GPS)
3. Search and select destination
4. Enter name, email, phone
5. Submit booking
6. **Email sent**: Booking confirmation

### Step 2: Driver Starts Ride

1. Driver visits `/driver/tracker`
2. Enters Driver ID and Booking ID
3. Starts GPS tracking
4. Clicks "Démarrer la course"
5. **System generates unique tracking link**
6. **Email sent to client** with tracking URL

### Step 3: Client Tracks Live

1. Client opens email
2. Clicks tracking link (e.g., `/tracking/abc123xyz...`)
3. Sees live map with:
   - Driver's real-time GPS position (blue marker)
   - Pickup location (green marker)
   - Destination (red marker)
   - Route line
   - **ETA countdown** (updates every 3 seconds)
4. Link expires when ride completes

## 📧 Email Templates

### Booking Confirmation Email
- Sent immediately after booking
- Contains ride details (pickup, destination, distance, price)
- Informs client they'll receive tracking link when driver starts

### Ride Started Email
- Sent when driver clicks "Start Ride"
- Contains **unique tracking link**
- Shows driver info (name, phone)
- Link valid for 24 hours or until ride completes

## 🗺️ Tracking Page Features

- **Live GPS updates** every 3 seconds
- **ETA display** in minutes
- **Status indicator** (En cours / Terminée)
- **Driver information** (name, phone)
- **Route visualization** on map
- **Responsive design** (mobile-friendly)
- **Auto-refresh** until ride completes

## 🔐 Security

- **Unique tokens**: 32-character random strings per ride
- **Expiration**: Links expire after 24 hours or when ride completes
- **No authentication required**: Public tracking via secure token
- **One-time use**: Token invalidated after completion

## 📱 Routes

### Public Routes (No Auth)
- `GET /booking/create` - Booking form
- `POST /booking/store` - Create booking
- `GET /booking/{id}/success` - Success page
- `GET /tracking/{token}` - **Public tracking page**
- `GET /tracking/{token}/location` - **Live location API**

### Driver Routes
- `GET /driver/tracker` - GPS tracker interface
- `POST /driver/location` - Update location
- `POST /driver/ride/{id}/start` - **Start ride + send email**
- `POST /driver/ride/{id}/complete` - Complete ride

## 🧪 Testing Flow

1. **Create booking**:
   ```
   Visit: /booking/create
   Fill form with email: Younesmouqla03@gmail.com
   Submit
   ```

2. **Check email**: Booking confirmation received

3. **Start ride** (as driver):
   ```
   Visit: /driver/tracker
   Enter Driver ID: 1
   Enter Booking ID: 1
   Click "Démarrer le suivi GPS"
   Click "Démarrer la course"
   ```

4. **Check email again**: Tracking link received

5. **Open tracking link**: See live map with driver location

6. **Move driver**: GPS updates automatically on tracking page

7. **Complete ride**: Link expires

## 📊 Database Schema

### bookings (updated)
```
+ client_email (string)
+ tracking_token (string, unique, nullable)
+ eta_minutes (integer, nullable)
+ link_expires_at (timestamp, nullable)
```

## 🎨 Email Styling

- Responsive HTML emails
- Inline CSS for compatibility
- Professional design
- Clear call-to-action buttons
- Mobile-friendly layout

## 🔧 Key Files Created

**Controllers:**
- `BookingController.php` - Updated with email sending
- `DriverController.php` - Updated with token generation & ETA
- `TrackingController.php` - NEW: Public tracking page

**Mailables:**
- `app/Mail/BookingConfirmation.php`
- `app/Mail/RideStarted.php`

**Views:**
- `resources/views/emails/booking-confirmation.blade.php`
- `resources/views/emails/ride-started.blade.php`
- `resources/views/tracking/show.blade.php` - **Live tracking page**
- `resources/views/booking/success.blade.php`

**Migrations:**
- `2024_01_15_000004_add_tracking_to_bookings.php`

## 🌐 APIs Used (All Free)

- **OSRM**: Distance & duration calculation
- **Nominatim**: Geocoding & reverse geocoding
- **Leaflet**: Map rendering
- **OpenStreetMap**: Map tiles

## 💡 Production Tips

1. **Use queue for emails**:
   ```php
   Mail::to($email)->queue(new RideStarted($booking));
   ```

2. **Add rate limiting** to tracking endpoints

3. **Use HTTPS** (required for geolocation)

4. **Monitor email deliverability**

5. **Add email verification** for bookings

6. **Implement retry logic** for failed emails

7. **Log all tracking link accesses**

## 🐛 Troubleshooting

**Emails not sending:**
- Check `.env` mail configuration
- Test with `php artisan tinker`: `Mail::raw('Test', function($m) { $m->to('test@example.com')->subject('Test'); });`
- Check `storage/logs/laravel.log`

**Tracking link not working:**
- Verify token exists in database
- Check `link_expires_at` is in future
- Ensure route is registered

**ETA not updating:**
- Verify driver location is updating
- Check OSRM API is accessible
- Look for errors in browser console

## 📝 Example Email Content

**Subject**: Votre Course a Démarré - Suivez votre Chauffeur

**Body**:
```
Bonjour John Doe,

Bonne nouvelle! Votre chauffeur a démarré la course.

👤 Votre Chauffeur
Nom: Jean Dupont
Téléphone: +33612345678

📍 Suivez votre chauffeur en temps réel

[SUIVRE MA COURSE EN DIRECT] <- Big button with tracking link

✓ Position GPS en temps réel
✓ Temps d'arrivée estimé (ETA)
✓ Itinéraire sur la carte
✓ Mises à jour automatiques
```

## 🎯 Success Criteria

✅ No Twilio/SMS required
✅ Email-only notifications
✅ Unique secure links per ride
✅ Real-time GPS tracking
✅ ETA calculation and display
✅ Auto-expiring links
✅ Free APIs only
✅ Production-ready code

## 📞 Support

For issues:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Verify email configuration
3. Test with Mailtrap first
4. Ensure migrations ran successfully

---

**Ready to use!** Just configure email in `.env` and start testing.
