<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #28a745; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 8px 8px; }
        .info-box { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .track-button { display: inline-block; background: #DC143C; color: white; padding: 15px 40px; text-decoration: none; border-radius: 8px; font-weight: bold; margin: 20px 0; }
        .track-button:hover { background: #b01030; }
        .driver-info { background: #e3f2fd; padding: 15px; border-radius: 8px; margin: 15px 0; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚗 Votre Course a Démarré!</h1>
        </div>
        <div class="content">
            <p>Bonjour <strong>{{ $booking->client_name }}</strong>,</p>
            <p>Bonne nouvelle! Votre chauffeur a démarré la course.</p>
            
            @if($booking->driver)
            <div class="driver-info">
                <h3 style="margin-top: 0;">👤 Votre Chauffeur</h3>
                <p style="margin: 5px 0;"><strong>Nom:</strong> {{ $booking->driver->name }}</p>
                <p style="margin: 5px 0;"><strong>Téléphone:</strong> {{ $booking->driver->phone }}</p>
            </div>
            @endif

            <div style="text-align: center; margin: 30px 0;">
                <p style="font-size: 18px; margin-bottom: 20px;">📍 <strong>Suivez votre chauffeur en temps réel</strong></p>
                <a href="{{ $trackingUrl }}" class="track-button">
                    SUIVRE MA COURSE EN DIRECT
                </a>
            </div>

            <div class="info-box">
                <p style="margin: 0; font-size: 14px; color: #666;">
                    ✓ Position GPS en temps réel<br>
                    ✓ Temps d'arrivée estimé (ETA)<br>
                    ✓ Itinéraire sur la carte<br>
                    ✓ Mises à jour automatiques
                </p>
            </div>

            <p style="font-size: 13px; color: #666; margin-top: 20px;">
                <strong>Note:</strong> Ce lien est unique et sécurisé. Il expirera automatiquement à la fin de votre course.
            </p>
            
            <p style="margin-top: 30px;">Bonne route!</p>
            <p><strong>L'équipe Taxi DUE</strong></p>
        </div>
        <div class="footer">
            <p>Taxi DUE - Service professionnel de transport</p>
            <p>Lien de suivi valide pendant 24 heures</p>
        </div>
    </div>
</body>
</html>
