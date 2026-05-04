const CACHE_NAME = 'taxi-admin-v3';
const ASSETS_TO_CACHE = [
  '/',
  '/admin/due',
  '/admin',
  '/admin-redirect.html',
  '/manifest.json',
  '/image/image2.png',
  '/icons/icon-192x192.png',
  '/icons/icon-512x512.png',
  'https://cdn.tailwindcss.com',
  'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'
];

// Importer les scripts Firebase (pour FCM)
importScripts('https://www.gstatic.com/firebasejs/9.6.1/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/9.6.1/firebase-messaging-compat.js');

// Configuration Firebase (remplacer avec vos vraies clés)
const firebaseConfig = {
  apiKey: "AIzaSyB你的API密钥",
  authDomain: "taxidue-admin.firebaseapp.com",
  projectId: "taxidue-admin",
  storageBucket: "taxidue-admin.appspot.com",
  messagingSenderId: "103953800507",
  appId: "1:103953800507:web:abcdef123456789"
};

// Initialiser Firebase
firebase.initializeApp(firebaseConfig);

// Initialiser Firebase Cloud Messaging
const messaging = firebase.messaging();

// Gérer les messages en arrière-plan
messaging.onBackgroundMessage(function(payload) {
  console.log('[firebase-messaging-sw.js] Received background message ', payload);
  
  // Extraire les données de la notification
  const notificationTitle = payload.notification?.title || '🚕 Taxi DUE - Nouvelle Réservation';
  const notificationOptions = {
    body: payload.notification?.body || 'Nouvelle réservation reçue',
    icon: '/image/image2.png',
    badge: '/image/image2.png',
    vibrate: [200, 100, 200],
    tag: 'taxi-reservation',
    renotify: true,
    requireInteraction: true,
    data: {
      url: '/admin/due',
      timestamp: Date.now(),
      click_action: payload.fcm_options?.link || '/admin/due'
    },
    actions: [
      {
        action: 'open',
        title: 'Voir la réservation',
        icon: '/image/image2.png'
      },
      {
        action: 'close',
        title: 'Fermer',
        icon: '/image/image2.png'
      }
    ]
  };

  // Afficher la notification
  return self.registration.showNotification(notificationTitle, notificationOptions);
});

// Installation et mise en cache
self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME).then(cache => {
      return cache.addAll(ASSETS_TO_CACHE.map(url => new Request(url, { cache: 'reload' })));
    })
  );
  self.skipWaiting();
});

// Activation et nettoyage des anciens caches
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

// Stratégie de cache : Network First avec fallback
self.addEventListener('fetch', event => {
  if (event.request.method !== 'GET') return;

  event.respondWith(
    fetch(event.request)
      .then(response => {
        // Mettre en cache la réponse fraîche
        if (response.ok) {
          const responseClone = response.clone();
          caches.open(CACHE_NAME).then(cache => {
            cache.put(event.request, responseClone);
          });
        }
        return response;
      })
      .catch(() => {
        // Utiliser le cache si le réseau échoue
        return caches.match(event.request);
      })
  );
});

// Gestion des messages depuis le client (pour les notifications locales)
self.addEventListener('message', event => {
  if (event.data && event.data.type === 'SHOW_NOTIFICATION') {
    const options = {
      body: event.data.body || 'Nouvelle réservation reçue',
      icon: '/image/image2.png',
      badge: '/image/image2.png',
      vibrate: [200, 100, 200],
      tag: 'taxi-reservation',
      renotify: true,
      requireInteraction: true,
      data: {
        url: '/admin/due',
        timestamp: Date.now()
      },
      actions: [
        {
          action: 'open',
          title: 'Voir la réservation',
          icon: '/image/image2.png'
        },
        {
          action: 'close',
          title: 'Fermer',
          icon: '/image/image2.png'
        }
      ]
    };

    event.waitUntil(
      self.registration.showNotification('🚕 Taxi DUE - Nouvelle Réservation', options)
    );
  }
});

// Gestion des notifications push (serveur traditionnel)
self.addEventListener('push', function(event) {
  const options = {
    body: event.data ? event.data.text() : 'Nouvelle réservation reçue',
    icon: '/image/image2.png',
    badge: '/image/image2.png',
    vibrate: [200, 100, 200],
    tag: 'taxi-reservation',
    renotify: true,
    requireInteraction: true,
    data: {
      url: '/admin/due',
      dateOfArrival: Date.now(),
      primaryKey: 1
    },
    actions: [
      {
        action: 'open',
        title: 'Voir la réservation',
        icon: '/image/image2.png'
      },
      {
        action: 'close',
        title: 'Fermer',
        icon: '/image/image2.png'
      }
    ]
  };

  event.waitUntil(
    self.registration.showNotification('🚕 Taxi DUE - Nouvelle Réservation', options)
  );
});

// Gestion du clic sur notification
self.addEventListener('notificationclick', function(event) {
  event.notification.close();

  if (event.action === 'open' || !event.action) {
    // Ouvrir l'application admin avec la bonne URL
    event.waitUntil(
      clients.matchAll().then(clientList => {
        // Chercher un client existant
        for (let i = 0; i < clientList.length; i++) {
          let client = clientList[i];
          if (client.url.includes('/admin') && 'focus' in client) {
            return client.focus();
          }
        }
        // Si aucun client trouvé, en ouvrir un nouveau
        return clients.openWindow('/admin/due');
      })
    );
  } else if (event.action === 'close') {
    // Juste fermer la notification
    event.notification.close();
  }
});

// Synchronisation en arrière-plan (si nécessaire)
self.addEventListener('sync', event => {
  if (event.tag === 'background-sync') {
    event.waitUntil(
      // Logique de synchronisation ici
      console.log('Background sync triggered')
    );
  }
});
