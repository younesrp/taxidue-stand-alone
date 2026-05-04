<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi en Direct - Taxi DUE</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-orange: #FF8C00;
            --secondary-black: #121212;
            --accent-gray: #F8F9FA;
            --white: #FFFFFF;
            --success-green: #2ecc71;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--white); 
            color: var(--secondary-black);
            padding-bottom: 40px;
        }

        /* Header Style */
        .header { 
            background: var(--secondary-black); 
            color: var(--white); 
            padding: 2rem 1rem; 
            text-align: center;
            border-bottom: 4px solid var(--primary-orange);
        }
        
        .header h1 { font-size: 1.6rem; font-weight: 800; letter-spacing: -0.5px; }
        .header h1 span { color: var(--primary-orange); }
        .header p { opacity: 0.7; font-size: 0.85rem; margin-top: 5px; }

        .container { max-width: 1100px; margin: -30px auto 0; padding: 0 1rem; }

        /* Status Cards */
        .status-bar { 
            background: var(--white); 
            border-radius: 20px; 
            padding: 1rem; 
            margin-bottom: 1.5rem; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .status-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); 
            gap: 1rem; 
        }

        .status-item { 
            text-align: center; 
            padding: 1.2rem; 
            background: var(--accent-gray); 
            border-radius: 15px;
            transition: 0.3s;
            border: 1px solid transparent;
        }

        .status-item:hover { border-color: var(--primary-orange); background: var(--white); }

        .status-item .icon { font-size: 1.5rem; margin-bottom: 0.5rem; color: var(--primary-orange); }
        .status-item .label { font-size: 0.75rem; color: #777; font-weight: 600; text-transform: uppercase; }
        .status-item .value { font-size: 1.2rem; font-weight: 800; color: var(--secondary-black); }

        /* Special Box for ETA */
        .eta-box { 
            background: var(--primary-orange); 
            color: var(--white); 
        }
        .eta-box .icon, .eta-box .label, .eta-box .value { color: var(--white); }

        /* Map Section */
        #map { 
            height: 450px; 
            border-radius: 24px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
            margin-bottom: 1.5rem;
            border: 6px solid var(--white);
        }

        /* Information Cards */
        .info-card { 
            background: var(--white); 
            border-radius: 24px; 
            padding: 2rem; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid #f0f0f0;
        }

        .info-card h3 { 
            margin-bottom: 1.5rem; 
            font-size: 1.2rem; 
            display: flex; 
            align-items: center;
            gap: 10px;
        }

        .info-card h3 i { color: var(--primary-orange); }

        .info-row { 
            display: flex; 
            align-items: center; 
            padding: 1rem 0; 
            border-bottom: 1px solid #f8f8f8; 
        }

        .info-row:last-child { border-bottom: none; }

        .info-row .icon { 
            width: 45px; 
            height: 45px;
            background: var(--accent-gray);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem; 
            color: var(--secondary-black); 
            margin-right: 15px;
        }

        .info-row .label { font-size: 0.8rem; color: #888; font-weight: 500; }
        .info-row .text { font-weight: 700; font-size: 0.95rem; }

        /* Pulse Animation */
        .pulse { 
            display: inline-block;
            width: 8px;
            height: 8px;
            background: var(--primary-orange);
            border-radius: 50%;
            margin-right: 5px;
            animation: pulse-ring 1.5s cubic-bezier(0.455, 0.03, 0.515, 0.955) infinite;
        }

        @keyframes pulse-ring {
            0% { transform: scale(0.33); opacity: 1; }
            80%, 100% { opacity: 0; }
        }

        .completed { background: var(--success-green) !important; }

        @media (max-width: 768px) {
            .container { margin-top: -20px; }
            .status-grid { grid-template-columns: 1fr 1fr; }
            .status-item:first-child { grid-column: span 2; }
            #map { height: 350px; }
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Taxi<span>DUE</span> Live Tracking</h1>
        <p><span class="pulse"></span> Connexion en direct avec votre chauffeur</p>
    </div>

    <div class="container">
        <div class="status-bar">
            <div class="status-grid">
                <div class="status-item eta-box" id="eta-box">
                    <div class="icon"><i class="fas fa-clock"></i></div>
                    <div class="label">Arrivée prévue</div>
                    <div class="value" id="eta-display">Calcul...</div>
                </div>
                <div class="status-item">
                    <div class="icon"><i class="fas fa-shield-alt"></i></div>
                    <div class="label">Statut</div>
                    <div class="value" id="status-display" style="color: var(--primary-orange);">{{ ucfirst($booking->status) }}</div>
                </div>
                <div class="status-item">
                    <div class="icon"><i class="fas fa-road"></i></div>
                    <div class="label">Distance</div>
                    <div class="value">{{ $booking->distance_km }} km</div>
                </div>
            </div>
        </div>

        <div id="map"></div>

        <div class="info-card">
            <h3><i class="fas fa-address-card"></i> Détails du voyage</h3>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 0 2rem;">
                <div>
                    @if($booking->driver)
                    <div class="info-row">
                        <div class="icon"><i class="fas fa-user-tie"></i></div>
                        <div class="content">
                            <div class="label">Chauffeur</div>
                            <div class="text">{{ $booking->driver->name }}</div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="icon"><i class="fas fa-phone-alt"></i></div>
                        <div class="content">
                            <div class="label">Téléphone</div>
                            <div class="text">{{ $booking->driver->phone }}</div>
                        </div>
                    </div>
                    @endif
                </div>

                <div>
                    <div class="info-row">
                        <div class="icon"><i class="fas fa-location-arrow" style="color: var(--success-green);"></i></div>
                        <div class="content">
                            <div class="label">Point de départ</div>
                            <div class="text">{{ Str::limit($booking->pickup_address, 40) }}</div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="icon"><i class="fas fa-map-marker-alt" style="color: var(--primary-orange);"></i></div>
                        <div class="content">
                            <div class="label">Destination</div>
                            <div class="text">{{ Str::limit($booking->dest_address, 40) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="info-row" style="margin-top: 1rem; border-top: 2px solid var(--accent-gray); pt: 1rem;">
                <div class="icon" style="background: var(--secondary-black); color: var(--white);"><i class="fas fa-wallet"></i></div>
                <div class="content">
                    <div class="label">Tarif Total</div>
                    <div class="text" style="font-size: 1.4rem; color: var(--secondary-black);">{{ $booking->price }} €</div>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 2rem; color: #bbb; font-size: 0.8rem; font-weight: 600;">
            SYSTEME DE NAVIGATION SECURISE &bull; TAXI DUE 2026
        </div>

        <!-- Driver Tracker Embed -->
        <div style="margin-top: 2rem; border: 3px solid var(--primary-orange); border-radius: 15px; overflow: hidden;">
            <div style="background: var(--primary-orange); color: white; padding: 10px; text-align: center; font-weight: bold;">
                Interface Chauffeur - Suivi en Direct
            </div>
            <iframe src="/driver/tracker" style="width: 100%; height: 600px; border: none;"></iframe>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        let map, driverMarker, pickupMarker, destMarker, routeLine;
        const token = '{{ $booking->tracking_token }}';

        map = L.map('map', { zoomControl: false }).setView([{{ $booking->pickup_lat }}, {{ $booking->pickup_lng }}], 13);
        L.control.zoom({ position: 'bottomright' }).addTo(map);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; CartoDB'
        }).addTo(map);

        // Custom Markers with Orange & Black theme
        const createIcon = (color) => L.icon({
            iconUrl: `https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-${color}.png`,
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
        });

        pickupMarker = L.marker([{{ $booking->pickup_lat }}, {{ $booking->pickup_lng }}], {icon: createIcon('green')}).addTo(map);
        destMarker = L.marker([{{ $booking->dest_lat }}, {{ $booking->dest_lng }}], {icon: createIcon('orange')}).addTo(map);

        // Fetch Route with Orange Color
        fetch(`https://router.project-osrm.org/route/v1/driving/{{ $booking->pickup_lng }},{{ $booking->pickup_lat }};{{ $booking->dest_lng }},{{ $booking->dest_lat }}?overview=full&geometries=geojson`)
            .then(res => res.json())
            .then(data => {
                if (data.routes && data.routes[0]) {
                    const coords = data.routes[0].geometry.coordinates.map(c => [c[1], c[0]]);
                    routeLine = L.polyline(coords, {color: '#FF8C00', weight: 5, opacity: 0.6}).addTo(map);
                    map.fitBounds(routeLine.getBounds(), {padding: [50, 50]});
                }
            });

        function updateLocation() {
            fetch(`/tracking/${token}/location`)
                .then(res => res.json())
                .then(data => {
                    if (data.driver_lat && data.driver_lng) {
                        const pos = [data.driver_lat, data.driver_lng];
                        if (driverMarker) {
                            driverMarker.setLatLng(pos);
                        } else {
                            driverMarker = L.marker(pos, {icon: createIcon('black')}).addTo(map)
                                .bindPopup(`<b>Chauffeur en route</b>`).openPopup();
                        }

                        if (data.eta_minutes) {
                            document.getElementById('eta-display').textContent = data.eta_minutes < 1 ? 'Arrivée imminente' : data.eta_minutes + ' min';
                        }

                        if (data.status === 'completed') {
                            document.getElementById('eta-box').classList.add('completed');
                            document.getElementById('eta-display').textContent = 'Terminée';
                            document.getElementById('status-display').textContent = 'Arrivé';
                            clearInterval(updateInterval);
                        }
                    }
                });
        }

        updateLocation();
        const updateInterval = setInterval(updateLocation, 3000);
    </script>
</body>
</html>