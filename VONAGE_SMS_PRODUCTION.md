# Vonage SMS Integration - Production Ready

## Configuration

### Environment Variables (.env)
```
VONAGE_API_KEY=d1390b74
VONAGE_API_SECRET=xj1EWZsZrHzAmjiv
VONAGE_FROM_NUMBER=212602475459
```

**Note**: Morocco requires numeric sender ID, not alphanumeric brand names.

## SMS Flow Integration

### 1. Client Creates Reservation
**Trigger**: When client submits reservation form (Taxi Due or Taxi Uno)
**SMS**: "Merci pour votre réservation. Nous vous contacterons dans les plus brefs délais. TaxiUno"
**Controllers**: 
- `ReservationController@store`
- `TaxiUno\ReservationController@store`

### 2. Driver Starts Ride
**Trigger**: Driver clicks "Démarrer la course" button
**SMS**: "Votre course a commencé. Suivez votre chauffeur ici: {tracking_link}"
**Controller**: `DriverController@startRide`

### 3. Driver Arrives at Pickup
**Trigger**: Driver clicks "J'arrive" button (manual trigger)
**SMS**: "Votre chauffeur est arrivé au point de départ."
**Controller**: `DriverController@driverArrived`
**Route**: `POST /driver/ride/{id}/arrived`

### 4. Ride Completed
**Trigger**: Driver clicks "Terminer la course" button
**SMS**: "Merci d'avoir choisi TaxiUno. Merci d'évaluer votre chauffeur."
**Controller**: `DriverController@completeRide`

## SmsService Class

**Location**: `app/Services/SmsService.php`

**Features**:
- Uses Vonage FROM_NUMBER (numeric sender for Morocco)
- Comprehensive logging for every SMS attempt
- Error handling with status code checking
- Automatic phone number formatting (removes + prefix)

**Usage**:
```php
$smsService = new SmsService();
$result = $smsService->send('212758040594', 'Your message here');
// Returns true on success, false on failure
```

## Logging

All SMS attempts are logged to `storage/logs/laravel.log`:

**Success Log**:
```
[INFO] SMS Attempt: to=212758040594, from=212602475459, message=...
[INFO] SMS Success: to=212758040594
```

**Failure Log**:
```
[ERROR] SMS Failed: to=212758040594, status=5, error=...
[ERROR] SMS Exception: to=212758040594, error=...
```

## Testing

### Test Route
**URL**: http://127.0.0.1:8000/test-sms
**Method**: GET
**Action**: Sends test SMS to 212758040594

**Response**:
```json
{
  "success": true,
  "message": "SMS envoyé avec succès",
  "check_logs": "Voir storage/logs/laravel.log pour plus de détails"
}
```

### Manual Testing Steps
1. Visit http://127.0.0.1:8000/test-sms
2. Check response JSON
3. Check logs: `storage/logs/laravel.log`
4. Verify SMS received on phone

## Production Checklist

✅ Vonage SDK installed (`vonage/client ^4.0`)
✅ FROM_NUMBER configured (numeric for Morocco)
✅ SmsService with comprehensive logging
✅ SMS integrated into all 4 booking flow points
✅ Error handling and fallback
✅ Test route available
✅ All Twilio references removed

## Phone Number Format

**Input formats accepted**:
- `+212758040594` (with +)
- `212758040594` (without +)
- Both are automatically normalized

**Vonage sends with**: `212602475459` (your FROM_NUMBER)

## Routes Summary

| Route | Method | Action |
|-------|--------|--------|
| `/reservations` | POST | Client reservation (Taxi Due) |
| `/uno/reservations` | POST | Client reservation (Taxi Uno) |
| `/driver/ride/{id}/start` | POST | Driver starts ride |
| `/driver/ride/{id}/arrived` | POST | Driver arrives at pickup |
| `/driver/ride/{id}/complete` | POST | Driver completes ride |
| `/test-sms` | GET | Test SMS sending |

## Troubleshooting

**SMS not sending?**
1. Check logs: `storage/logs/laravel.log`
2. Verify Vonage credentials in `.env`
3. Verify FROM_NUMBER is active in Vonage dashboard
4. Check phone number format (must be international without +)

**Status codes**:
- `0` = Success
- `1` = Throttled
- `2` = Missing params
- `3` = Invalid params
- `4` = Invalid credentials
- `5` = Internal error

## Next Steps

1. Test with real Moroccan phone numbers
2. Monitor logs for any failures
3. Add SMS delivery reports (optional)
4. Consider adding SMS queue for high volume (optional)
