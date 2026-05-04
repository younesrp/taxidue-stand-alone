@extends('layouts.app')

@section('title', 'Mentions Légales - Taxi DUE')

@section('content')
<div style="min-height: 100vh; background: #f8f9fa; padding: 4rem 1rem;">
    <div style="max-width: 800px; margin: 0 auto; background: white; padding: 3rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        
        <h1 style="color: #DC143C; text-align: center; margin-bottom: 2rem;">📝 Mentions légales – TAXI DUE</h1>

        <section style="margin-bottom: 2rem;">
            <h2 style="color: #1a202c; border-bottom: 2px solid #e2e8f0; padding-bottom: 0.5rem; margin-bottom: 1rem;">Éditeur du site</h2>
            <p><strong>TAXI UNO</strong><br>
            SARL à associé unique (EURL)<br>
            <strong>SIREN :</strong> 981 239 460<br>
            <strong>RCS :</strong> Immatriculée au Registre National des Entreprises (RNE)<br>
            <strong>Siège social :</strong> 12 Avenue René Grandpierre, 54190 Villerupt – France<br>
            <strong>TVA intracommunautaire :</strong> FR28 981 239 460<br>
            <strong>Code APE / NAF :</strong> 4932Z – Transports de voyageurs par taxis</p>
        </section>

        <section style="margin-bottom: 2rem;">
            <h2 style="color: #1a202c; border-bottom: 2px solid #e2e8f0; padding-bottom: 0.5rem; margin-bottom: 1rem;">🚖 Activités exercées</h2>
            <ul style="list-style-type: disc; margin-left: 1.5rem; line-height: 1.6;">
                <li>Transport de personnes toutes distances par taxi</li>
                <li>Transport de personnes à mobilité réduite (TPMR)</li>
                <li>Transport de malades assis</li>
                <li>Transport de lettres, colis et marchandises</li>
                <li>Transport public routier de personnes</li>
                <li>Location de véhicules de tourisme avec ou sans chauffeur</li>
                <li>Et toutes activités ou prestations similaires, annexes ou connexes</li>
            </ul>
        </section>

        <section style="margin-bottom: 2rem;">
            <h2 style="color: #1a202c; border-bottom: 2px solid #e2e8f0; padding-bottom: 0.5rem; margin-bottom: 1rem;">Informations complémentaires</h2>
            <p>👉 <strong>TAXI DUE</strong> est une marque commerciale exploitée par la société <strong>TAXI UNO</strong>.</p>
            <p>👉 <strong>Zone principale d’intervention :</strong><br>
            Commune de Crusnes (54)<br>
            Autorisation de stationnement n°02 (ADS n°2 – Crusnes)</p>
            <p>👉 <strong>Zones desservies régulièrement :</strong><br>
            Crusnes, Longwy, Herserange, Longlaville, Villerupt, Thionville, Esch-sur-Alzette, Luxembourg et toute la région transfrontalière.</p>
        </section>

        <section style="margin-bottom: 2rem;">
            <h2 style="color: #1a202c; border-bottom: 2px solid #e2e8f0; padding-bottom: 0.5rem; margin-bottom: 1rem;">👤 Responsable de la publication</h2>
            <p><strong>Yahya NEGGAZ</strong> – Gérant<br>
            📞 Téléphone : 07 58 04 05 94<br>
            📧 Email : contact@taxiuno.fr</p>
        </section>

        <section style="margin-bottom: 2rem;">
            <h2 style="color: #1a202c; border-bottom: 2px solid #e2e8f0; padding-bottom: 0.5rem; margin-bottom: 1rem;">🌐 Hébergement du site</h2>
            <p>Le site www.taxidue.fr est hébergé par :<br>
            <strong>Hostinger International Ltd.</strong><br>
            61 Lordou Vironos Street<br>
            6023 Larnaca – Chypre<br>
            📧 Email : support@hostinger.com<br>
            🌍 Site : <a href="https://www.hostinger.fr" target="_blank" style="color: #DC143C;">www.hostinger.fr</a></p>
        </section>

        <section style="margin-bottom: 2rem;">
            <h2 style="color: #1a202c; border-bottom: 2px solid #e2e8f0; padding-bottom: 0.5rem; margin-bottom: 1rem;">©️ Propriété intellectuelle</h2>
            <p>L’ensemble du contenu du site (textes, images, graphismes, logo, etc.) est la propriété exclusive de TAXI UNO, sauf mention contraire.</p>
            <p>Toute reproduction, représentation ou diffusion, même partielle, est interdite sans autorisation écrite préalable.</p>
        </section>

        <section style="margin-bottom: 2rem;">
            <h2 style="color: #1a202c; border-bottom: 2px solid #e2e8f0; padding-bottom: 0.5rem; margin-bottom: 1rem;">🔐 Données personnelles</h2>
            <p>Conformément au Règlement Général sur la Protection des Données (RGPD), vous disposez :</p>
            <ul style="list-style-type: disc; margin-left: 1.5rem; line-height: 1.6; margin-bottom: 1rem;">
                <li>d’un droit d’accès</li>
                <li>de rectification</li>
                <li>de suppression de vos données</li>
            </ul>
            <p>📩 Pour toute demande : contact@taxiuno.fr</p>
            
            <h3 style="color: #2d3748; font-size: 1.1rem; margin-top: 1.5rem;">🚫 Opposition à la prospection</h3>
            <p>TAXI UNO s’oppose à toute utilisation de ses données à des fins de prospection commerciale, conformément à l’article 21 du règlement (UE) 2016/679 (RGPD).</p>
        </section>

        <div style="text-align: center; margin-top: 3rem;">
            <a href="{{ route('home') }}" class="btn btn--primary" style="background: #DC143C; color: white; padding: 0.8rem 2rem; border-radius: 8px; text-decoration: none; font-weight: bold;">
                Retour à l'accueil
            </a>
        </div>
    </div>
</div>

<style>
/* Adaptations pour le dark mode sur la page (si supporté via styles globaux) */
[data-theme="dark"] .bg-white,
[data-theme="dark"] div[style*="background: white"] {
    background: var(--color-bg-light) !important;
}
[data-theme="dark"] h2[style*="color: #1a202c"] {
    color: var(--color-text) !important;
    border-color: var(--color-border) !important;
}
[data-theme="dark"] p, [data-theme="dark"] li {
    color: var(--color-text-light);
}
[data-theme="dark"] h3[style*="color: #2d3748"] {
    color: var(--color-text) !important;
}
[data-theme="dark"] a[style*="color: #DC143C;"] {
    color: var(--color-secondary) !important;
}
</style>
@endsection
