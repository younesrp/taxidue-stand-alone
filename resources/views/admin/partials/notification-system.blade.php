{{-- ====== PUSH NOTIFICATION SYSTEM (No Firebase Required) ====== --}}
{{-- Include this in any admin page that needs real-time notifications --}}

{{-- Notification Permission Banner --}}
<div id="notif-permission-banner" class="fixed top-0 left-0 right-0 z-[9999] hidden">
    <div class="mx-auto max-w-lg mt-4 px-4">
        <div class="bg-gradient-to-r from-slate-900 to-slate-800 text-white rounded-2xl shadow-2xl p-5 border border-slate-700/50 backdrop-blur-xl">
            <div class="flex items-start space-x-4">
                <div class="flex-shrink-0 mt-0.5">
                    <div class="h-12 w-12 rounded-xl bg-red-500/20 flex items-center justify-center">
                        <i class="fas fa-bell text-red-400 text-xl animate-bounce"></i>
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-base">Activer les notifications</h3>
                    <p class="text-slate-400 text-sm mt-1">Recevez une alerte instantanée à chaque nouvelle réservation, même quand votre téléphone est verrouillé.</p>
                    <div class="flex space-x-3 mt-4">
                        <button onclick="requestNotificationPermission()" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-4 rounded-xl transition-all text-sm shadow-lg shadow-red-600/30">
                            <i class="fas fa-check mr-2"></i>Activer
                        </button>
                        <button onclick="dismissPermissionBanner()" class="px-4 py-2.5 text-slate-400 hover:text-white rounded-xl transition-all text-sm border border-slate-700 hover:border-slate-500">
                            Plus tard
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Diagnostic Button -->
<button onclick="diagnoseNotifications()" class="fixed bottom-24 right-4 lg:bottom-6 lg:right-6 z-[90] h-14 w-14 bg-slate-800 text-white rounded-full shadow-xl shadow-slate-800/30 flex items-center justify-center hover:bg-slate-700 hover:scale-105 transition-all group" title="Diagnostiquer les notifications">
    <i class="fas fa-bug text-xl group-hover:animate-pulse"></i>
    <span class="absolute -top-10 right-0 bg-slate-900 text-white text-xs px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">Test Notifications</span>
</button>

<!-- Floating Error Log Button -->
<button onclick="showErrorLogs()" class="fixed bottom-40 right-4 lg:bottom-24 lg:right-6 z-[90] h-14 w-14 bg-red-600 text-white rounded-full shadow-xl shadow-red-600/30 flex items-center justify-center hover:bg-red-700 hover:scale-105 transition-all group" title="Voir les erreurs">
    <i class="fas fa-exclamation-triangle text-xl"></i>
    <span class="absolute -top-10 right-0 bg-slate-900 text-white text-xs px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">Analyse d'Erreurs</span>
</button>

<!-- Error Log Modal -->
<div id="error-log-modal" class="fixed inset-0 z-[1000] hidden bg-slate-900/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl flex flex-col max-h-[80vh]">
        <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-slate-50 rounded-t-2xl">
            <h3 class="font-bold text-slate-800 flex items-center"><i class="fas fa-terminal text-slate-500 mr-2"></i> Console d'Analyse</h3>
            <button onclick="document.getElementById('error-log-modal').classList.add('hidden')" class="text-slate-400 hover:text-red-500 p-2"><i class="fas fa-times text-xl"></i></button>
        </div>
        <div class="p-4 overflow-y-auto flex-1 font-mono text-xs" id="error-log-container">
            <div class="text-slate-400 italic text-center mt-10">Aucune erreur pour le moment.</div>
        </div>
        <div class="p-4 border-t border-gray-100 bg-slate-50 rounded-b-2xl flex justify-end">
            <button onclick="clearErrorLogs()" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg text-sm font-bold mr-2"><i class="fas fa-trash mr-2"></i>Effacer</button>
            <button onclick="document.getElementById('error-log-modal').classList.add('hidden')" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-sm font-bold">Fermer</button>
        </div>
    </div>
</div>

