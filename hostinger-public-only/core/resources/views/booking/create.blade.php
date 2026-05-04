@extends('layouts.app')

@section('title', 'RÃ©server une Course')

@section('content')
<div style="min-height: 100vh; background: #f8f9fa; padding: 2rem 0;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 1rem;">
        <h1 style="text-align: center; color: #DC143C; font-size: 2.5rem; margin-bottom: 2rem;">
            RÃ©server une Course
        </h1>

        @if ($errors->has('region') || $errors->has('error'))
            <div style="background:#fff1f2;color:#9f1239;border:1px solid #fecdd3;border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;">
                {{ $errors->first('region') ?: $errors->first('error') }}
            </div>
        @endif

        <form action="{{ route('booking.store') }}" method="POST" id="booking-form">
            @csrf
            <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); padding: 2rem; margin-bottom: 2rem;">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                    <div>
                        <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Nom</label>
                        <input type="text" name="client_name" required 
                               style="width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 8px;">
                    </div>
                    <div>
                        <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Email</label>
                        <input type="email" name="client_email" required placeholder="votre@email.com"
                               style="width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 8px;">
                    </div>
                </div>

                <div style="margin-bottom: 2rem;">
                    <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">TÃ©lÃ©phone</label>
                    <input type="tel" name="client_phone" required placeholder="+33612345678"
                           style="width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 8px;">
                </div>

                <div id="map" style="height: 400px; border-radius: 8px; margin-bottom: 2rem;"></div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                    <div>
                        <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">
                            <i class="fas fa-map-marker-alt" style="color: #28a745;"></i> DÃ©part (auto-dÃ©tectÃ©)
                        </label>
                        <input type="text" id="pickup-search" placeholder="Rechercher une adresse de dÃ©part..." 
                               style="width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 8px; margin-bottom: 0.5rem;">
                        <input type="text" id="pickup-address" name="pickup_address" readonly required
                               style="width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 8px; background: #f8f9fa;">
                        <input type="hidden" name="pickup_lat" id="pickup-lat">
                        <input type="hidden" name="pickup_lng" id="pickup-lng">
                        <div id="pickup-search-results" style="position: absolute; z-index: 9999; background: white; border:1px solid #ddd; border-radius: 8px; max-height: 300px; overflow-y: auto; width: 100%; display: none; box-shadow: 0 4px 12px rgba(0,0,0,0.15); top: 100%; left: 0; right: 0;"></div>
                    </div>
                    <div style="position: relative;">
                        <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">
                            <i class="fas fa-flag-checkered" style="color: #DC143C;"></i> Destination
                        </label>
                        <input type="text" id="dest-search" placeholder="Rechercher..." required
                               style="width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 8px;">
                        <input type="hidden" name="dest_address" id="dest-address">
                        <input type="hidden" name="dest_lat" id="dest-lat">
                        <input type="hidden" name="dest_lng" id="dest-lng">
                        <div id="search-results" style="position: absolute; z-index: 9999; background: white; border: 1px solid #ddd; border-radius: 8px; max-height: 300px; overflow-y: auto; width: 100%; display: none; box-shadow: 0 4px 12px rgba(0,0,0,0.15); top: 100%; left: 0; right: 0;"></div>
                    </div>
                </div>
                
                <style>
                .search-result-item:hover {
                    background-color: #f8f9fa !important;
                    transform: translateX(4px) !important;
                    border-left: 3px solid #DC143C !important;
                }
                .search-result-item:active {
                    background-color: #e9ecef !important;
                    transform: translateX(6px) !important;
                }
                #dest-search:focus + #search-results {
                    display: block !important;
                }
                </style>

                <div id="result" style="display: none; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem; border-radius: 12px; text-align: center; margin-bottom: 2rem;">
                    <h3 style="margin: 0 0 1rem 0;">Estimation</h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; max-width: 600px; margin: 0 auto;">
                        <div>
                            <div style="font-size: 0.9rem; opacity: 0.9;">Distance</div>
                            <div style="font-size: 2rem; font-weight: bold;"><span id="distance">0</span> km</div>
                        </div>
                        <div>
                            <div style="font-size: 0.9rem; opacity: 0.9;">Prix estimÃ©</div>
                            <div style="font-size: 2rem; font-weight: bold;"><span id="price">0</span> â‚¬</div>
                        </div>
                    </div>
                </div>

                <button type="submit" style="width: 100%; background: #DC143C; color: white; border: none; padding: 1rem; border-radius: 8px; font-size: 1.2rem; font-weight: bold; cursor: pointer;">
                    CONFIRMER LA RÃ‰SERVATION
                </button>
            </div>
        </form>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
