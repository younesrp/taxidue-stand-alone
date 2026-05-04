@extends('layouts.app')

@section('title', 'Suivi de Course')

@section('content')
<div style="min-height: 100vh; background: #f8f9fa; padding: 2rem 0;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 1rem;">
        <h1 style="text-align: center; color: #DC143C; font-size: 2.5rem; margin-bottom: 2rem;">
            Suivi de votre Course
        </h1>

        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); padding: 2rem; margin-bottom: 2rem;">
            
            <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem;">
                <h3 style="margin: 0 0 1rem 0; color: #333;">Informations de la course</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <strong>Client:</strong> {{ $booking->client_name }}<br>
                        <strong>Téléphone:</strong> {{ $booking->client_phone }}<br>
                        <strong>Distance:</strong> {{ $booking->distance_km }} km<br>
                        <strong>Prix:</strong> {{ $booking->price }} €
                    </div>
                    <div>
                        <strong>Statut:</strong> 
                        <span id="status-badge" style="padding: 0.25rem 0.75rem; border-radius: 20px; font-weight: bold; 
                            @if($booking->status == 'pending') background: #ffc107; color: #000;
                            @elseif($booking->status == 'started') background: #28a745; color: #fff;
                            @elseif($booking->status == 'completed') background: #6c757d; color: #fff;
                            @endif">
                            {{ ucfirst($booking->status) }}
                        </span><br>
                        @if($booking->driver)
                            <strong>Chauffeur:</strong> {{ $booking->driver->name }}<br>
                            <strong>Téléphone:</strong> {{ $booking->driver->phone }}
                        @else
                            <em>En attente d'un chauffeur...</em>
                        @endif
                    </div>
                </div>
            </div>

            <div id="map" style="height: 500px; border-radius: 8px; margin-bottom: 1rem;"></div>
            
            <div style="text-align: center; color: #666; font-size: 0.9rem;">
                <i class="fas fa-sync-alt"></i> Mise à jour automatique toutes les 5 secondes
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
let map, pickupMarker, destMarker, driverMarker, routeLine;

const bookingData = {
    id: {{ $booking->id }},
    pickup_lat: {{ $booking->pickup_lat }},
    pickup_lng: {{ $booking->pickup_lng }},
    dest_lat: {{ $booking->dest_lat }},
    dest_lng: {{ $booking->dest_lng }},
    @if($booking->driver)
    driver_lat: {{ $booking->driver->current_lat ?? 'null' }},
    driver_lng: {{ $booking->driver->current_lng ?? 'null' }}
    @endif
};

map = L.map('map').setView([bookingData.pickup_lat, bookingData.pickup_lng], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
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

const driverIcon = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    shadowSize: [41, 41]
});

// Add pickup and destination markers
pickupMarker = L.marker([bookingData.pickup_lat, bookingData.pickup_lng], {icon: pickupIcon})
    .addTo(map).bindPopup('Départ');

destMarker = L.marker([bookingData.dest_lat, bookingData.dest_lng], {icon: destIcon})
    .addTo(map).bindPopup('Destination');

// Draw route
fetch(`http://router.project-osrm.org/route/v1/driving/${bookingData.pickup_lng},${bookingData.pickup_lat};${bookingData.dest_lng},${bookingData.dest_lat}?overview=full&geometries=geojson`)
    .then(res => res.json())
    .then(data => {
        if (data.routes && data.routes[0]) {
            const coords = data.routes[0].geometry.coordinates.map(c => [c[1], c[0]]);
            routeLine = L.polyline(coords, {color: '#DC143C', weight: 4, opacity: 0.5}).addTo(map);
            map.fitBounds(routeLine.getBounds(), {padding: [50, 50]});
        }
    });

// Update driver location every 5 seconds
function updateDriverLocation() {
    fetch(`/booking/{{ $booking->id }}/driver-location`)
        .then(res => res.json())
        .then(data => {
            if (data.lat && data.lng) {
                if (driverMarker) {
                    driverMarker.setLatLng([data.lat, data.lng]);
                } else {
                    driverMarker = L.marker([data.lat, data.lng], {icon: driverIcon})
                        .addTo(map).bindPopup('Chauffeur').openPopup();
                }
            }
        })
        .catch(err => console.log('Driver not assigned yet'));
}

@if($booking->driver)
    updateDriverLocation();
    setInterval(updateDriverLocation, 5000);
@endif
</script>
@endsection