<script>
// ===== ROBUST NOTIFICATION SYSTEM =====
(function() {
    'use strict';

    // --- State ---
    let swRegistration = null;
    let lastCheckTime = "{{ now()->toDateTimeString() }}";
    let pollInterval = null;
    const POLL_INTERVAL_MS = 8000; // Check every 8 seconds
    const CHECK_URL = "{{ $notifCheckUrl ?? route('admin.due.checkNewReservations') }}";
    const VAPID_PUBLIC_KEY = "{{ env('VAPID_PUBLIC_KEY') }}";

    // --- Helpers ---
    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding).replace(/\-/g, '+').replace(/_/g, '/');
        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);
        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }
        return outputArray;
    }

    // --- Error Logger Interceptor ---
    window.appLogs = [];
    const originalError = console.error;
    const originalWarn = console.warn;

    function addLog(type, message, details = '') {
        const timestamp = new Date().toLocaleTimeString('fr-FR');
        window.appLogs.unshift({ type, timestamp, message, details });
        if(window.appLogs.length > 50) window.appLogs.pop(); // Keep last 50
        updateLogUI();
    }

    console.error = function(...args) {
        addLog('ERROR', args[0] ? args[0].toString() : 'Erreur inconnue', args.slice(1).map(a => {
            try { return JSON.stringify(a); } catch(e) { return String(a); }
        }).join(' '));
        originalError.apply(console, args);
    };

    console.warn = function(...args) {
        addLog('WARN', args[0] ? args[0].toString() : 'Warning inconnu', args.slice(1).map(a => {
            try { return JSON.stringify(a); } catch(e) { return String(a); }
        }).join(' '));
        originalWarn.apply(console, args);
    };

    window.addEventListener('error', function(event) {
        addLog('ERROR', event.message, `${event.filename}:${event.lineno}`);
    });

    window.addEventListener('unhandledrejection', function(event) {
        addLog('PROMISE', event.reason ? event.reason.toString() : 'Rejet de promesse non géré');
    });

    window.showErrorLogs = function() {
        document.getElementById('error-log-modal').classList.remove('hidden');
        updateLogUI();
    };

    window.clearErrorLogs = function() {
        window.appLogs = [];
        updateLogUI();
    };

    function updateLogUI() {
        const container = document.getElementById('error-log-container');
        if (!container) return;
        
        if (window.appLogs.length === 0) {
            container.innerHTML = '<div class="text-slate-400 italic text-center mt-10">Aucune erreur détectée.</div>';
            return;
        }

        container.innerHTML = window.appLogs.map(log => {
            const colorClass = (log.type === 'ERROR' || log.type === 'PROMISE') ? 'text-red-600 bg-red-50' : 'text-orange-600 bg-orange-50';
            const icon = (log.type === 'ERROR' || log.type === 'PROMISE') ? 'fa-times-circle' : 'fa-exclamation-triangle';
            
            return `
                <div class="mb-2 p-3 rounded-lg ${colorClass} border border-opacity-20 border-current shadow-sm">
                    <div class="flex items-start">
                        <i class="fas ${icon} mt-0.5 mr-2"></i>
                        <div>
                            <span class="font-bold">[${log.timestamp}]</span> <span class="font-semibold">${log.message}</span>
                            ${log.details && log.details.trim() !== '' ? `<div class="mt-1 text-[10px] opacity-70 break-all bg-white/50 p-1.5 rounded">${log.details}</div>` : ''}
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    // --- Audio ---
    function playNotificationSound() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            if (ctx.state === 'suspended') ctx.resume();
            [800, 1000].forEach((freq, i) => {
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.frequency.value = freq;
                osc.type = 'sine';
                const startTime = ctx.currentTime + (i * 0.15);
                gain.gain.setValueAtTime(0.25, startTime);
                gain.gain.exponentialRampToValueAtTime(0.01, startTime + 0.3);
                osc.start(startTime);
                osc.stop(startTime + 0.3);
            });
        } catch (e) {
            console.warn('Audio not available:', e);
        }
    }

    // --- Service Worker & VAPID ---
    async function initServiceWorker() {
        if (!('serviceWorker' in navigator)) return false;

        try {
            swRegistration = await navigator.serviceWorker.register('/sw.js', { updateViaCache: 'none' });
            await navigator.serviceWorker.ready;
            
            // Listen for reload requests from SW
            navigator.serviceWorker.addEventListener('message', event => {
                if (event.data?.type === 'RELOAD_DATA') {
                    window.location.reload();
                }
            });

            // Start background SW polling
            if (navigator.serviceWorker.controller) {
                navigator.serviceWorker.controller.postMessage({
                    type: 'START_POLLING',
                    url: CHECK_URL,
                    interval: POLL_INTERVAL_MS,
                    lastCheck: lastCheckTime
                });
            }

            // Subscribe to VAPID Push if permitted
            if (Notification.permission === 'granted') {
                subscribeToVapidPush();
            }

            return true;
        } catch (error) {
            console.error('[Notif] SW registration failed:', error);
            return false;
        }
    }

    async function subscribeToVapidPush() {
        if (!swRegistration || !VAPID_PUBLIC_KEY) return;
        
        try {
            const subscription = await swRegistration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(VAPID_PUBLIC_KEY)
            });

            await fetch("{{ route('vapid.subscribe') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ subscription: subscription })
            });
            console.info('[VAPID] Subscription successful');
        } catch (e) {
            console.error('[VAPID] Subscription failed:', e);
        }
    }

    // --- Permission Handling ---
    window.requestNotificationPermission = async function() {
        try {
            const permission = await Notification.requestPermission();
            const banner = document.getElementById('notif-permission-banner');
            if (banner) banner.classList.add('hidden');

            if (permission === 'granted') {
                playNotificationSound(); // Resume audio context
                await subscribeToVapidPush();
                alert('✅ Notifications activées! Vous recevrez désormais les alertes en temps réel.');
            }
        } catch (e) {
            console.error('[Notif] Permission error:', e);
        }
    };

    window.dismissPermissionBanner = function() {
        const banner = document.getElementById('notif-permission-banner');
        if (banner) banner.classList.add('hidden');
        localStorage.setItem('notif_banner_dismissed', Date.now().toString());
    };

    function showPermissionBannerIfNeeded() {
        if (!('Notification' in window) || Notification.permission !== 'default') return;
        const dismissed = localStorage.getItem('notif_banner_dismissed');
        if (dismissed && Date.now() - parseInt(dismissed) < 86400000) return;

        const banner = document.getElementById('notif-permission-banner');
        if (banner) setTimeout(() => banner.classList.remove('hidden'), 2000);
    }

    // --- Diagnostic / Debugging ---
    window.diagnoseNotifications = async function() {
        let msg = "🔍 DIAGNOSTIC DES NOTIFICATIONS\n\n";
        
        // 1. Browser Support
        if (!("Notification" in window)) {
            alert(msg + "❌ Votre navigateur ne supporte pas les notifications web.");
            return;
        }

        // 2. iOS Check
        const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
        if (isIOS) {
            msg += "📱 Appareil iOS détecté : assurez-vous d'avoir ajouté l'application à l'écran d'accueil (Bouton Partager -> Sur l'écran d'accueil) pour que les notifications fonctionnent.\n\n";
        }
        
        // 3. Permission
        msg += `• Permission : ${Notification.permission === 'granted' ? '✅ Autorisée' : (Notification.permission === 'denied' ? '❌ Refusée (Allez dans les réglages du site)' : '⚠️ Non demandée')}\n`;
        
        // 4. Service Worker
        let sw = null;
        if ('serviceWorker' in navigator) {
            try {
                sw = await navigator.serviceWorker.getRegistration();
                msg += `• Service Worker : ${sw && sw.active ? '✅ Actif' : '❌ Inactif ou en attente'}\n`;
            } catch (e) {
                msg += `• Service Worker : ❌ Erreur (${e.message})\n`;
            }
        } else {
            msg += `• Service Worker : ❌ Non supporté\n`;
        }

        msg += `\nL'application va maintenant lancer un test complet (Son, Vibreur et Notification Push).`;
        
        if (confirm(msg)) {
            // Test Audio
            playNotificationSound();

            // Test Vibreur
            if ('vibrate' in navigator) {
                navigator.vibrate([200, 100, 200]);
            }

            // Test Visuel (Push)
            if (Notification.permission === 'granted') {
                if (sw && sw.active) {
                    sw.active.postMessage({
                        type: 'SHOW_NOTIFICATION',
                        title: '🛠️ Test Réussi !',
                        body: 'Si vous voyez cette notification, votre appareil est parfaitement configuré pour recevoir les alertes.',
                        url: window.location.pathname
                    });
                } else {
                    new Notification('🛠️ Test Réussi (Mode Dégradé) !', {
                        body: 'Le Service Worker est inactif, mais le navigateur peut afficher des notifications de base.',
                        icon: '/image/image2.png'
                    });
                }
            } else if (Notification.permission !== 'denied') {
                requestNotificationPermission();
            } else {
                alert("Impossible d'envoyer la notification de test car la permission est refusée.");
            }
        }
    };

    // --- Foreground Polling ---
    async function pollForNewReservations() {
        try {
            const url = `${CHECK_URL}?last_check=${encodeURIComponent(lastCheckTime)}`;
            const response = await fetch(url, { headers: { 'Accept': 'application/json', 'Cache-Control': 'no-cache' } });
            if (!response.ok) return;

            const data = await response.json();

            if (data.new_count > 0) {
                playNotificationSound();
                if ('vibrate' in navigator) navigator.vibrate([300, 100, 300, 100, 300]);

                if ('speechSynthesis' in window) {
                    const msg = new SpeechSynthesisUtterance(data.new_count === 1 ? 'Nouvelle réservation reçue' : `${data.new_count} nouvelles réservations reçues`);
                    msg.lang = 'fr-FR';
                    window.speechSynthesis.speak(msg);
                }

                // Push native notification via SW (works better on Android)
                if (swRegistration && Notification.permission === 'granted' && navigator.serviceWorker.controller) {
                    navigator.serviceWorker.controller.postMessage({
                        type: 'SHOW_NOTIFICATION',
                        title: '🚕 Taxi DUE - Nouvelle Réservation',
                        body: `${data.new_count} nouvelle(s) réservation(s) reçue(s)!`,
                        url: window.location.pathname
                    });
                } else if ('Notification' in window && Notification.permission === 'granted') {
                    // Fallback
                    new Notification('🚕 Taxi DUE - Nouvelle Réservation', {
                        body: `${data.new_count} nouvelle(s) réservation(s) reçue(s)!`,
                        icon: '/image/image2.png'
                    });
                }

                // Show Premium Banner
                const flashBanner = document.getElementById('flash-notification');
                if (flashBanner) {
                    document.getElementById('flash-message').innerText = `${data.new_count} nouvelle(s) réservation(s) reçue(s)!`;
                    flashBanner.classList.remove('-translate-y-[150%]');
                    flashBanner.classList.add('translate-y-0');
                    setTimeout(() => flashBanner.classList.add('-translate-y-[150%]'), 8000);
                }

                setTimeout(() => window.location.reload(), 3000);
            }

            if (data.timestamp) {
                lastCheckTime = data.timestamp;
                if (navigator.serviceWorker?.controller) {
                    navigator.serviceWorker.controller.postMessage({ type: 'UPDATE_LAST_CHECK', lastCheck: lastCheckTime });
                }
            }
        } catch (error) {
            console.warn('[Notif] Polling error:', error);
        }
    }

    // --- Lifecycle ---
    document.addEventListener('DOMContentLoaded', async () => {
        await initServiceWorker();
        showPermissionBannerIfNeeded();
        
        pollInterval = setInterval(pollForNewReservations, POLL_INTERVAL_MS);
        setTimeout(pollForNewReservations, 2000);
    });

    // Handle visibility changes
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            pollForNewReservations(); // Check immediately when returning to app
        }
    });
})();
</script>