let map, pickupMarker, destMarker, routeLine;
let pickupCoords = null, destCoords = null;
let searchTimeout, pickupSearchTimeout;
const allowedCountriesLabel = 'Europe';
const allowedBounds = L.latLngBounds(
    L.latLng(34.5, -25.0),
    L.latLng(71.5, 45.0)
);

map = L.map('map').setView([49.3586, 6.1686], 12);
map.setMaxBounds(allowedBounds);
map.on('drag', function() {
    map.panInsideBounds(allowedBounds, { animate: false });
});

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: 'Â© OpenStreetMap'
}).addTo(map);

const pickupIcon = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    shadowSize: [41, 41]
});

const destIcon = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    shadowSize: [41, 41]
});

function showRegionError(message = `La reservation est disponible uniquement en ${allowedCountriesLabel}.`) {
    const result = document.getElementById('result');
    result.style.display = 'block';
    result.style.background = 'linear-gradient(135deg, #991b1b 0%, #b91c1c 100%)';
    result.innerHTML = `
        <h3 style="margin: 0 0 0.75rem 0;">Zone non prise en charge</h3>
        <p style="margin: 0; opacity: 0.95;">${message}</p>
    `;
}

function resetEstimationPanel() {
    const result = document.getElementById('result');
    result.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
    result.innerHTML = `
        <h3 style="margin: 0 0 1rem 0;">Estimation</h3>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; max-width: 600px; margin: 0 auto;">
            <div>
                <div style="font-size: 0.9rem; opacity: 0.9;">Distance</div>
                <div style="font-size: 2rem; font-weight: bold;"><span id="distance">0</span> km</div>
            </div>
            <div>
                <div style="font-size: 0.9rem; opacity: 0.9;">Prix estimÃ©</div>
                <div style="font-size: 2rem; font-weight: bold;"><span id="price">0</span> â‚¬</div>
            </div>
        </div>
    `;
}

async function ensureAllowedRegion(lat, lon) {
    const numericLat = parseFloat(lat);
    const numericLon = parseFloat(lon);

    return numericLat >= 34.5
        && numericLat <= 71.5
        && numericLon >= -25.0
        && numericLon <= 45.0;
}

if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
        async function(position) {
            pickupCoords = {lat: position.coords.latitude, lng: position.coords.longitude};

            if (!(await ensureAllowedRegion(pickupCoords.lat, pickupCoords.lng))) {
                pickupCoords = null;
                document.getElementById('pickup-lat').value = '';
                document.getElementById('pickup-lng').value = '';
                document.getElementById('pickup-address').removeAttribute('readonly');
                document.getElementById('pickup-address').placeholder = `Adresse de dÃ©part en ${allowedCountriesLabel}`;
                showRegionError();
                map.fitBounds(allowedBounds, {padding: [20, 20]});
                return;
            }

            pickupMarker = L.marker([pickupCoords.lat, pickupCoords.lng], {icon: pickupIcon, draggable: false}).addTo(map).bindPopup('DÃ©part').openPopup();
            map.setView([pickupCoords.lat, pickupCoords.lng], 13);
            
            document.getElementById('pickup-lat').value = pickupCoords.lat;
            document.getElementById('pickup-lng').value = pickupCoords.lng;
            
            detectAddress(pickupCoords.lat, pickupCoords.lng);
        },
        function(error) {
            console.error('Geolocation error:', error);
            document.getElementById('pickup-address').removeAttribute('readonly');
            document.getElementById('pickup-address').placeholder = `Entrez votre adresse de dÃ©part en ${allowedCountriesLabel}`;
        }
    );
}

