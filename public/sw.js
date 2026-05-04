const CACHE_NAME = 'taxi-admin-v8';
const ASSETS_TO_CACHE = [
  '/admin/due',
  '/manifest.json',
  '/image/image2.png'
];

// Installation
self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME).then(cache => {
      return cache.addAll(ASSETS_TO_CACHE).catch(err => {
        console.warn('Cache addAll failed:', err);
      });
    })
  );
  self.skipWaiting();
});

// Activation - clean old caches
self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(cacheNames => {
      return Promise.all(
        cacheNames.filter(name => name !== CACHE_NAME).map(name => caches.delete(name))
      );
    })
  );
  self.clients.claim();
});

// Network-first fetch strategy
self.addEventListener('fetch', event => {
  if (event.request.method !== 'GET') return;
  
  // Skip API/polling calls - always go to network
  if (event.request.url.includes('check-new-reservations') || 
      event.request.url.includes('/api/') ||
      event.request.url.includes('csrf') ||
      event.request.url.includes('fcm')) {
    return;
  }

  event.respondWith(
    fetch(event.request)
      .then(response => {
        if (response.ok) {
          const responseClone = response.clone();
          caches.open(CACHE_NAME).then(cache => {
            cache.put(event.request, responseClone);
          });
        }
        return response;
      })
      .catch(() => {
        return caches.match(event.request);
      })
  );
});

// ===== BACKGROUND NOTIFICATION SYSTEM =====

let pollingInterval = null;
let lastCheckTime = Date.now();

// Listen for messages from the frontend client
self.addEventListener('message', event => {
  // Direct notification display request from client
  if (event.data && event.data.type === 'SHOW_NOTIFICATION') {
    const title = event.data.title || '🚕 Taxi DUE - Nouvelle Réservation';
    const options = {
      body: event.data.body || 'Nouvelle réservation reçue!',
      icon: '/image/image2.png',
      badge: '/image/image2.png',
      vibrate: [300, 100, 300, 100, 300],
      tag: 'taxi-reservation-' + Date.now(),
      renotify: true,
      requireInteraction: true,
      silent: false,
      data: {
        url: event.data.url || '/admin/due'
      }
    };
    event.waitUntil(self.registration.showNotification(title, options));
  }

  // Frontend started polling - keep track of the config
  if (event.data && event.data.type === 'START_POLLING') {
    self.pollingConfig = {
      url: event.data.url,
      interval: event.data.interval || 10000,
      lastCheck: event.data.lastCheck
    };
    
    // Start background polling if not already running
    if (!pollingInterval) {
      pollingInterval = setInterval(checkForNewReservations, self.pollingConfig.interval);
    }
  }

  // Update last check time from client
  if (event.data && event.data.type === 'UPDATE_LAST_CHECK') {
    if (self.pollingConfig) {
      self.pollingConfig.lastCheck = event.data.lastCheck;
    }
  }
});

// Background polling function
async function checkForNewReservations() {
  if (!self.pollingConfig) return;

  try {
    const url = `${self.pollingConfig.url}?last_check=${encodeURIComponent(self.pollingConfig.lastCheck)}`;
    const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
    
    if (!response.ok) return;
    
    const data = await response.json();

    if (data.new_count > 0) {
      // Show native Android notification from SW
      await self.registration.showNotification('🚕 Taxi DUE - Nouvelle Réservation', {
        body: `${data.new_count} nouvelle(s) réservation(s) reçue(s)!`,
        icon: '/image/image2.png',
        badge: '/image/image2.png',
        vibrate: [300, 100, 300, 100, 300],
        tag: 'taxi-reservation-bg-' + Date.now(),
        renotify: true,
        requireInteraction: true,
        data: { url: '/admin/due' }
      });

      if (data.timestamp) {
        self.pollingConfig.lastCheck = data.timestamp;
      }

      // Tell frontend to refresh
      const allClients = await clients.matchAll();
      allClients.forEach(client => {
        client.postMessage({ type: 'RELOAD_DATA' });
      });
    }
  } catch (error) {
    console.error('[SW] Polling error:', error);
  }
}

// Handle notification click
self.addEventListener('notificationclick', event => {
  event.notification.close();
  const targetUrl = event.notification.data?.url || '/admin/due';

  event.waitUntil(
    clients.matchAll({ type: 'window', includeUncontrolled: true }).then(clientList => {
      for (const client of clientList) {
        if (client.url.includes('/admin') && 'focus' in client) {
          client.postMessage({ type: 'RELOAD_DATA' });
          return client.focus();
        }
      }
      return clients.openWindow(targetUrl);
    })
  );
});

// Handle native VAPID Push event
self.addEventListener('push', event => {
  let data = { title: 'Taxi DUE', body: 'Nouvelle mise à jour.' };
  
  if (event.data) {
    try {
      data = event.data.json();
    } catch (e) {
      data.body = event.data.text();
    }
  }

  const options = {
    body: data.body,
    icon: '/image/image2.png',
    badge: '/image/image2.png',
    vibrate: [300, 100, 300, 100, 300],
    tag: 'taxi-reservation-push',
    renotify: true,
    requireInteraction: true,
    data: {
      url: data.data?.url || '/admin/due'
    }
  };

  event.waitUntil(
    self.registration.showNotification(data.title, options)
  );
});
