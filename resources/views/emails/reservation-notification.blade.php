<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #DC143C; color: white; padding: 20px; text-align: center; }
        .content { background: #f9f9f9; padding: 20px; margin: 20px 0; }
        .info { margin: 10px 0; }
        .label { font-weight: bold; color: #165789; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚕 Nouvelle Réservation</h1>
        </div>
        <div class="content">
            <div class="info">
                <span class="label">Client:</span> {{ $reservation->name }}
            </div>
            <div class="info">
                <span class="label">Téléphone:</span> {{ $reservation->phone }}
            </div>
            <div class="info">
                <span class="label">Départ:</span> {{ $reservation->pickup }}
            </div>
            <div class="info">
                <span class="label">Destination:</span> {{ $reservation->destination }}
            </div>
            <div class="info">
                <span class="label">Date/Heure:</span> {{ $reservation->datetime }}
            </div>
            @if($reservation->message)
            <div class="info">
                <span class="label">Message:</span> {{ $reservation->message }}
            </div>
            @endif
        </div>
    </div>
</body>
</html>