function detectAddress(lat, lon) {
    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}&addressdetails=1`)
        .then(res => res.json())
        .then(data => {
            if (data && data.display_name) {
                let address = data.display_name;
                
                if (data.address) {
                    const parts = [];
                    if (data.address.road) parts.push(data.address.road);
                    if (data.address.house_number) parts.unshift(data.address.house_number);
                    if (data.address.postcode) parts.push(data.address.postcode);
                    if (data.address.city || data.address.town || data.address.village) {
                        parts.push(data.address.city || data.address.town || data.address.village);
                    }
                    if (data.address.country) parts.push(data.address.country);
                    
                    if (parts.length > 0) {
                        address = parts.join(', ');
                    }
                }
                
                document.getElementById('pickup-address').value = address;
                document.getElementById('search-results').style.display = 'none';
            }
        })
        .catch(error => {
            console.error('Address detection error:', error);
            document.getElementById('pickup-address').value = `${lat.toFixed(6)}, ${lon.toFixed(6)}`;
        });
}

function handleSearch(searchId, resultsId, isPickup = false) {
    clearTimeout(isPickup ? pickupSearchTimeout : searchTimeout);
    const searchElement = document.getElementById(searchId);
    const query = searchElement.value;
    
    if (query.length < 2) {
        document.getElementById(resultsId).style.display = 'none';
        return;
    }
    
    const timer = setTimeout(() => {
        const searchQuery = encodeURIComponent(query);
        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${searchQuery}&limit=5&addressdetails=1&viewbox=-25.0,71.5,45.0,34.5&bounded=1`)
            .then(res => res.json())
            .then(data => {
                const resultsDiv = document.getElementById(resultsId);
                if (data.length === 0) {
                    resultsDiv.innerHTML = '<div style="padding: 1rem; color: #666;">Aucun rÃ©sultat trouvÃ©</div>';
                    resultsDiv.style.display = 'block';
                    return;
                }
                
                resultsDiv.innerHTML = data.map((item) => {
                    let displayName = item.display_name;
                    
                    if (item.address) {
                        const parts = [];
                        if (item.address.road) parts.push(item.address.road);
                        if (item.address.house_number) parts.unshift(item.address.house_number);
                        if (item.address.postcode) parts.push(item.address.postcode);
                        if (item.address.city || item.address.town || item.address.village) {
                            parts.push(item.address.city || item.address.town || item.address.village);
                        }
                        if (item.address.country && item.address.country !== 'France') {
                            parts.push(item.address.country);
                        }
                        
                        if (parts.length > 0) {
                            displayName = parts.join(', ');
                        }
                    }
                    
                    const type = item.type === 'city' ? 'ðŸ™ï¸' : 
                                item.type === 'town' ? 'ðŸ˜ï¸' : 
                                item.type === 'village' ? 'ðŸ¡' : 
                                item.type === 'road' ? 'ðŸ›£ï¸' : 
                                item.type === 'address' ? 'ðŸ“' : 'ðŸ“';
                    
                    const arrowColor = isPickup ? '#28a745' : '#DC143C';
                    const selectFunction = isPickup ? 'selectPickup' : 'selectDestination';
                    
                    return `<div onclick="${selectFunction}(${item.lat}, ${item.lon}, '${item.display_name.replace(/'/g, "\\'")}')"
                          style="padding: 0.75rem; cursor: pointer; border-bottom: 1px solid #eee; display: flex; align-items: center; gap: 0.5rem; transition: all 0.2s ease;"
                          onmouseover="this.style.backgroundColor='#f8f9fa'; this.style.transform='translateX(4px)'" 
                          onmouseout="this.style.backgroundColor='white'; this.style.transform='translateX(0)'"
                          class="search-result-item">
                        <span style="font-size: 1.2rem; min-width: 30px;">${type}</span>
                        <div style="flex: 1;">
                            <div style="font-weight: 500; color: #333;">${displayName}</div>
                            ${item.display_name !== displayName ? `<div style="font-size: 0.85rem; color: #666; margin-top: 0.25rem;">${item.display_name}</div>` : ''}
                        </div>
                        <span style="color: ${arrowColor}; font-size: 0.8rem;">â†’</span>
                    </div>`;
                }).join('');
                resultsDiv.style.display = 'block';
            })
            .catch(error => {
                console.error('Search error:', error);
                const resultsDiv = document.getElementById(resultsId);
                resultsDiv.innerHTML = '<div style="padding: 1rem; color: #666;">Erreur de recherche</div>';
                resultsDiv.style.display = 'block';
            });
    }, 300);

    if (isPickup) {
        pickupSearchTimeout = timer;
    } else {
        searchTimeout = timer;
    }
}

