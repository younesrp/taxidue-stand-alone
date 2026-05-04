<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Driver Tracker - Taxi DUE</title>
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
            margin: 40px auto; 
            background: var(--white); 
            border-radius: 20px; 
            padding: 2.5rem; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.08); 
        }

        header {
            text-align: center;
            margin-bottom: 2rem;
        }

        h1 { 
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark-black);
            letter-spacing: -1px;
        }

        h1 span { color: var(--primary-orange); }

        .form-group { margin-bottom: 1.2rem; }

        label { 
            display: block; 
            font-weight: 600; 
            margin-bottom: 0.6rem; 
            font-size: 0.9rem;
            color: #555;
        }

        input, select { 
            width: 100%; 
            padding: 12px 15px; 
            border: 2px solid #eee; 
            border-radius: 12px; 
            font-size: 1rem; 
            transition: all 0.3s ease;
            outline: none;
            background: #fafafa;
        }

        input:focus, select:focus { 
            border-color: var(--primary-orange); 
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(255, 140, 0, 0.1);
        }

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
            border: 2px solid var(--dark-black); 
            color: var(--dark-black); 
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
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .success { background: #e6f4ea; color: var(--success); }
        .error { background: #fceaea; color: var(--error); }

        .booking-info { 
            background: #fff9f2; 
            border: 1px solid rgba(255, 140, 0, 0.2);
            padding: 1.5rem; 
            border-radius: 15px; 
            margin: 1.5rem 0; 
        }

        .booking-info h3 { font-size: 1.1rem; margin-bottom: 1rem; border-bottom: 1px solid #ffe0b3; padding-bottom: 5px; }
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

        .hidden { display: none; }
    </style>
</head>
<body>

    <div class="container">
        <header>
            <h1>Taxi<span>DUE</span> Tracker</h1>
            <p style="font-size: 0.8rem; color: #888;">Espace Chauffeur Professionnel</p>
        </header>
        
        <div id="status-message"></div>
        
        <div class="form-group">
            <label>ID Chauffeur</label>
            <input type="number" id="driver-id" placeholder="Ex: 1024" required>
        </div>

        <button onclick="loadBookings()" class="btn-outline">Charger les Réservations</button>

        <div class="form-group" style="margin-top: 1.5rem;">
            <label>Réservation Active</label>
            <select id="booking-select">
                <option value="">-- Sélectionner une course --</option>
            </select>
        </div>

        <div id="booking-details" class="booking-info hidden">
            <h3>📋 Détails du trajet</h3>
            <p><strong>Client:</strong> <span id="client-name"></span></p>
            <p><strong>Contact:</strong> <span id="client-phone"></span></p>
            <p><strong>De:</strong> <span id="pickup-address"></span></p>
            <p><strong>À:</strong> <span id="dest-address"></span></p>
            <div style="display: flex; justify-content: space-between; margin-top: 10px; border-top: 1px dashed #ccc; pt: 10px;">
                <p><strong>Distance:</strong> <span id="distance"></span> km</p>
                <p><strong>Prix:</strong> <span id="price" style="color: var(--success); font-weight: bold;"></span> €</p>
            </div>
        </div>

        <div class="location-badge">
            <div>Lat: <span id="current-lat">-</span></div>
            <div>Lng: <span id="current-lng">-</span></div>
            <div id="last-update" style="opacity: 0.7;">--:--</div>
        </div>

        <div class="btn-grid">
            <button onclick="startTracking()" class="btn-orange">Activer mon GPS</button>
            <button onclick="startRide()" id="start-ride-btn" disabled>Démarrer la Course</button>
            <button onclick="completeRide()" id="complete-ride-btn" class="btn-outline" disabled style="border-color: var(--success); color: var(--success);">Terminer la Course</button>
        </div>
    </div>

    <script>
        // ... (نفس منطق JavaScript الخاص بك دون تغيير لضمان عمل الوظائف)
        let trackingInterval;
        let driverId;
        let selectedBooking = null;

        function showMessage(message, type) {
            const statusDiv = document.getElementById('status-message');
            statusDiv.className = `status ${type}`;
            statusDiv.textContent = message;
            setTimeout(() => { statusDiv.className = ''; statusDiv.textContent = ''; }, 5000);
        }

        function loadBookings() {
            driverId = document.getElementById('driver-id').value;
            if (!driverId) {
                showMessage('Veuillez entrer votre ID chauffeur', 'error');
                return;
            }

            fetch(`/driver/${driverId}/bookings`)
                .then(res => res.json())
                .then(data => {
                    const select = document.getElementById('booking-select');
                    select.innerHTML = '<option value="">-- Sélectionner une course --</option>';
                    
                    data.bookings.forEach(booking => {
                        const option = document.createElement('option');
                        option.value = booking.id;
                        option.textContent = `Course #${booking.id} - ${booking.client_name}`;
                        option.dataset.booking = JSON.stringify(booking);
                        select.appendChild(option);
                    });
                    
                    showMessage(`${data.bookings.length} course(s) disponible(s)`, 'success');
                })
                .catch(err => showMessage('Erreur de chargement', 'error'));
        }

        document.getElementById('booking-select').addEventListener('change', function(e) {
            const option = e.target.selectedOptions[0];
            if (option.value) {
                selectedBooking = JSON.parse(option.dataset.booking);
                document.getElementById('booking-details').classList.remove('hidden');
                document.getElementById('client-name').textContent = selectedBooking.client_name;
                document.getElementById('client-phone').textContent = selectedBooking.client_phone;
                document.getElementById('pickup-address').textContent = selectedBooking.pickup_address;
                document.getElementById('dest-address').textContent = selectedBooking.dest_address;
                document.getElementById('distance').textContent = selectedBooking.distance_km;
                document.getElementById('price').textContent = selectedBooking.price;
                document.getElementById('start-ride-btn').disabled = false;
            } else {
                selectedBooking = null;
                document.getElementById('booking-details').classList.add('hidden');
                document.getElementById('start-ride-btn').disabled = true;
            }
        });

        function updateLocation(lat, lng) {
            driverId = document.getElementById('driver-id').value;
            if (!driverId) return;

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
            })
            .catch(err => console.error('Tracking error'));
        }

        function startTracking() {
            if (!navigator.geolocation) {
                showMessage('Géolocalisation non supportée', 'error');
                return;
            }
            driverId = document.getElementById('driver-id').value;
            if (!driverId) {
                showMessage('Veuillez entrer votre ID chauffeur', 'error');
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
                
                // Afficher le lien de tracking
                const linkDiv = document.createElement('div');
                linkDiv.style.cssText = 'margin-top: 15px; padding: 15px; background: #e8f5e9; border-radius: 10px; border: 2px solid var(--success);';
                linkDiv.innerHTML = `<strong style="color: var(--success);">Lien de suivi:</strong><br><a href="${data.tracking_url}" target="_blank" style="color: var(--primary-orange); word-break: break-all; font-size: 0.85rem;">${data.tracking_url}</a>`;
                document.getElementById('booking-details').appendChild(linkDiv);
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
                selectedBooking = null;
                document.getElementById('booking-select').value = '';
                document.getElementById('booking-details').classList.add('hidden');
            });
        }
    </script>
</body>
</html>