<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lien Expiré - Taxi DUE</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f8f9fa; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 2rem; }
        .container { max-width: 600px; background: white; border-radius: 12px; padding: 3rem; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .icon { width: 100px; height: 100px; background: #6c757d; border-radius: 50%; margin: 0 auto 2rem; display: flex; align-items: center; justify-content: center; }
        .icon svg { width: 60px; height: 60px; stroke: white; }
        h1 { color: #6c757d; font-size: 2rem; margin-bottom: 1rem; }
        p { color: #666; font-size: 1.1rem; line-height: 1.6; margin-bottom: 2rem; }
        .info-box { background: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; text-align: left; }
        .info-box h3 { color: #333; margin-bottom: 0.5rem; }
        .info-box ul { margin-left: 1.5rem; color: #666; }
        .info-box li { margin-bottom: 0.5rem; }
        a { display: inline-block; background: #DC143C; color: white; padding: 1rem 2rem; border-radius: 8px; text-decoration: none; font-weight: bold; }
        a:hover { background: #b01030; }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </div>

        <h1>{{ $message }}</h1>
        
        <p>Ce lien de suivi n'est plus valide. La course a été terminée ou le lien a expiré.</p>

        <div class="info-box">
            <h3>Pourquoi ce lien est-il expiré?</h3>
            <ul>
                <li>La course a été terminée par le chauffeur</li>
                <li>Le lien a dépassé sa durée de validité (24 heures)</li>
                <li>Le lien a été utilisé après l'annulation de la course</li>
            </ul>
        </div>

        <p style="font-size: 0.95rem; color: #666;">
            Pour toute question, veuillez contacter notre service client.
        </p>

        <a href="{{ route('home') }}">Retour à l'accueil</a>
    </div>
</body>
</html>
