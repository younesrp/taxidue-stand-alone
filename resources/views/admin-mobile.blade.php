<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Taxi DUE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#dc2626">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Firebase SDK -->
    <script src="https://www.gstatic.com/firebasejs/9.6.1/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.6.1/firebase-messaging-compat.js"></script>
    <style>
        body {
            overscroll-behavior-y: contain;
            -webkit-user-select: none;
            user-select: none;
        }
        
        /* Dark mode styles */
        @media (prefers-color-scheme: dark) {
            body {
                background-color: #1a1a1a !important;
            }
            
            .bg-white {
                background-color: #2d2d2d !important;
            }
            
            .bg-gray-50 {
                background-color: #2d2d2d !important;
            }
            
            .text-gray-900 {
                color: #ffffff !important;
            }
            
            .text-gray-800 {
                color: #ffffff !important;
            }
            
            .text-gray-700 {
                color: #e5e5e5 !important;
            }
            
            .text-gray-600 {
                color: #d4d4d4 !important;
            }
            
            .text-gray-500 {
                color: #a3a3a3 !important;
            }
            
            .border-gray-200 {
                border-color: #404040 !important;
            }
            
            .border-gray-300 {
                border-color: #404040 !important;
            }
            
            .bg-gray-100 {
                background-color: #404040 !important;
            }
            
            /* Champs de saisie en dark mode */
            input, select, textarea {
                background-color: #404040 !important;
                color: #ffffff !important;
                border-color: #525252 !important;
            }
            
            input::placeholder, textarea::placeholder {
                color: #a3a3a3 !important;
            }
            
            /* Options des select */
            option {
                background-color: #2d2d2d !important;
                color: #ffffff !important;
            }
            
            /* Labels des checkboxes */
            label span {
                color: #ffffff !important;
            }
            
            /* Notifications */
            .notification-enter {
                background-color: #2d2d2d !important;
                border-color: #404040 !important;
            }
            
            /* Messages dans les notifications */
            .notification-enter .text-gray-900,
            .notification-enter .text-gray-500 {
                color: #ffffff !important;
            }
        }
        
        .notification-enter {
            animation: slideIn 0.3s ease-out;
        }
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        .pulse {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .reservation-card {
            transition: all 0.3s ease;
        }
        .reservation-card:active {
            transform: scale(0.98);
        }
        .new-reservation {
            animation: highlight 3s ease-in-out;
            background: linear-gradient(45deg, #fef3c7, #fde68a) !important;
        }
        @keyframes highlight {
            0% { background: #fbbf24 !important; }
            100% { background: transparent; }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header Mobile -->
    <header class="bg-gradient-to-r from-red-600 to-red-700 text-white p-4 shadow-lg sticky top-0 z-40">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <i class="fas fa-taxi text-2xl"></i>
                <div>
                    <h1 class="text-xl font-bold">Taxi DUE Admin</h1>
                    <p class="text-red-100 text-xs" id="current-time"></p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <button onclick="checkNewReservations()" class="bg-red-500 hover:bg-red-600 p-2 rounded-full transition-colors">
                    <i class="fas fa-sync-alt"></i>
                </button>
                <div class="relative">
                    <i class="fas fa-bell text-xl pulse"></i>
                    <span id="notification-count" class="absolute -top-2 -right-2 bg-yellow-400 text-red-800 text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">0</span>
                </div>
                <!-- Bouton Diagnostic -->
                <button onclick="diagnoseFCM()" class="bg-orange-500 hover:bg-orange-600 p-2 rounded-full transition-colors shadow-md">
                    <i class="fas fa-stethoscope"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Stats Cards Mobile -->
    <div class="p-4 grid grid-cols-2 gap-3">
        <div class="bg-white rounded-lg p-3 shadow-md border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Total</p>
                    <p class="text-xl font-bold text-gray-800" id="total-count">{{ $reservations->count() }}</p>
                </div>
                <i class="fas fa-list text-blue-500 text-xl"></i>
            </div>
        </div>
        <div class="bg-white rounded-lg p-3 shadow-md border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Aujourd'hui</p>
                    <p class="text-xl font-bold text-gray-800" id="today-count">{{ $reservations->where('datetime', '>=', now()->startOfDay())->where('datetime', '<=', now()->endOfDay())->count() }}</p>
                </div>
                <i class="fas fa-calendar-day text-green-500 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Filtres Mobile -->
    <div class="px-4 pb-3">
        <div class="bg-white rounded-lg p-3 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-semibold text-gray-700">Filtrer par statut</span>
                <button onclick="toggleFilters()" class="text-red-600 text-sm">
                    <i class="fas fa-filter"></i>
                </button>
            </div>
            <div id="filters" class="hidden space-y-2">
                <label class="flex items-center space-x-2 text-gray-900">
                    <input type="checkbox" class="text-red-600" checked onchange="filterReservations()">
                    <span class="text-sm">En attente</span>
                </label>
                <label class="flex items-center space-x-2 text-gray-900">
                    <input type="checkbox" class="text-red-600" checked onchange="filterReservations()">
                    <span class="text-sm">Confirmé</span>
                </label>
                <label class="flex items-center space-x-2 text-gray-900">
                    <input type="checkbox" class="text-red-600" checked onchange="filterReservations()">
                    <span class="text-sm">En cours</span>
                </label>
            </div>
        </div>
    </div>

    <!-- Liste des Réservations Mobile -->
    <main class="px-4 pb-20">
        <div id="reservations-container" class="space-y-3">
            @forelse($reservations as $reservation)
            <div class="reservation-card bg-white rounded-lg shadow-md p-4 border-l-4 border-red-500" data-status="{{ $reservation->status ?? 'En attente' }}">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center space-x-3">
                        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-full w-10 h-10 flex items-center justify-center shadow-md">
                            <span class="text-white font-bold text-sm">{{ strtoupper(substr($reservation->name, 0, 1)) }}</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">{{ $reservation->name }}</h3>
                            <a href="tel:{{ $reservation->phone }}" class="text-green-600 text-sm font-medium flex items-center">
                                <i class="fas fa-phone-alt mr-1"></i>
                                {{ $reservation->phone }}
                            </a>
                        </div>
                    </div>
                    <span class="text-xs text-gray-500">#{{ $reservation->id }}</span>
                </div>

                <div class="space-y-2 mb-3">
                    <div class="flex items-start text-sm">
                        <i class="fas fa-map-marker-alt text-green-500 mr-2 mt-0.5"></i>
                        <div>
                            <span class="font-semibold text-gray-700">De:</span>
                            <p class="text-gray-900">{{ $reservation->pickup }}</p>
                        </div>
                    </div>
                    <div class="flex items-start text-sm">
                        <i class="fas fa-flag-checkered text-red-500 mr-2 mt-0.5"></i>
                        <div>
                            <span class="font-semibold text-gray-700">À:</span>
                            <p class="text-gray-900">{{ $reservation->destination }}</p>
                        </div>
                    </div>
                    <div class="flex items-center text-sm text-gray-700">
                        <i class="fas fa-clock text-blue-500 mr-2"></i>
                        <span>{{ $reservation->datetime->format('d/m H:i') }}</span>
                    </div>
                </div>

                @if($reservation->message)
                <div class="bg-gray-50 rounded p-2 mb-3 text-sm text-gray-700">
                    <i class="fas fa-comment text-blue-500 mr-2"></i>
                    {{ Str::limit($reservation->message, 80) }}
                </div>
                @endif

                <div class="flex items-center justify-between">
                    <select class="status-select text-xs bg-gray-100 border border-gray-300 rounded px-2 py-1 text-gray-900" data-id="{{ $reservation->id }}" onchange="updateStatus(this)">
                        <option value="En attente" {{ ($reservation->status ?? 'En attente') == 'En attente' ? 'selected' : '' }}>En attente</option>
                        <option value="Confirmé" {{ ($reservation->status ?? 'En attente') == 'Confirmé' ? 'selected' : '' }}>Confirmé</option>
                        <option value="En cours" {{ ($reservation->status ?? 'En attente') == 'En cours' ? 'selected' : '' }}>En cours</option>
                        <option value="Terminé" {{ ($reservation->status ?? 'En attente') == 'Terminé' ? 'selected' : '' }}>Terminé</option>
                    </select>
                    <button onclick="deleteReservation({{ $reservation->id }})" class="text-red-600 hover:text-red-800 text-sm">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            @empty
            <div class="text-center py-12">
                <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 font-semibold">Aucune réservation</p>
                <p class="text-gray-400 text-sm">Les nouvelles réservations apparaîtront ici</p>
            </div>
            @endforelse
        </div>
    </main>

    <!-- Notification Container -->
    <div id="notification-container" class="fixed top-20 right-4 z-50 space-y-2"></div>

    <!-- Floating Action Button -->
    <div class="fixed bottom-6 right-6 z-50">
        <button onclick="scrollToTop()" class="bg-red-600 hover:bg-red-700 text-white rounded-full w-14 h-14 shadow-lg flex items-center justify-center transition-all hover:scale-110">
            <i class="fas fa-arrow-up"></i>
        </button>
    </div>

    <script>
        // Variables globales
        let lastReservationCount = {{ $reservations->count() }};
        let isBackground = false;

        // Mise à jour de l'heure
        function updateTime() {
            const now = new Date();
            document.getElementById('current-time').textContent = now.toLocaleString('fr-FR', {
                day: '2-digit',
                month: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        }
        setInterval(updateTime, 1000);
        updateTime();

        let serviceWorkerRegistration = null;
        let fcmToken = null;

        // Configuration Firebase (IMPORTANT: Remplacer par vos vraies clés si ce sont des placeholders)
        const firebaseConfig = {
            apiKey: "AIzaSyDpRW8KHj7srA0pdPlm75QVRrsJb9xtP20",
            authDomain: "taxid-a13ba.firebaseapp.com",
            projectId: "taxid-a13ba",
            storageBucket: "taxid-a13ba.firebasestorage.app",
            messagingSenderId: "607998606467",
            appId: "1:607998606467:web:10e2da6dad7e5e540befb6",
            measurementId: "G-VYWSLJHNKT"
        };
        
        firebase.initializeApp(firebaseConfig);
        const messaging = firebase.messaging();

        // Initialiser le Service Worker et FCM
        async function initializeNotifications() {
            if ('serviceWorker' in navigator) {
                try {
                    serviceWorkerRegistration = await navigator.serviceWorker.register('/sw.js');
                    console.log('Service Worker enregistré');
                    
                    if ('Notification' in window) {
                        if (Notification.permission === 'granted') {
                            await initializeFCM();
                        } else if (Notification.permission !== 'denied') {
                            const permission = await Notification.requestPermission();
                            if (permission === 'granted') await initializeFCM();
                        }
                    }
                } catch (error) {
                    console.error('Erreur Service Worker:', error);
                }
            }
        }

        async function initializeFCM() {
            try {
                const vapidKey = "BOOmgjWhZevq5MyY9yA092DUCEbhEeG0QcvuIujP8CqDfMcA48bHxwNV1MNdQ3uQbzZmlXyRq5n8GcL76yjoapo";
                fcmToken = await messaging.getToken({
                    serviceWorkerRegistration: serviceWorkerRegistration,
                    vapidKey: vapidKey
                });
                
                if (fcmToken) {
                    console.log('Token FCM obtenu');
                    await sendTokenToServer(fcmToken);
                }

                messaging.onMessage((payload) => {
                    console.log('Message reçu:', payload);
                    showDetailedNotification({
                        title: payload.notification?.title || 'Nouvelle réservation',
                        message: payload.notification?.body || 'Vous avez reçu une nouvelle demande.',
                        data: payload.data || {}
                    });
                });
            } catch (error) {
                console.error('Erreur FCM:', error);
            }
        }

        async function sendTokenToServer(token) {
            try {
                await fetch('/admin/fcm-token', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        token: token,
                        device_info: {
                            userAgent: navigator.userAgent,
                            platform: navigator.platform,
                            language: navigator.language
                        }
                    })
                });
            } catch (error) {
                console.error('Erreur envoi token:', error);
            }
        }

        // Fonction de diagnostic
        async function diagnoseFCM() {
            const isStandalone = window.matchMedia('(display-mode: standalone)').matches;
            const permission = 'Notification' in window ? Notification.permission : 'non supporté';
            const swActive = serviceWorkerRegistration?.active ? 'Oui' : 'Non';
            
            let message = `🔍 Diagnostic :\n`;
            message += `• Mode App (PWA) : ${isStandalone ? '✅ Oui' : '❌ Non'}\n`;
            message += `• Permissions : ${permission === 'granted' ? '✅' : '❌'} (${permission})\n`;
            message += `• Service Worker : ${swActive === 'Oui' ? '✅' : '❌'}\n`;
            message += `• Token FCM : ${fcmToken ? '✅ Prêt' : '❌ Absent'}\n`;
            
            if (!fcmToken && permission === 'granted') {
                message += `\nTentative de récupération du token...`;
                await initializeFCM();
            }
            
            alert(message);
        }

        // S'abonner aux notifications push
        async function subscribeToPushNotifications(registration) {
            try {
                const subscription = await registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: urlBase64ToUint8Array('BMxzFTmF3i9j9A5DhxGJ5g0Q7R8x7v8J3g2H1k9L0m3N6p7Q8r9s0t1u2v3w4x5y6z7')
                });
                
                // Envoyer l'abonnement au serveur
                await fetch('/admin/push-subscribe', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(subscription)
                });
                
                console.log('Abonnement push enregistré');
            } catch (error) {
                console.error('Erreur abonnement push:', error);
            }
        }

        // Conversion de la clé VAPID
        function urlBase64ToUint8Array(base64String) {
            const padding = '='.repeat((4 - base64String.length % 4) % 4);
            const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
            const rawData = window.atob(base64);
            const outputArray = new Uint8Array(rawData.length);
            for (let i = 0; i < rawData.length; ++i) {
                outputArray[i] = rawData.charCodeAt(i);
            }
            return outputArray;
        }

        // Vérifier les nouvelles réservations
        async function checkNewReservations() {
            try {
                const response = await fetch('/admin-mobile/check-new-reservations');
                const data = await response.json();
                
                if (data.count > lastReservationCount) {
                    const newCount = data.count - lastReservationCount;
                    lastReservationCount = data.count;
                    
                    // Afficher la notification détaillée si disponible
                    if (data.notification) {
                        showDetailedNotification(data.notification);
                    } else {
                        showNotification(`${newCount} nouvelle(s) réservation(s) !`, 'success');
                    }
                    
                    updateNotificationCount(newCount);
                    
                    // Recharger après un court délai pour voir les nouvelles réservations
                    setTimeout(() => location.reload(), 2000);
                }
            } catch (error) {
                console.error('Erreur vérification:', error);
            }
        }

        // Afficher une notification détaillée
        function showDetailedNotification(notification) {
            const container = document.getElementById('notification-container');
            const notificationEl = document.createElement('div');
            notificationEl.className = 'notification-enter bg-white rounded-lg shadow-lg p-4 border-l-4 border-green-500';
            notificationEl.innerHTML = `
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-bell text-green-500 text-xl animate-pulse"></i>
                            <div>
                                <p class="font-bold text-gray-900">${notification.title}</p>
                                <p class="text-xs text-gray-500">Il y a un instant</p>
                            </div>
                        </div>
                        <button onclick="this.closest('.notification-enter').remove()" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <div class="bg-gray-50 rounded p-3">
                        <p class="text-sm text-gray-700 mb-2">${notification.message}</p>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div>
                                <span class="font-semibold text-gray-600">Client:</span>
                                <p class="text-gray-900">${notification.data.name}</p>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-600">Téléphone:</span>
                                <p class="text-gray-900">${notification.data.phone}</p>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-600">Heure:</span>
                                <p class="text-gray-900">${notification.data.datetime}</p>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-600">ID:</span>
                                <p class="text-gray-900">#${notification.data.reservation_id}</p>
                            </div>
                        </div>
                        <div class="mt-2 pt-2 border-t border-gray-200">
                            <p class="text-xs text-gray-600">
                                <i class="fas fa-route mr-1"></i>
                                ${notification.data.pickup} → ${notification.data.destination}
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex space-x-2">
                        <button onclick="location.reload()" class="flex-1 bg-green-500 hover:bg-green-600 text-white text-xs py-2 rounded transition-colors">
                            <i class="fas fa-sync-alt mr-1"></i>
                            Actualiser
                        </button>
                        <button onclick="this.closest('.notification-enter').remove()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs py-2 rounded transition-colors">
                            <i class="fas fa-times mr-1"></i>
                            Fermer
                        </button>
                    </div>
                </div>
            `;
            
            container.appendChild(notificationEl);
            
            // Jouer un son de notification
            playNotificationSound();
            
            // Faire vibrer le téléphone si supporté
            if ('vibrate' in navigator) {
                navigator.vibrate([200, 100, 200]);
            }
            
            // Supprimer automatiquement après 10 secondes
            setTimeout(() => {
                if (notificationEl.parentNode) {
                    notificationEl.remove();
                }
            }, 10000);
        }

        // Jouer un son de notification
        function playNotificationSound() {
            try {
                // Créer un son de notification simple
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();
                
                oscillator.connect(gainNode);
                gainNode.connect(audioContext.destination);
                
                oscillator.frequency.value = 800; // Fréquence du son
                oscillator.type = 'sine';
                
                gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
                
                oscillator.start(audioContext.currentTime);
                oscillator.stop(audioContext.currentTime + 0.5);
            } catch (error) {
                console.log('Impossible de jouer le son:', error);
            }
        }

        // Afficher une notification
        function showNotification(message, type = 'info') {
            const container = document.getElementById('notification-container');
            const notification = document.createElement('div');
            notification.className = `notification-enter bg-white rounded-lg shadow-lg p-4 border-l-4 ${
                type === 'success' ? 'border-green-500' : 'border-blue-500'
            }`;
            notification.innerHTML = `
                <div class="flex items-center space-x-3">
                    <i class="fas ${type === 'success' ? 'fa-check-circle text-green-500' : 'fa-info-circle text-blue-500'} text-xl"></i>
                    <div>
                        <p class="font-semibold text-gray-900">${message}</p>
                        <p class="text-xs text-gray-500">Il y a un instant</p>
                    </div>
                </div>
            `;
            
            container.appendChild(notification);
            
            // Supprimer après 3 secondes
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        // Mettre à jour le compteur de notifications
        function updateNotificationCount(count) {
            const badge = document.getElementById('notification-count');
            badge.textContent = count;
            badge.classList.add('pulse');
            setTimeout(() => badge.classList.remove('pulse'), 2000);
        }

        // Mettre à jour le statut
        async function updateStatus(select) {
            const id = select.dataset.id;
            const status = select.value;
            
            try {
                const response = await fetch(`/admin/status/${id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ status })
                });
                
                if (response.ok) {
                    showNotification('Statut mis à jour', 'success');
                    const card = select.closest('.reservation-card');
                    card.dataset.status = status;
                }
            } catch (error) {
                console.error('Erreur mise à jour statut:', error);
            }
        }

        // Supprimer une réservation
        async function deleteReservation(id) {
            if (confirm('Supprimer cette réservation ?')) {
                try {
                    const response = await fetch(`/admin/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });
                    
                    if (response.ok) {
                        showNotification('Réservation supprimée', 'success');
                        document.querySelector(`[data-id="${id}"]`).closest('.reservation-card').remove();
                    }
                } catch (error) {
                    console.error('Erreur suppression:', error);
                }
            }
        }

        // Toggle filtres
        function toggleFilters() {
            document.getElementById('filters').classList.toggle('hidden');
        }

        // Filtrer les réservations
        function filterReservations() {
            const cards = document.querySelectorAll('.reservation-card');
            cards.forEach(card => {
                card.style.display = 'block';
            });
        }

        // Scroll en haut
        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Vérifier périodiquement les nouvelles réservations
        setInterval(checkNewReservations, 10000); // Vérifier toutes les 10 secondes
        
        // Initialiser les notifications Firebase au chargement
        document.addEventListener('DOMContentLoaded', function() {
            initializeNotifications();
        });
        
        // Vérifier aussi quand la page devient visible (quand on revient sur l'app)
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                checkNewReservations();
            }
        });
        
        // Vérifier quand l'app redevient active (mobile)
        window.addEventListener('focus', checkNewReservations);

        // Empêcher le zoom sur mobile
        document.addEventListener('touchstart', (e) => {
            if (e.touches.length > 1) {
                e.preventDefault();
            }
        });

        let lastTouchEnd = 0;
        document.addEventListener('touchend', (e) => {
            const now = Date.now();
            if (now - lastTouchEnd <= 300) {
                e.preventDefault();
            }
            lastTouchEnd = now;
        });
    </script>
</body>
</html>
