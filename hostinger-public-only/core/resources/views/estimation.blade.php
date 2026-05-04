@extends('layouts.app')

@section('title', 'Estimation de Course - Taxi DUE')

@section('content')
<div class="estimation-page">
    <div class="estimation-top-nav anim-fade-in-down" style="max-width: 1300px; margin: 0 auto 2.5rem auto; display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 10;">
        <a href="/" class="btn-back" style="display:inline-flex; align-items:center; gap:8px; padding:0.75rem 1.2rem; background:white; color:#1e293b; text-decoration:none; font-weight:600; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.05); border:1px solid #e2e8f0; transition:all 0.3s ease;">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
        <div class="estimation-logo anim-float" style="font-size:1.8rem; font-weight:900; letter-spacing:-1px; background:white; padding:0.5rem 1.2rem; border-radius:16px; box-shadow:0 4px 15px rgba(0,0,0,0.05); border:1px solid #e2e8f0; display:flex; align-items:center; gap:4px;">
            <span style="color:#1e293b;">TAXI</span><span style="color:#DC143C;">DUE</span>
        </div>
    </div>

    <div class="estimation-header anim-fade-up">
        <h1><i class="fas fa-route" style="color: var(--color-secondary);"></i> Estimer ma Course</h1>
        <p>Planifiez votre trajet et obtenez une estimation instantanée de nos tarifs.</p>
    </div>

    <div class="estimation-container anim-fade-up" style="animation-delay: 0.1s;">
        
        <!-- Section Formulaire -->
        <div class="estimation-form-wrapper">
            <div class="estimation-actions">
                <button type="button" class="btn-action btn-geolocate" onclick="geolocateInitialPickup()" title="Me localiser">
                    <i class="fas fa-location-arrow"></i>
                    <span> Position Actuelle</span>
                </button>
            </div>

            <div id="waypoints-container" class="waypoints-list">
                <!-- Les waypoints (Départ, Etapes, Arrivées) seront générés ici par JS -->
            </div>
            
            <div class="estimation-actions-bottom">
                <button type="button" class="btn-action btn-add-step pulse-hover" onclick="addWaypointField()">
                    <i class="fas fa-plus-circle"></i> Ajouter une étape
                </button>
                <button type="button" onclick="reserveRoute()" class="btn-action btn-submit glow-effect" style="border:none;">
                    <i class="fas fa-check-circle"></i> Réserver le Trajet
                </button>
            </div>

            <!-- Résultat de l'estimation -->
            <div id="result" class="estimation-result" style="display: none;">
                <div class="result-header">
                    <h2>VOTRE ESTIMATION</h2>
                </div>
                
                <div class="result-stats">
                    <div class="stat-box">
                        <span class="stat-label">Distance totale</span>
                        <div class="stat-value"><span id="distance">0</span> km</div>
                    </div>
                </div>
                
                <div class="stat-box stat-price">
                    <span class="stat-label">Gamme de Prix</span>
                    <div class="stat-value highlight">Entre <span id="priceDay">0</span>€ et <span id="priceNight">0</span>€</div>
                </div>

                <div class="result-disclaimer">
                    <p><i class="fas fa-exclamation-triangle" style="color:#FFA500;"></i> Le montant final peut varier selon l’itinéraire réel, la circulation, le temps d’attente, l’approche et les suppléments réglementaires.</p>
                    <p><i class="fas fa-credit-card" style="color:#60A5FA;"></i> Les éventuels péages et frais annexes restent à la charge du client.</p>
                </div>
            </div>
        </div>

        <!-- Section Carte -->
        <div class="estimation-map-wrapper" style="position: relative;">
            <div id="map" class="estimation-map"></div>
        </div>

    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
