<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tracker Auto - Taxi DUE</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-orange: #FF8C00;
            --dark-black: #1A1A1A;
            --light-gray: #F4F7F6;
            --white: #FFFFFF;
            --success: #27ae60;
            --error: #e74c3c;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--light-gray); 
            color: var(--dark-black);
            line-height: 1.6;
            padding: 20px;
        }

        .container { 
            max-width: 500px; 
            margin: 20px auto; 
            background: var(--white); 
            border-radius: 20px; 
            padding: 2rem; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.08); 
        }

        header {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        h1 { 
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-black);
        }

        h1 span { color: var(--primary-orange); }

        .booking-info { 
            background: #fff9f2; 
            border: 1px solid rgba(255, 140, 0, 0.2);
            padding: 1.5rem; 
            border-radius: 15px; 
            margin: 1.5rem 0; 
        }

        .booking-info h3 { font-size: 1.1rem; margin-bottom: 1rem; }
        .booking-info p { font-size: 0.9rem; margin-bottom: 8px; color: #444; }
        .booking-info strong { color: var(--dark-black); }

        .location-badge {
            display: flex;
            justify-content: space-between;
            background: var(--dark-black);
            color: white;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 1rem;
            font-size: 0.8rem;
        }

        .location-badge span { color: var(--primary-orange); font-weight: bold; }

        .btn-grid {
            display: grid;
            gap: 10px;
            margin-top: 1rem;
        }

        button { 
            width: 100%; 
            background: var(--dark-black); 
            color: white; 
            border: none; 
            padding: 14px; 
            border-radius: 12px; 
            font-size: 1rem; 
            font-weight: 600; 
            cursor: pointer; 
            transition: all 0.3s ease;
        }

        button:hover { transform: translateY(-2px); opacity: 0.9; }

        .btn-orange { background: var(--primary-orange); }
        .btn-outline { 
            background: transparent; 
            border: 2px solid var(--success); 
            color: var(--success); 
        }

        button:disabled { 
            background: #ccc; 
            border: none;
            cursor: not-allowed; 
            transform: none;
        }

        .status { 
            padding: 12px; 
            border-radius: 10px; 
            margin-bottom: 1.5rem; 
            text-align: center; 
            font-size: 0.9rem;
            font-weight: 500;
        }

        .success { background: #e6f4ea; color: var(--success); }
        .error { background: #fceaea; color: var(--error); }
    </style>
</head>
<body>

    <div class="container">
        <header>
            <h1>Taxi<span>DUE</span> Tracker</h1>
            <p style="font-size: 0.8rem; color: #888;">Chauffeur ID: {{ $driverId }}</p>
        </header>
        
        <div id="status-message"></div>

        <div id="booking-details" class="booking-info">
            <h3>📋 Course en cours</h3>
            <p><strong>Client:</strong> <span id="client-name">Chargement...</span></p>
            <p><strong>Contact:</strong> <span id="client-phone"></span></p>
            <p><strong>De:</strong> <span id="pickup-address"></span></p>
            <p><strong>À:</strong> <span id="dest-address"></span></p>
        </div>

        <div class="location-badge">
            <div>Lat: <span id="current-lat">-</span></div>
            <div>Lng: <span id="current-lng">-</span></div>
            <div id="last-update" style="opacity: 0.7;">--:--</div>
        </div>

        <div class="btn-grid">
            <button onclick="startTracking()" class="btn-orange">Activer mon GPS</button>
            <button onclick="startRide()" id="start-ride-btn">Démarrer la Course</button>
            <button onclick="completeRide()" id="complete-ride-btn" class="btn-outline" disabled>Terminer la Course</button>
        </div>
    </div>

    <script>
        const driverId = {{ $driverId }};
        const bookingId = {{ $bookingId }};
        let trackingInterval;
        let selectedBooking = null;

        function showMessage(message, type) {
            const statusDiv = document.getElementById('status-message');
            statusDiv.className = `status ${type}`;
            statusDiv.textContent = message;
            setTimeout(() => { statusDiv.className = ''; statusDiv.textContent = ''; }, 5000);
        }

        // Load booking details
        fetch(`/driver/${driverId}/bookings`)
            .then(res => res.json())
            .then(data => {
                selectedBooking = data.bookings.find(b => b.id == bookingId);
                if (selectedBooking) {
                    document.getElementById('client-name').textContent = selectedBooking.client_name;
                    document.getElementById('client-phone').textContent = selectedBooking.client_phone;
                    document.getElementById('pickup-address').textContent = selectedBooking.pickup_address;
                    document.getElementById('dest-address').textContent = selectedBooking.dest_address;
                    
                    if (selectedBooking.status === 'started') {
                        document.getElementById('start-ride-btn').disabled = true;
                        document.getElementById('complete-ride-btn').disabled = false;
                    }
                }
            });

        function updateLocation(lat, lng) {
            fetch('/driver/location', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ driver_id: driverId, lat: lat, lng: lng })
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById('current-lat').textContent = lat.toFixed(4);
                document.getElementById('current-lng').textContent = lng.toFixed(4);
                document.getElementById('last-update').textContent = new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
            });
        }

        function startTracking() {
            if (!navigator.geolocation) {
                showMessage('Géolocalisation non supportée', 'error');
                return;
            }
            showMessage('Localisation GPS active', 'success');
            
            navigator.geolocation.getCurrentPosition(p => updateLocation(p.coords.latitude, p.coords.longitude));

            if (trackingInterval) clearInterval(trackingInterval);
            trackingInterval = setInterval(() => {
                navigator.geolocation.getCurrentPosition(p => updateLocation(p.coords.latitude, p.coords.longitude));
            }, 5000);
        }

        function startRide() {
            if (!selectedBooking) return;
            fetch(`/driver/ride/${selectedBooking.id}/start`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(res => res.json())
            .then(data => {
                showMessage('Course en cours - Client notifié', 'success');
                document.getElementById('start-ride-btn').disabled = true;
                document.getElementById('complete-ride-btn').disabled = false;
            })
            .catch(err => showMessage('Erreur au démarrage', 'error'));
        }

        function completeRide() {
            if (!selectedBooking) return;
            fetch(`/driver/ride/${selectedBooking.id}/complete`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(res => res.json())
            .then(data => {
                showMessage('Course terminée avec succès', 'success');
                document.getElementById('complete-ride-btn').disabled = true;
                document.getElementById('start-ride-btn').disabled = true;
            });
        }

        // Auto-start GPS tracking
        setTimeout(() => startTracking(), 1000);
    </script>
</body>
</html>
