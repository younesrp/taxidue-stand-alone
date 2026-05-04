@extends('layouts.app')

@section('title', 'Réservation Confirmée')

@section('content')
<div style="min-height: 100vh; background: #f8f9fa; padding: 2rem 0; display: flex; align-items: center; justify-content: center;">
    <div style="max-width: 600px; width: 100%; padding: 0 1rem;">
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); padding: 3rem; text-align: center;">
            
            <div style="width: 80px; height: 80px; background: #28a745; border-radius: 50%; margin: 0 auto 2rem; display: flex; align-items: center; justify-content: center;">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>

            <h1 style="color: #28a745; font-size: 2rem; margin-bottom: 1rem;">Réservation Confirmée!</h1>
            
            <p style="color: #666; font-size: 1.1rem; margin-bottom: 2rem;">
                Merci <strong>{{ $booking->client_name }}</strong>, votre réservation a été enregistrée avec succès.
            </p>

            <div style="background: #f8f9fa; padding: 2rem; border-radius: 8px; margin-bottom: 2rem; text-align: left;">
                <h3 style="margin: 0 0 1rem 0; color: #DC143C;">Détails de votre course</h3>
                <div style="margin-bottom: 0.75rem;">
                    <strong>Départ:</strong><br>
                    <span style="color: #666;">{{ Str::limit($booking->pickup_address, 60) }}</span>
                </div>
                <div style="margin-bottom: 0.75rem;">
                    <strong>Destination:</strong><br>
                    <span style="color: #666;">{{ Str::limit($booking->dest_address, 60) }}</span>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                    <div>
                        <strong>Distance:</strong><br>
                        <span style="color: #DC143C; font-size: 1.2rem; font-weight: bold;">{{ $booking->distance_km }} km</span>
                    </div>
                    <div>
                        <strong>Prix estimé:</strong><br>
                        <span style="color: #DC143C; font-size: 1.2rem; font-weight: bold;">{{ $booking->price }} €</span>
                    </div>
                </div>
            </div>

            <div style="background: #e3f2fd; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem;">
                <p style="margin: 0; color: #0c5460;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 0.5rem;">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <strong>Un email de confirmation a été envoyé à:</strong><br>
                    {{ $booking->client_email }}
                </p>
            </div>

            <div style="background: #fff3cd; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; text-align: left;">
                <h4 style="margin: 0 0 0.5rem 0; color: #856404;">📧 Prochaine étape</h4>
                <p style="margin: 0; color: #856404; font-size: 0.95rem;">
                    Dès que votre chauffeur démarrera la course, vous recevrez un <strong>email avec un lien de suivi en temps réel</strong> pour suivre sa position GPS et voir le temps d'arrivée estimé.
                </p>
            </div>

            <a href="{{ route('home') }}" style="display: inline-block; background: #DC143C; color: white; padding: 1rem 2rem; border-radius: 8px; text-decoration: none; font-weight: bold; margin-top: 1rem;">
                Retour à l'accueil
            </a>
        </div>
    </div>
</div>
@endsection