document.getElementById('pickup-search').addEventListener('input', function() {
    handleSearch('pickup-search', 'pickup-search-results', true);
});

document.getElementById('dest-search').addEventListener('input', function() {
    handleSearch('dest-search', 'search-results', false);
});

async function selectPickup(lat, lon, address) {
    if (!(await ensureAllowedRegion(lat, lon))) {
        showRegionError();
        return;
    }

    pickupCoords = {lat: parseFloat(lat), lng: parseFloat(lon)};
    if (pickupMarker) map.removeLayer(pickupMarker);
    pickupMarker = L.marker([lat, lon], {icon: pickupIcon, draggable: false}).addTo(map).bindPopup('DÃ©part').openPopup();
    
    document.getElementById('pickup-search').value = address;
    document.getElementById('pickup-address').value = address;
    document.getElementById('pickup-lat').value = lat;
    document.getElementById('pickup-lng').value = lon;
    document.getElementById('pickup-search-results').style.display = 'none';
    
    resetEstimationPanel();
    if (destCoords) calculateRoute();
}

async function selectDestination(lat, lon, address) {
    if (!(await ensureAllowedRegion(lat, lon))) {
        showRegionError();
        return;
    }

    destCoords = {lat: parseFloat(lat), lng: parseFloat(lon)};
    if (destMarker) map.removeLayer(destMarker);
    destMarker = L.marker([lat, lon], {icon: destIcon, draggable: false}).addTo(map).bindPopup('Destination').openPopup();
    
    document.getElementById('dest-search').value = address;
    document.getElementById('dest-address').value = address;
    document.getElementById('dest-lat').value = lat;
    document.getElementById('dest-lng').value = lon;
    document.getElementById('search-results').style.display = 'none';
    
    resetEstimationPanel();
    if (pickupCoords) calculateRoute();
}

function calculateRoute() {
    fetch(`https://router.project-osrm.org/route/v1/driving/${pickupCoords.lng},${pickupCoords.lat};${destCoords.lng},${destCoords.lat}?overview=full&geometries=geojson`)
        .then(res => res.json())
        .then(data => {
            if (data.routes && data.routes[0]) {
                resetEstimationPanel();
                const distanceKm = (data.routes[0].distance / 1000).toFixed(2);
                const price = (distanceKm * 1).toFixed(2);
                
                document.getElementById('distance').textContent = distanceKm;
                document.getElementById('price').textContent = price;
                document.getElementById('result').style.display = 'block';
                
                if (routeLine) map.removeLayer(routeLine);
                const coords = data.routes[0].geometry.coordinates.map(c => [c[1], c[0]]);
                routeLine = L.polyline(coords, {color: '#DC143C', weight: 4, opacity: 0.7}).addTo(map);
                map.fitBounds(routeLine.getBounds(), {padding: [50, 50]});
            }
        });
}

document.addEventListener('click', function(e) {
    const destSearchResults = document.getElementById('search-results');
    const pickupSearchResults = document.getElementById('pickup-search-results');
    
    if (!e.target.closest('#dest-search') && 
        !e.target.closest('#pickup-search') && 
        !e.target.closest('#search-results') &&
        !e.target.closest('#pickup-search-results')) {
        destSearchResults.style.display = 'none';
        pickupSearchResults.style.display = 'none';
    }
});
</script>
@endsection