/* CSS Modernisé et Responsive */
.estimation-page {
    min-height: calc(100vh - 80px);
    background: var(--color-bg-light, #f8f9fa);
    padding: 4rem 1rem;
    font-family: var(--font-primary, 'Inter', sans-serif);
}

.estimation-header {
    text-align: center;
    margin-bottom: 3rem;
    padding: 0 1rem;
}

.estimation-header h1 {
    color: var(--color-secondary, #DC143C);
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 0.8rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
}

.estimation-header p {
    color: var(--color-text-light, #6c757d);
    font-size: 1.15rem;
    max-width: 600px;
    margin: 0 auto;
}

.estimation-container {
    max-width: 1300px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 450px 1fr;
    gap: 2rem;
    align-items: start;
}

.estimation-form-wrapper {
    background: var(--color-bg, #ffffff);
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.06);
    padding: 2.5rem 2rem;
    border: 1px solid var(--color-border, #e2e8f0);
}

.estimation-map-wrapper {
    background: var(--color-bg, #ffffff);
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.06);
    overflow: hidden;
    border: 1px solid var(--color-border, #e2e8f0);
    height: 100%;
    min-height: 500px;
    position: relative;
}

.estimation-map {
    width: 100%;
    height: 100%;
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    z-index: 1;
}

.estimation-actions {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 1.8rem;
}

.waypoints-list {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    position: relative;
}

/* Connective line between waypoints */
.waypoints-list::before {
    content: '';
    position: absolute;
    top: 35px;
    bottom: 35px;
    left: 17px;
    width: 2px;
    background: var(--color-border, #e2e8f0);
    z-index: 0;
}

.waypoint-item {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    animation: fadeIn 0.3s ease forwards;
}

.waypoint-icon-wrapper {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    z-index: 2;
    flex-shrink: 0;
    margin-top: 5px;
}

.waypoint-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.waypoint-header {
    font-weight: 600;
    font-size: 0.95rem;
    color: var(--color-text, #2d3748);
}

.waypoint-input-group {
    display: flex;
    gap: 0.5rem;
    position: relative;
}

.styled-input {
    flex: 1;
    padding: 0.85rem 1rem;
    border: 2px solid var(--color-border, #e2e8f0);
    border-radius: 12px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: var(--color-bg-light, #f8f9fa);
    color: var(--color-text, #333);
}

.styled-input:focus {
    outline: none;
    border-color: var(--color-secondary, #DC143C);
    box-shadow: 0 0 0 4px rgba(220, 20, 60, 0.1);
    background: var(--color-bg, white);
}

.btn-icon-action {
    background: var(--color-bg-light, #f1f5f9);
    color: var(--color-text-light, #475569);
    border: 2px solid transparent;
    border-radius: 12px;
    padding: 0 1rem;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}

.btn-icon-action:hover {
    background: var(--color-border, #e2e8f0);
    color: var(--color-text, #1e293b);
}

.btn-icon-action.active {
    background: var(--color-secondary, #DC143C);
    color: white;
    border-color: var(--color-secondary, #DC143C);
    box-shadow: 0 4px 10px rgba(220, 20, 60, 0.2);
}

.btn-icon-delete {
    background: #fff5f5;
    color: #e53e3e;
    border: 2px solid transparent;
}

.btn-icon-delete:hover {
    background: #fed7d7;
    color: #c53030;
}

.search-results {
    position: absolute;
    top: calc(100% + 5px);
    left: 0;
    right: 0;
    background: var(--color-bg, white);
    border: 1px solid var(--color-border, #e2e8f0);
    border-radius: 12px;
    max-height: 250px;
    overflow-y: auto;
    z-index: 1000;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

.search-result-item {
    padding: 0.85rem 1rem;
    cursor: pointer;
    border-bottom: 1px solid var(--color-border, #f1f5f9);
    color: var(--color-text, #333);
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: background 0.2s ease;
}

.search-result-item:last-child {
    border-bottom: none;
}

.search-result-item:hover {
    background: var(--color-bg-light, #f8f9fa);
}

.estimation-actions-bottom {
    display: flex;
    justify-content: space-between;
    margin-top: 2rem;
    margin-left: 52px; /* icon width + gap */
    gap: 1rem;
}

.btn-action {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.85rem 1.25rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.btn-geolocate {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}
.btn-geolocate:hover {
    background: rgba(40, 167, 69, 0.15);
}

.btn-add-step {
    background: rgba(96, 165, 250, 0.1);
    color: #3b82f6;
    flex: 1;
    justify-content: center;
}
.btn-add-step:hover {
    background: rgba(96, 165, 250, 0.15);
}

.btn-submit {
    background: linear-gradient(135deg, var(--color-secondary, #DC143C) 0%, #ff4b2b 100%);
    color: white !important;
    flex: 1;
    justify-content: center;
    box-shadow: 0 8px 15px rgba(220, 20, 60, 0.2);
    font-size: 1rem;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}
.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 20px rgba(220, 20, 60, 0.3);
}

@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-5px); }
    100% { transform: translateY(0px); }
}
@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.anim-float { animation: float 4s ease-in-out infinite; }
.anim-fade-in-down { animation: fadeInDown 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
.btn-back:hover { background: #f8f9fa; transform: translateX(-5px); box-shadow: 0 6px 20px rgba(0,0,0,0.08); }

/* Résultat styling */
.estimation-result {
    margin-top: 2.5rem;
    background: white;
    border-radius: 16px;
    padding: 2rem 0 0 0;
    border-top: 1px solid var(--color-border, #e2e8f0);
    animation: fadeIn 0.4s ease forwards;
}

.result-header {
    text-align: center;
    margin-bottom: 1.5rem;
}

.result-header h2 {
    font-size: 1.1rem;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: var(--color-text-light, #64748b);
    font-weight: 700;
}

.result-stats {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
    margin-bottom: 1.25rem;
}

.stat-box {
    background: var(--color-bg-light, #f8f9fa);
    padding: 1.5rem;
    border-radius: 16px;
    text-align: center;
    border: 1px solid var(--color-border, #e2e8f0);
}

.stat-price {
    background: linear-gradient(135deg, var(--color-secondary, #DC143C) 0%, var(--color-primary, #FF6B35) 100%);
    color: white;
    border: none;
    box-shadow: 0 10px 25px rgba(220, 20, 60, 0.25);
    margin-bottom: 2rem;
}

.stat-label {
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    opacity: 0.8;
    margin-bottom: 0.5rem;
    display: block;
    color: var(--color-text-light, #64748b);
}

.stat-price .stat-label {
    color: rgba(255,255,255,0.9);
}

.stat-value {
    font-size: 2rem;
    font-weight: 800;
    color: var(--color-text, #1e293b);
}

.stat-price .stat-value {
    color: white;
    font-size: 1.8rem;
    line-height: 1.4;
}

.result-disclaimer {
    background: rgba(220, 20, 60, 0.05); /* very soft red tint */
    padding: 1.5rem;
    border-radius: 16px;
    font-size: 0.85rem;
    color: var(--color-text-light, #475569);
    border: 1px solid rgba(220, 20, 60, 0.1);
}

.result-disclaimer p {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 0.8rem;
    line-height: 1.5;
}
.result-disclaimer p:last-child {
    margin-bottom: 0;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Toast Message */
#map-select-toast {
    position: absolute;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    background: var(--color-text, #1e293b);
    color: white;
    padding: 12px 24px;
    border-radius: 30px;
    z-index: 1000;
    font-weight: 600;
    font-size: 0.95rem;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    pointer-events: none;
    animation: fadeIn 0.3s ease;
    white-space: nowrap;
}

/* Dark Mode Overrides */
[data-theme="dark"] .estimation-map-wrapper,
[data-theme="dark"] .estimation-form-wrapper {
    background: var(--color-bg);
}
[data-theme="dark"] .styled-input {
    background: var(--color-bg-light);
    color: var(--color-text);
}
[data-theme="dark"] .waypoint-header {
    color: var(--color-text);
}
[data-theme="dark"] .btn-icon-action {
    background: var(--color-bg-light);
    color: var(--color-text-light);
}
[data-theme="dark"] .search-results {
    background: var(--color-bg);
}
[data-theme="dark"] .search-result-item {
    color: var(--color-text);
}
[data-theme="dark"] .search-result-item:hover {
    background: var(--color-bg-light);
}
[data-theme="dark"] .stat-box {
    background: var(--color-bg-light);
}
[data-theme="dark"] .result-disclaimer {
    background: rgba(255,255,255,0.03);
    border-color: rgba(255,255,255,0.05);
}
[data-theme="dark"] .stat-label {
    color: var(--color-text-light);
}

/* Responsive Modifiers */
@media (max-width: 992px) {
    .estimation-container {
        grid-template-columns: 1fr;
        /* Swap order -> map first on mobile */
        display: flex;
        flex-direction: column-reverse; 
    }
    
    .estimation-map-wrapper {
        width: 100%;
        height: 400px;
        min-height: unset;
        /* Sur mobile on l'affiche en haut */
        order: 1;  
    }
    
    .estimation-form-wrapper {
        width: 100%;
        order: 2;
    }
}

@media (max-width: 576px) {
    .estimation-page {
        padding: 2rem 0.5rem;
    }
    .estimation-header h1 {
        font-size: 2rem;
    }
    .estimation-form-wrapper {
        padding: 1.5rem 1.25rem;
    }
    .estimation-map-wrapper {
        border-radius: 12px;
        height: 300px;
    }
    .estimation-actions {
        justify-content: center;
    }
    .estimation-actions-bottom {
        flex-direction: column;
        margin-left: 0;
    }
    .btn-action {
        justify-content: center;
    }
    .waypoints-list::before {
        display: none;
    }
    .waypoint-item {
        flex-direction: column;
        gap: 0.8rem;
    }
    .waypoint-icon-wrapper {
        display: none; /* Hide timeline icons on very small screens to save space */
    }
    .waypoint-input-group {
        margin-left: 0;
        width: 100%;
    }
    .stat-price .stat-value {
        font-size: 1.45rem;
    }
}
</style>

<script>
let map, routeLine = null;
let waypoints = [
    { type: 'pickup', lat: null, lng: null, address: '' },
    { type: 'destination', lat: null, lng: null, address: '' }
];
let waypointMarkers = [];
let searchTimeout;
let selectingForIndex = null;

// Initialization
map = L.map('map').setView([49.3586, 6.1686], 12);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(map);

const pickupIcon = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
    iconSize: [25, 41], iconAnchor: [12, 41], shadowSize: [41, 41]
});

const destIcon = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
    iconSize: [25, 41], iconAnchor: [12, 41], shadowSize: [41, 41]
});

const stepIcon = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-orange.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
    iconSize: [25, 41], iconAnchor: [12, 41], shadowSize: [41, 41]
});

renderWaypointInputs();

function geolocateInitialPickup() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            map.setView([lat, lng], 14);
            
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                .then(res => res.json())
                .then(data => {
                    const address = data.display_name || 'Position détectée';
                    window.setMapPoint(0, lat, lng, address);
                });
        }, function() {
            alert('Impossible de détecter votre position. Veuillez la chercher manuellement sur la carte.');
        });
    } else {
        alert('Votre navigateur ne supporte pas la géolocalisation.');
    }
}

function renderWaypointInputs() {
    const container = document.getElementById('waypoints-container');
    container.innerHTML = '';
    
    waypoints.forEach((wp, index) => {
        const isPickup = index === 0;
        const isDestination = index === waypoints.length - 1;
        
        let label = 'Étape intermédiaire';
        let iconHtml = '<i class="fas fa-map-marker" style="color: #ed8936;"></i>';
        if (isPickup) {
            label = 'Point de Départ';
            iconHtml = '<i class="fas fa-map-marker-alt" style="color: #28a745;"></i>';
        } else if (isDestination) {
            label = 'Destination Finale';
            iconHtml = '<i class="fas fa-flag-checkered" style="color: #DC143C;"></i>';
        }

        const div = document.createElement('div');
        div.className = 'waypoint-item';
        div.style.zIndex = 100 - index; // Empêche le menu déroulant d'être masqué par l'étape suivante
        div.innerHTML = `
            <div class="waypoint-icon-wrapper">
                ${iconHtml}
            </div>
            <div class="waypoint-content">
                <div class="waypoint-header">${label}</div>
                <div class="waypoint-input-group">
                    <input type="text" class="styled-input dest-search" data-index="${index}" 
                           value="${wp.address ? wp.address.replace(/"/g, '&quot;') : ''}" 
                           placeholder="${isPickup ? 'Où se trouve le passager ?' : 'Rechercher une adresse...'}">
                    
                    <button type="button" onclick="activateMapSelection(${index}, this)" class="btn-icon-action ${selectingForIndex === index ? 'active' : ''}" title="Sélectionner sur la carte">
                        <i class="fas fa-map-marked-alt"></i>
                    </button>
                    
                    ${(!isPickup && !isDestination) ? `
                        <button type="button" onclick="removeWaypoint(${index})" class="btn-icon-action btn-icon-delete" title="Supprimer l'étape">
                            <i class="fas fa-times"></i>
                        </button>
                    ` : ''}
                    
                    <div class="search-results" style="display: none;"></div>
                </div>
            </div>
        `;
        
        const input = div.querySelector('.dest-search');
        input.addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            const query = e.target.value;
            const resultsDiv = div.querySelector('.search-results');
            
            waypoints[index].lat = null;
            waypoints[index].lng = null;
            waypoints[index].address = query;
            
            if (query.length < 3) {
                resultsDiv.style.display = 'none';
                return;
            }
            searchTimeout = setTimeout(() => searchLocation(query, resultsDiv, index), 500);
        });
        
        container.appendChild(div);
    });
}

function searchLocation(query, resultsDiv, wpIndex) {
    fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=5`)
        .then(res => res.json())
        .then(data => {
            if (data.length === 0) {
                resultsDiv.innerHTML = '<div style="padding: 1rem; color: #666; font-size: 0.9rem;">Aucun résultat trouvé</div>';
                resultsDiv.style.display = 'block';
                return;
            }
            const html = data.map(item => {
                const safeName = item.display_name.replace(/'/g, "\\'").replace(/"/g, "&quot;");
                return `
                <div class="search-result-item" onclick="window.setMapPoint(${wpIndex}, ${item.lat}, ${item.lon}, '${safeName}')">
                    <i class="fas fa-search" style="color: #94a3b8; font-size: 0.85rem;"></i>
                    <span style="flex:1;">${item.display_name}</span>
                </div>`;
            }).join('');
            resultsDiv.innerHTML = html;
            resultsDiv.style.display = 'block';
        });
}

function addWaypointField() {
    waypoints.splice(waypoints.length - 1, 0, { type: 'step', lat: null, lng: null, address: '' });
    renderWaypointInputs();
}

function removeWaypoint(index) {
    if(selectingForIndex === index) disableMapSelection();
    waypoints.splice(index, 1);
    renderWaypointInputs();
    refreshMapMarkers();
    checkAndCalculateRoute();
}

window.activateMapSelection = function(index, btnEl) {
    if(selectingForIndex === index) {
        disableMapSelection();
        return;
    }

    selectingForIndex = index;
    renderWaypointInputs(); // Re-render to highlight active button
    
    document.getElementById('map').style.cursor = 'crosshair';
    
    // Scroll map smoothly into view on mobile
    if(window.innerWidth <= 992) {
        document.getElementById('map').scrollIntoView({behavior: 'smooth', block: 'start'});
    }
    
    const oldToast = document.getElementById('map-select-toast');
    if (oldToast) oldToast.remove();
    
    const toast = document.createElement('div');
    toast.id = 'map-select-toast';
    toast.innerHTML = '📍 Cliquez sur la carte pour définir le point';
    document.querySelector('.estimation-map-wrapper').appendChild(toast);
};

function disableMapSelection() {
    selectingForIndex = null;
    document.getElementById('map').style.cursor = '';
    const toast = document.getElementById('map-select-toast');
    if (toast) toast.remove();
    renderWaypointInputs();
}

// Global click to close dropdowns
document.addEventListener('click', function(e) {
    if (!e.target.closest('.waypoint-input-group')) {
        document.querySelectorAll('.search-results').forEach(el => el.style.display = 'none');
    }
});

let mapPopup = null;
map.on('click', function(e) {
    const lat = e.latlng.lat;
    const lng = e.latlng.lng;
    
    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
        .then(res => res.json())
        .then(data => {
            const address = data.display_name || `${lat.toFixed(4)}, ${lng.toFixed(4)}`;
            const safeAddress = address.replace(/'/g, "\\'").replace(/"/g, "&quot;");
            
            if (selectingForIndex !== null) {
                // If a selection mode is active, set it directly
                window.setMapPoint(selectingForIndex, lat, lng, safeAddress);
                disableMapSelection();
                return;
            }
            
            // Otherwise, show popup menu to choose
            const popupContent = document.createElement('div');
            popupContent.style.fontFamily = "'Inter', sans-serif";
            popupContent.innerHTML = `
                <div style="margin-bottom: 12px; font-weight: 600; font-size: 13px; line-height: 1.4; color:#333;">${address}</div>
                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <button onclick="window.setMapPoint(0, ${lat}, ${lng}, '${safeAddress}'); map.closePopup();" style="background:#28a745; color:white; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; font-weight:600; font-size:0.85rem;">Définir comme Départ</button>
                    <button onclick="window.addMapPointAsStep(${lat}, ${lng}, '${safeAddress}'); map.closePopup();" style="background:#f59e0b; color:white; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; font-weight:600; font-size:0.85rem;">Insérer comme Étape</button>
                    <button onclick="window.setMapPoint(${waypoints.length - 1}, ${lat}, ${lng}, '${safeAddress}'); map.closePopup();" style="background:#DC143C; color:white; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; font-weight:600; font-size:0.85rem;">Définir comme Arrivée</button>
                </div>
            `;
            
            if(mapPopup) map.closePopup(mapPopup);
            mapPopup = L.popup({maxWidth: 250})
                .setLatLng(e.latlng)
                .setContent(popupContent)
                .openOn(map);
        });
});

window.setMapPoint = function(index, lat, lng, address) {
    waypoints[index] = { ...waypoints[index], lat: parseFloat(lat), lng: parseFloat(lng), address: address };
    document.querySelectorAll('.search-results').forEach(el => el.style.display = 'none');
    renderWaypointInputs();
    refreshMapMarkers();
    checkAndCalculateRoute();
};

window.addMapPointAsStep = function(lat, lng, address) {
    waypoints.splice(waypoints.length - 1, 0, { type: 'step', lat: parseFloat(lat), lng: parseFloat(lng), address: address });
    renderWaypointInputs();
    refreshMapMarkers();
    checkAndCalculateRoute();
};

function refreshMapMarkers() {
    waypointMarkers.forEach(m => map.removeLayer(m));
    waypointMarkers = [];
    
    waypoints.forEach((wp, i) => {
        if(wp.lat !== null && wp.lng !== null) {
            let configIcon = stepIcon;
            if(i === 0) configIcon = pickupIcon;
            else if(i === waypoints.length - 1) configIcon = destIcon;
            
            let label = (i === 0) ? 'Départ' : (i === waypoints.length - 1) ? 'Arrivée' : `Étape`;
            const marker = L.marker([wp.lat, wp.lng], {icon: configIcon}).addTo(map).bindPopup(`<b>${label}</b><br><span style="font-size:0.85rem;">${wp.address}</span>`);
            waypointMarkers.push(marker);
        }
    });
}

function checkAndCalculateRoute() {
    const validPoints = waypoints.filter(wp => wp.lat !== null && wp.lng !== null);
    
    if(validPoints.length >= 2) {
        calculateRoute(validPoints);
    } else {
        document.getElementById('result').style.display = 'none';
        if (routeLine) map.removeLayer(routeLine);
    }
}

function calculateRoute(validWaypoints) {
    const payload = {
        waypoints: validWaypoints
    };
    
    fetch('{{ route("estimation.calculate") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            document.getElementById('distance').textContent = data.distance;
            document.getElementById('priceDay').textContent = data.priceDay;
            document.getElementById('priceNight').textContent = data.priceNight;
            document.getElementById('result').style.display = 'block';
            
            drawRouteOnMap(validWaypoints);
        } else {
            alert(data.message || 'Impossible de calculer la route.');
        }
    });
}

function drawRouteOnMap(validWaypoints) {
    if (routeLine) map.removeLayer(routeLine);
    
    const coordString = validWaypoints.map(wp => `${wp.lng},${wp.lat}`).join(';');
    
    fetch(`http://router.project-osrm.org/route/v1/driving/${coordString}?overview=full&geometries=geojson`)
        .then(res => res.json())
        .then(routeData => {
            if (routeData.routes && routeData.routes[0]) {
                const coords = routeData.routes[0].geometry.coordinates.map(c => [c[1], c[0]]);
                routeLine = L.polyline(coords, {
                    color: '#DC143C',
                    weight: 5,
                    opacity: 0.85
                }).addTo(map);
                map.fitBounds(routeLine.getBounds(), {padding: [30, 30]});
            }
        });
}

function resetMap() {
    waypoints = [
        { type: 'pickup', lat: null, lng: null, address: '' },
        { type: 'destination', lat: null, lng: null, address: '' }
    ];
    renderWaypointInputs();
    
    document.getElementById('result').style.display = 'none';
    
    if (routeLine) map.removeLayer(routeLine);
    waypointMarkers.forEach(m => map.removeLayer(m));
    waypointMarkers = [];
    
    if(mapPopup) map.closePopup(mapPopup);
    disableMapSelection();
    
    map.setView([49.3586, 6.1686], 12);
}

function reserveRoute() {
    let pickupUrl = '';
    let destUrl = '';
    
    if (waypoints.length >= 2) {
        if (waypoints[0].address) {
            pickupUrl = encodeURIComponent(waypoints[0].address);
        }
        if (waypoints[waypoints.length - 1].address) {
            destUrl = encodeURIComponent(waypoints[waypoints.length - 1].address);
        }
    }
    
    window.location.href = `/?pickup=${pickupUrl}&destination=${destUrl}#reservation`;
}
</script>
@endsection
