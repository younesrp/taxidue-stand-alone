<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - Réservations Taxi DUE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Firebase SDK -->
    <script src="https://www.gstatic.com/firebasejs/9.6.1/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.6.1/firebase-messaging-compat.js"></script>
</head>
<body class="bg-gray-50">
    <script>
        // Variables globales
        let lastReservationCount = {{ $reservations->count() }};
        let refreshInterval;
        let notificationSound = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIG2m98OScTgwOUarm7blmGgU7k9n1unEiBC13yO/eizEIHWq+8+OWT');
        let serviceWorkerRegistration = null;
        let fcmToken = null;
        
        // Configuration Firebase (remplacer avec vos vraies clés)
        const firebaseConfig = {
            apiKey: "AIzaSyDpRW8KHj7srA0pdPlm75QVRrsJb9xtP20",
            authDomain: "taxid-a13ba.firebaseapp.com",
            projectId: "taxid-a13ba",
            storageBucket: "taxid-a13ba.firebasestorage.app",
            messagingSenderId: "607998606467",
            appId: "1:607998606467:web:10e2da6dad7e5e540befb6",
            measurementId: "G-VYWSLJHNKT"
        };
        
        // Initialiser Firebase
        firebase.initializeApp(firebaseConfig);
        const messaging = firebase.messaging();
        
        // Initialiser le Service Worker
        async function initializeServiceWorker() {
            console.log('🔍 Début initialisation Service Worker...');
            
            if ('serviceWorker' in navigator) {
                try {
                    console.log('✅ Service Worker supporté');
                    serviceWorkerRegistration = await navigator.serviceWorker.register('/sw.js');
                    console.log('✅ Service Worker enregistré avec succès:', serviceWorkerRegistration);
                    
                    // Vérifier l'état du Service Worker
                    const swState = serviceWorkerRegistration.active ? 'active' : 'installing';
                    console.log('📊 Service Worker state:', swState);
                    
                    // Demander la permission pour les notifications
                    if ('Notification' in window) {
                        console.log('✅ Notifications supportées');
                        console.log('📊 Permission actuelle:', Notification.permission);
                        
                        if (Notification.permission === 'default') {
                            console.log('🔔 Demande de permission...');
                            const permission = await Notification.requestPermission();
                            console.log('📊 Permission obtenue:', permission);
                            
                            if (permission === 'granted') {
                                console.log('✅ Permission accordée, initialisation FCM...');
                                await initializeFCM();
                            } else {
                                console.log('❌ Permission refusée');
                            }
                        } else if (Notification.permission === 'granted') {
                            console.log('✅ Permission déjà accordée, initialisation FCM...');
                            await initializeFCM();
                        } else {
                            console.log('❌ Permission déjà refusée');
                        }
                    } else {
                        console.log('❌ Notifications non supportées');
                    }
                } catch (error) {
                    console.error('❌ Erreur Service Worker:', error);
                }
            } else {
                console.log('❌ Service Worker non supporté');
            }
        }
        
        // Initialiser Firebase Cloud Messaging
        async function initializeFCM() {
            console.log('🔍 Début initialisation FCM...');
            
            try {
                console.log('📊 Firebase initialisé:', !!firebase);
                console.log('📊 Messaging disponible:', !!messaging);
                
                // Vérifier la clé VAPID
                const vapidKey = "BOOmgjWhZevq5MyY9yA092DUCEbhEeG0QcvuIujP8CqDfMcA48bHxwNV1MNdQ3uQbzZmlXyRq5n8GcL76yjoapo";
                console.log('📊 Clé VAPID configurée:', !!vapidKey);
                
                // Obtenir le token FCM
                console.log('🔔 Demande du token FCM...');
                fcmToken = await messaging.getToken({
                    vapidKey: vapidKey
                });
                
                console.log('✅ Token FCM obtenu:', fcmToken ? fcmToken.substring(0, 20) + '...' : 'null');
                console.log('📊 Longueur du token:', fcmToken ? fcmToken.length : 0);
                
                if (!fcmToken) {
                    console.error('❌ Token FCM null ou vide');
                    return;
                }
                
                // Envoyer le token au serveur pour l'enregistrer
                console.log('📤 Envoi du token au serveur...');
                await sendTokenToServer(fcmToken);
                
                // Écouter les messages en premier plan
                console.log('👂 Configuration des écouteurs de messages...');
                messaging.onMessage(function(payload) {
                    console.log('📨 Message reçu en premier plan:', payload);
                    
                    const notificationTitle = payload.notification?.title || '🚕 Taxi DUE - Nouvelle Réservation';
                    const notificationOptions = {
                        body: payload.notification?.body || 'Nouvelle réservation reçue',
                        icon: '/image/image2.png',
                        badge: '/image/image2.png',
                        vibrate: [200, 100, 200],
                        tag: 'taxi-reservation',
                        renotify: true,
                        requireInteraction: true
                    };
                    
                    console.log('🔔 Affichage notification premier plan...');
                    
                    // Afficher la notification en premier plan
                    if (serviceWorkerRegistration) {
                        serviceWorkerRegistration.showNotification(notificationTitle, notificationOptions);
                        console.log('✅ Notification premier plan affichée');
                    } else {
                        console.log('❌ Service Worker non disponible pour notification premier plan');
                    }
                    
                    // Jouer le son
                    playNotificationSound();
                    
                    // Rafraîchir les données
                    refreshData();
                });
                
                // Écouter les changements de token
                messaging.onTokenRefresh(async function() {
                    console.log('🔄 Rafraîchissement du token...');
                    try {
                        const newToken = await messaging.getToken();
                        console.log('✅ Nouveau token FCM:', newToken ? newToken.substring(0, 20) + '...' : 'null');
                        fcmToken = newToken;
                        await sendTokenToServer(newToken);
                    } catch (error) {
                        console.error('❌ Erreur rafraîchissement token:', error);
                    }
                });
                
                console.log('✅ Initialisation FCM terminée avec succès');
                
            } catch (error) {
                console.error('❌ Erreur initialisation FCM:', error);
                console.error('📊 Détails erreur:', error.message, error.code, error.stack);
            }
        }
        
        // Envoyer le token FCM au serveur
        async function sendTokenToServer(token) {
            console.log('📤 Début envoi token au serveur...');
            console.log('📊 Token à envoyer:', token ? token.substring(0, 20) + '...' : 'null');
            
            try {
                const deviceInfo = {
                    userAgent: navigator.userAgent,
                    platform: navigator.platform,
                    language: navigator.language
                };
                
                console.log('📊 Device info:', {
                    userAgent: deviceInfo.userAgent.substring(0, 50) + '...',
                    platform: deviceInfo.platform,
                    language: deviceInfo.language
                });
                
                const response = await fetch('/admin/fcm-token', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        token: token,
                        device_info: deviceInfo
                    })
                });
                
                console.log('📊 Statut réponse:', response.status);
                console.log('📊 Headers réponse:', Object.fromEntries(response.headers.entries()));
                
                if (response.ok) {
                    const responseData = await response.json();
                    console.log('✅ Token FCM enregistré avec succès:', responseData);
                    console.log('✅ Réponse serveur:', responseData);
                } else {
                    const errorData = await response.text();
                    console.error('❌ Erreur enregistrement token FCM');
                    console.error('📊 Statut:', response.status);
                    console.error('📊 Réponse:', errorData);
                }
            } catch (error) {
                console.error('❌ Erreur envoi token au serveur:', error);
                console.error('📊 Détails erreur:', error.message, error.code, error.stack);
            }
        }
        
        // Fonction pour afficher une notification (compatible mobile et desktop)
        async function showNotification(message, type = 'info') {
            // Utiliser le Service Worker si disponible (mobile)
            if (serviceWorkerRegistration && 'showNotification' in serviceWorkerRegistration) {
                try {
                    await serviceWorkerRegistration.showNotification('🚕 Taxi DUE - ' + (type === 'success' ? 'Nouvelle Réservation' : 'Information'), {
                        body: message,
                        icon: '/image/image2.png',
                        badge: '/image/image2.png',
                        vibrate: [200, 100, 200],
                        tag: 'taxi-' + type,
                        renotify: true,
                        requireInteraction: true,
                        actions: [
                            {
                                action: 'open',
                                title: 'Voir',
                                icon: '/image/image2.png'
                            }
                        ]
                    });
                    
                    // Jouer le son
                    playNotificationSound();
                    return;
                } catch (error) {
                    console.log('Service Worker notification failed, fallback to browser notification');
                }
            }
            
            // Fallback : notification navigateur classique
            if ('Notification' in window && Notification.permission === 'granted') {
                const notification = new Notification('🚕 Taxi DUE - ' + (type === 'success' ? 'Nouvelle Réservation' : 'Information'), {
                    body: message,
                    icon: '/image/image2.png',
                    badge: '/image/image2.png',
                    tag: 'taxi-' + type,
                    renotify: true,
                    requireInteraction: true
                });
                
                // Jouer le son
                playNotificationSound();
                
                // Auto-fermeture
                setTimeout(() => {
                    notification.close();
                }, 5000);
                
                // Action au clic
                notification.onclick = function() {
                    window.focus();
                    notification.close();
                };
                
                return;
            }
            
            // Dernier fallback : notification visuelle dans la page
            showPageNotification(message, type);
        }
        
        // Fonction pour jouer le son de notification
        function playNotificationSound() {
            try {
                notificationSound.play().catch(e => console.log('Audio play failed:', e));
            } catch (e) {
                console.log('Audio not supported');
            }
        }
        
        // Notification visuelle dans la page (fallback)
        function showPageNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg transform transition-all duration-300 translate-x-full z-50 max-w-sm`;
            
            const colors = {
                'success': 'bg-green-500 text-white',
                'error': 'bg-red-500 text-white',
                'warning': 'bg-yellow-500 text-white',
                'info': 'bg-blue-500 text-white'
            };
            
            const icons = {
                'success': 'fa-check-circle',
                'error': 'fa-exclamation-circle',
                'warning': 'fa-exclamation-triangle',
                'info': 'fa-info-circle'
            };
            
            notification.className += ` ${colors[type]}`;
            notification.innerHTML = `
                <div class="flex items-start">
                    <i class="fas ${icons[type]} mr-3 text-xl mt-1"></i>
                    <div class="flex-1">
                        <div class="font-semibold">Taxi DUE</div>
                        <div class="text-sm mt-1">${message}</div>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-3 text-white hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Animation d'entrée
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
                notification.classList.add('translate-x-0');
            }, 100);
            
            // Jouer le son
            playNotificationSound();
            
            // Auto-suppression
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    if (notification.parentElement) {
                        document.body.removeChild(notification);
                    }
                }, 300);
            }, 8000);
        }
        
        // Fonction pour télécharger l'application
        function downloadApp() {
            showNotification('Préparation du téléchargement de l\'application...', 'info');
            
            setTimeout(() => {
                const isMobile = /Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
                
                if (isMobile) {
                    const isAndroid = /Android/i.test(navigator.userAgent);
                    const isIOS = /iPhone|iPad|iPod/i.test(navigator.userAgent);
                    
                    if (isAndroid) {
                        window.open('https://play.google.com/store/apps/details?id=com.taxidue.app', '_blank');
                        showNotification('Redirection vers Google Play Store...', 'success');
                    } else if (isIOS) {
                        window.open('https://apps.apple.com/app/taxidue/id123456789', '_blank');
                        showNotification('Redirection vers App Store...', 'success');
                    }
                } else {
                    const link = document.createElement('a');
                    link.href = '/app/taxidue-app.apk';
                    link.download = 'taxidue-app.apk';
                    link.target = '_blank';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    showNotification('Téléchargement de l\'application Taxidue...', 'success');
                }
            }, 1000);
        }
        
        // Fonction pour tester les notifications FCM
        async function testFCMNotification() {
            try {
                showNotification('Envoi d\'une notification de test...', 'info');
                
                const response = await fetch('/admin/fcm/test', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showNotification('Notification de test envoyée avec succès!', 'success');
                } else {
                    showNotification('Échec de l\'envoi de la notification de test', 'error');
                }
            } catch (error) {
                console.error('Erreur test notification:', error);
                showNotification('Erreur lors du test de notification', 'error');
            }
        }
        
        // Fonction de diagnostic FCM complet
        async function diagnoseFCM() {
            console.log('🔍 Début diagnostic FCM complet...');
            
            const diagnostic = {
                timestamp: new Date().toISOString(),
                userAgent: navigator.userAgent,
                platform: navigator.platform,
                language: navigator.language,
                url: window.location.href,
                isSecure: window.isSecureContext,
                isStandalone: window.matchMedia('(display-mode: standalone)').matches
            };
            
            console.log('📊 Informations base:', diagnostic);
            
            // Vérifier Service Worker
            diagnostic.serviceWorker = {
                supported: 'serviceWorker' in navigator,
                registration: !!serviceWorkerRegistration,
                state: serviceWorkerRegistration?.active ? 'active' : 'inactive'
            };
            
            console.log('📊 Service Worker:', diagnostic.serviceWorker);
            
            // Vérifier Notifications
            diagnostic.notifications = {
                supported: 'Notification' in window,
                permission: Notification.permission,
                permissionGranted: Notification.permission === 'granted'
            };
            
            console.log('📊 Notifications:', diagnostic.notifications);
            
            // Vérifier Firebase
            diagnostic.firebase = {
                initialized: !!window.firebase,
                messagingAvailable: !!messaging,
                token: fcmToken ? fcmToken.substring(0, 20) + '...' : null,
                tokenLength: fcmToken ? fcmToken.length : 0
            };
            
            console.log('📊 Firebase:', diagnostic.firebase);
            
            // Vérifier les tokens enregistrés
            try {
                const response = await fetch('/admin/fcm-tokens', {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                if (response.ok) {
                    const tokens = await response.json();
                    diagnostic.serverTokens = {
                        count: tokens.length,
                        tokens: tokens.map(t => ({
                            id: t.id,
                            token: t.token.substring(0, 20) + '...',
                            platform: t.platform,
                            userAgent: t.userAgent.substring(0, 50) + '...',
                            isActive: t.is_active,
                            createdAt: t.created_at
                        }))
                    };
                } else {
                    diagnostic.serverTokens = { error: 'Failed to fetch tokens' };
                }
            } catch (error) {
                diagnostic.serverTokens = { error: error.message };
            }
            
            console.log('📊 Tokens serveur:', diagnostic.serverTokens);
            
            // Afficher le diagnostic
            console.log('🔍 DIAGNOSTIC FCM COMPLET:', diagnostic);
            
            // Créer une notification avec le diagnostic
            const diagnosticMessage = `
                🔍 Diagnostic FCM:
                • Service Worker: ${diagnostic.serviceWorker.supported ? '✅' : '❌'}
                • Notifications: ${diagnostic.notifications.permissionGranted ? '✅' : '❌'}
                • Token FCM: ${diagnostic.firebase.token ? '✅' : '❌'}
                • Tokens serveur: ${diagnostic.serverTokens.count || 0}
                • Mode standalone: ${diagnostic.isStandalone ? '✅' : '❌'}
            `;
            
            showNotification(diagnosticMessage, 'info');
            
            // Afficher dans la console pour analyse détaillée
            console.table(diagnostic);
        }
        
        // Fonction pour rafraîchir les données
        async function refreshData() {
            console.log('🔄 Début rafraîchissement des données...');
            
            try {
                const response = await fetch(window.location.href, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Cache-Control': 'no-cache',
                        'Pragma': 'no-cache'
                    },
                    cache: 'no-store'
                });
                
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                
                const html = await response.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                
                // Extraire le nouveau nombre de réservations
                const newReservationRows = doc.querySelectorAll('tbody tr');
                const newReservationCount = newReservationRows.length;
                
                console.log('📊 Ancien nombre de réservations:', lastReservationCount);
                console.log('📊 Nouveau nombre de réservations:', newReservationCount);
                
                // Vérifier s'il y a de nouvelles réservations
                if (newReservationCount > lastReservationCount) {
                    const difference = newReservationCount - lastReservationCount;
                    console.log('✨ Nouvelles réservations détectées:', difference);
                    
                    showNotification(
                        `${difference} nouvelle${difference > 1 ? 's' : ''} réservation${difference > 1 ? 's' : ''} reçue${difference > 1 ? 's' : ''}!`,
                        'success'
                    );
                    
                    // Envoyer notification FCM si disponible
                    if (fcmToken) {
                        console.log('📤 Envoi notification FCM pour nouvelles réservations...');
                        try {
                            await fetch('/admin/check-new-reservations', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                },
                                body: JSON.stringify({
                                    last_check: new Date(Date.now() - 10000).toISOString() // 10 secondes en arrière
                                })
                            });
                        } catch (error) {
                            console.error('Erreur notification FCM:', error);
                        }
                    }
                    
                    lastReservationCount = newReservationCount;
                }
                
                // Mettre à jour le tableau si nécessaire
                const currentTableBody = document.querySelector('tbody');
                const newTableBody = doc.querySelector('tbody');
                
                if (newTableBody && currentTableBody) {
                    // Comparer le HTML pour voir s'il y a des changements
                    if (newTableBody.innerHTML !== currentTableBody.innerHTML) {
                        console.log('🔄 Mise à jour du tableau...');
                        currentTableBody.innerHTML = newTableBody.innerHTML;
                        
                        // Mettre à jour le compteur
                        const counterElement = document.querySelector('.font-semibold');
                        if (counterElement) {
                            counterElement.textContent = newReservationCount;
                        }
                        
                        // Mettre à jour les cartes de statistiques
                        this.updateStatsCards(doc);
                    }
                }
                
                // Mettre à jour l'indicateur de rafraîchissement
                const refreshIndicator = document.getElementById('refresh-indicator');
                if (refreshIndicator) {
                    refreshIndicator.classList.add('opacity-100');
                    setTimeout(() => {
                        refreshIndicator.classList.remove('opacity-100');
                    }, 500);
                }
                
                console.log('✅ Rafraîchissement terminé');
                
            } catch (error) {
                console.error('❌ Erreur rafraîchissement données:', error);
                showNotification('Erreur lors du rafraîchissement des données', 'error');
            }
        }
        
        // Fonction de refresh manuel
        async function manualRefresh() {
            console.log('🔄 Refresh manuel déclenché...');
            
            // Animation du bouton
            const button = event.target.closest('button');
            const icon = button.querySelector('i');
            icon.classList.add('fa-spin');
            
            try {
                await refreshData();
                showNotification('Données rafraîchies manuellement', 'success');
            } catch (error) {
                showNotification('Erreur lors du refresh manuel', 'error');
            } finally {
                setTimeout(() => {
                    icon.classList.remove('fa-spin');
                }, 1000);
            }
        }
        
        // Mettre à jour les cartes de statistiques
        function updateStatsCards(doc) {
            try {
                const statsCards = doc.querySelectorAll('.text-3xl');
                const currentCards = document.querySelectorAll('.text-3xl');
                
                statsCards.forEach((card, index) => {
                    if (currentCards[index] && card.textContent !== currentCards[index].textContent) {
                        currentCards[index].textContent = card.textContent;
                        // Animation de mise à jour
                        currentCards[index].classList.add('bg-green-100');
                        setTimeout(() => {
                            currentCards[index].classList.remove('bg-green-100');
                        }, 1000);
                    }
                });
            } catch (error) {
                console.error('Erreur mise à jour stats:', error);
            }
        }
        
        // Démarrer l'auto-refresh
        function startAutoRefresh() {
            refreshInterval = setInterval(refreshData, 10000); // 10 secondes
            console.log('Auto-refresh démarré (toutes les 10 secondes)');
        }
        
        // Arrêter l'auto-refresh
        function stopAutoRefresh() {
            if (refreshInterval) {
                clearInterval(refreshInterval);
                console.log('Auto-refresh arrêté');
            }
        }
        
        // Mettre à jour l'heure en temps réel
        function updateTime() {
            const now = new Date();
            const day = String(now.getDate()).padStart(2, '0');
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const year = now.getFullYear();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            
            const timeString = `${day}/${month}/${year} ${hours}:${minutes}:${seconds}`;
            document.getElementById('time-display').textContent = timeString;
        }
        
        // Démarrer l'auto-refresh
        function startAutoRefresh() {
            refreshInterval = setInterval(refreshData, 10000); // 10 secondes
            console.log('Auto-refresh démarré (toutes les 10 secondes)');
        }
        
        // Arrêter l'auto-refresh
        function stopAutoRefresh() {
            if (refreshInterval) {
                clearInterval(refreshInterval);
                console.log('Auto-refresh arrêté');
            }
        }
        
        // Initialisation au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🚀 Début initialisation page admin...');
            
            // Initialiser le Service Worker en premier
            initializeServiceWorker().then(() => {
                console.log('✅ Service Worker initialisé');
            }).catch(error => {
                console.error('❌ Erreur Service Worker:', error);
            });
            
            // Démarrer l'auto-refresh immédiatement
            console.log('🔄 Démarrage auto-refresh...');
            startAutoRefresh();
            
            // Premier rafraîchissement manuel après 2 secondes
            setTimeout(() => {
                console.log('🔄 Premier rafraîchissement initial...');
                refreshData();
            }, 2000);
            
            // Ajouter un indicateur de rafraîchissement
            const header = document.querySelector('header .flex');
            if (header) {
                const refreshIndicator = document.createElement('div');
                refreshIndicator.id = 'refresh-indicator';
                refreshIndicator.className = 'flex items-center text-white text-sm opacity-50 transition-opacity duration-300';
                refreshIndicator.innerHTML = `
                    <i class="fas fa-sync-alt mr-2"></i>
                    Auto-refresh: 10s
                `;
                header.appendChild(refreshIndicator);
                console.log('✅ Indicateur de refresh ajouté');
            }
            
            // Gérer la visibilité de la page
            document.addEventListener('visibilitychange', function() {
                if (document.hidden) {
                    console.log('📱 Page cachée - Pause auto-refresh');
                    stopAutoRefresh();
                } else {
                    console.log('📱 Page visible - Reprise auto-refresh');
                    startAutoRefresh();
                    refreshData(); // Rafraîchir immédiatement au retour
                }
            });
            
            // Gérer le focus/blur de la fenêtre
            window.addEventListener('focus', function() {
                console.log('🖥️ Fenêtre focusé - Rafraîchissement');
                refreshData();
            });
            
            window.addEventListener('blur', function() {
                console.log('🖥️ Fenêtre perdue focus');
            });
            
            // Mettre à jour l'heure
            setInterval(updateTime, 1000);
            updateTime();
            
            console.log('✅ Initialisation page admin terminée');
        });
    </script>
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-gradient-to-r from-red-600 to-red-800 shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white flex items-center">
                            <i class="fas fa-taxi mr-3"></i>
                            Taxi DUE - Administration
                        </h1>
                        <p class="text-red-100 mt-1">Gestion des réservations</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <!-- Bouton Télécharger l'app -->
                        <a href="#" onclick="downloadApp()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors duration-200 shadow-lg">
                            <i class="fas fa-download mr-2"></i>
                            <span class="hidden sm:inline">Télécharger l'app</span>
                            <span class="sm:hidden">App</span>
                        </a>
                        
                        <!-- Bouton Test Notification -->
                        <button onclick="testFCMNotification()" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors duration-200 shadow-lg">
                            <i class="fas fa-bell mr-2"></i>
                            <span class="hidden sm:inline">Test Notif</span>
                            <span class="sm:hidden">Test</span>
                        </button>
                        
                        <!-- Bouton Diagnostic FCM -->
                        <button onclick="diagnoseFCM()" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors duration-200 shadow-lg">
                            <i class="fas fa-stethoscope mr-2"></i>
                            <span class="hidden sm:inline">Diagnostic</span>
                            <span class="sm:hidden">Diag</span>
                        </button>
                        
                        <!-- Bouton Refresh Manuel -->
                        <button onclick="manualRefresh()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors duration-200 shadow-lg">
                            <i class="fas fa-sync-alt mr-2"></i>
                            <span class="hidden sm:inline">Refresh</span>
                            <span class="sm:hidden">↻</span>
                        </button>
                        
                        <!-- Bouton Déconnexion -->
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-700 hover:bg-red-800 text-white px-4 py-2 rounded-lg flex items-center transition-colors duration-200 shadow-lg">
                                <i class="fas fa-sign-out-alt mr-2"></i>
                                <span class="hidden sm:inline">Déconnexion</span>
                                <span class="sm:hidden">Logout</span>
                            </button>
                        </form>
                        
                        <!-- Heure actuelle -->
                        <div class="text-white text-sm" id="current-time">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span id="time-display">{{ now()->format('d/m/Y H:i:s') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium uppercase">Total</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $reservations->count() }}</p>
                        </div>
                        <div class="bg-blue-100 rounded-full p-4">
                            <i class="fas fa-list text-blue-600 text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium uppercase">Aujourd'hui</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $reservations->where('datetime', '>=', now()->startOfDay())->where('datetime', '<=', now()->endOfDay())->count() }}</p>
                        </div>
                        <div class="bg-green-100 rounded-full p-4">
                            <i class="fas fa-calendar-day text-green-600 text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium uppercase">Cette semaine</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $reservations->where('datetime', '>=', now()->startOfWeek())->count() }}</p>
                        </div>
                        <div class="bg-yellow-100 rounded-full p-4">
                            <i class="fas fa-calendar-week text-yellow-600 text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium uppercase">Ce mois</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $reservations->where('datetime', '>=', now()->startOfMonth())->count() }}</p>
                        </div>
                        <div class="bg-purple-100 rounded-full p-4">
                            <i class="fas fa-calendar-alt text-purple-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reservations Table -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                            <i class="fas fa-table mr-3 text-red-600"></i>
                            Liste des Réservations
                        </h2>
                        <div class="flex items-center space-x-4">
                            <span class="text-sm text-gray-600">
                                <i class="fas fa-database mr-2"></i>
                                {{ $reservations->count() }} réservation(s)
                            </span>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                    <i class="fas fa-hashtag mr-2"></i>ID
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                    <i class="fas fa-user mr-2"></i>Client
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                    <i class="fas fa-phone mr-2"></i>Téléphone
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                    <i class="fas fa-route mr-2"></i>Trajet
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                    <i class="fas fa-clock mr-2"></i>Date & Heure
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                    <i class="fas fa-comment mr-2"></i>Message
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                    <i class="fas fa-calendar-plus mr-2"></i>Créée le
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($reservations as $reservation)
                            <tr class="hover:bg-blue-50 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800">
                                        #{{ $reservation->id }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center shadow-md">
                                            <span class="text-white font-bold text-lg">{{ strtoupper(substr($reservation->name, 0, 1)) }}</span>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-bold text-gray-900">{{ $reservation->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center text-sm text-gray-900">
                                        <i class="fas fa-phone-alt text-green-500 mr-2"></i>
                                        <a href="tel:{{ $reservation->phone }}" class="hover:text-red-600 font-medium">
                                            {{ $reservation->phone }}
                                        </a>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm">
                                        <div class="flex items-start mb-2">
                                            <i class="fas fa-map-marker-alt text-green-500 mr-2 mt-1"></i>
                                            <div>
                                                <span class="font-semibold text-gray-700">Départ:</span>
                                                <p class="text-gray-900">{{ $reservation->pickup }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-start">
                                            <i class="fas fa-flag-checkered text-red-500 mr-2 mt-1"></i>
                                            <div>
                                                <span class="font-semibold text-gray-700">Arrivée:</span>
                                                <p class="text-gray-900">{{ $reservation->destination }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm">
                                        <div class="flex items-center text-gray-900 font-semibold mb-1">
                                            <i class="fas fa-calendar text-blue-500 mr-2"></i>
                                            {{ $reservation->datetime->format('d/m/Y') }}
                                        </div>
                                        <div class="flex items-center text-gray-700">
                                            <i class="fas fa-clock text-orange-500 mr-2"></i>
                                            {{ $reservation->datetime->format('H:i') }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($reservation->message)
                                    <div class="text-sm text-gray-700 max-w-xs">
                                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                                            <i class="fas fa-comment-dots text-blue-500 mr-2"></i>
                                            {{ Str::limit($reservation->message, 100) }}
                                        </div>
                                    </div>
                                    @else
                                    <span class="text-gray-400 italic text-sm">Aucun message</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    <div class="flex items-center">
                                        <i class="fas fa-plus-circle text-gray-400 mr-2"></i>
                                        {{ $reservation->created_at->format('d/m/Y H:i') }}
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                        <i class="fas fa-inbox text-8xl mb-6 text-gray-300"></i>
                                        <p class="text-xl font-semibold text-gray-500">Aucune réservation trouvée</p>
                                        <p class="text-sm text-gray-400 mt-2">Les réservations apparaîtront ici une fois créées</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($reservations->count() > 0)
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            <i class="fas fa-info-circle mr-2"></i>
                            Affichage de <span class="font-semibold">{{ $reservations->count() }}</span> réservation(s)
                        </div>
                        <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors">
                            <i class="fas fa-home mr-2"></i>
                            Retour à l'accueil
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
