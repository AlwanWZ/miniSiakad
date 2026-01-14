// Firebase Cloud Messaging Service Worker
// Place this file in public/firebase-messaging-sw.js

importScripts('https://www.gstatic.com/firebasejs/10.0.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.0.0/firebase-messaging-compat.js');

// Initialize Firebase (configuration should match your frontend config)
try {
    firebase.initializeApp({
        apiKey: "AIzaSyCPHdCmjFGWzGO5gtCXSSVdajIEbROwQn4",
        authDomain: "khs-mhs-7d450.firebaseapp.com",
        projectId: "khs-mhs-7d450",
        storageBucket: "khs-mhs-7d450.firebasestorage.app",
        messagingSenderId: "566043790732",
        appId: "1:566043790732:web:5c557099b8daac59315aa9",
        measurementId: "G-SD6JQW8H93"
    });
    console.log('[Service Worker] Firebase initialized');
} catch (err) {
    console.log('[Service Worker] Firebase already initialized or error:', err.code);
}

const messaging = firebase.messaging();

// Handle background messages
messaging.onBackgroundMessage((payload) => {
    console.log('[firebase-messaging-sw.js] Received background message: ', payload);

    const notificationTitle = payload.notification.title || 'Notification';
    const notificationOptions = {
        body: payload.notification.body || '',
        icon: '/favicon.ico',
        badge: '/logo-small.png',
        tag: 'fcm-notification',
        requireInteraction: false,
        data: payload.data || {},
    };

    // Add image if available
    if (payload.notification.image) {
        notificationOptions.image = payload.notification.image;
    }

    return self.registration.showNotification(notificationTitle, notificationOptions);
});

// Handle notification click - placed at ROOT level (FIXED)
self.addEventListener('notificationclick', (event) => {
    console.log('[firebase-messaging-sw.js] Notification clicked: ', event.notification.tag);
    event.notification.close();

    // Get notification data
    const data = event.notification.data;
    const url = data.url || '/dashboard';

    event.waitUntil(
        clients.matchAll({ type: 'window' }).then((clientList) => {
            // Check if window is already open
            for (let i = 0; i < clientList.length; i++) {
                const client = clientList[i];
                if (client.url === url && 'focus' in client) {
                    return client.focus();
                }
            }
            // Open new window if not found
            if (clients.openWindow) {
                return clients.openWindow(url);
            }
        })
    );
});

// Handle notification close
self.addEventListener('notificationclose', (event) => {
    console.log('[firebase-messaging-sw.js] Notification closed: ', event.notification.tag);
});
