<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #DC143C; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 8px 8px; }
        .info-box { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .info-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚕 Réservation Confirmée</h1>
        </div>
        <div class="content">
            <p>Bonjour <strong>{{ $booking->client_name }}</strong>,</p>
            <p>Votre réservation a été confirmée avec succès!</p>
            
            <div class="info-box">
                <h3 style="margin-top: 0; color: #DC143C;">Détails de la Course</h3>
                <div class="info-row">
                    <span><strong>Départ:</strong></span>
                    <span>{{ Str::limit($booking->pickup_address, 40) }}</span>
                </div>
                <div class="info-row">
                    <span><strong>Destination:</strong></span>
                    <span>{{ Str::limit($booking->dest_address, 40) }}</span>
                </div>
                <div class="info-row">
                    <span><strong>Distance:</strong></span>
                    <span>{{ $booking->distance_km }} km</span>
                </div>
                <div class="info-row" style="border-bottom: none;">
                    <span><strong>Prix estimé:</strong></span>
                    <span style="color: #DC143C; font-size: 18px; font-weight: bold;">{{ $booking->price }} €</span>
                </div>
            </div>

            <p>Vous recevrez un email avec un lien de suivi en temps réel dès que votre chauffeur démarrera la course.</p>
            
            <p style="margin-top: 30px;">Merci de votre confiance!</p>
            <p><strong>L'équipe Taxi DUE</strong></p>
        </div>
        <div class="footer">
            <p>Taxi DUE - Service professionnel de transport</p>
            <p>Pour toute question, contactez-nous</p>
        </div>
    </div>
</body>
</html>
