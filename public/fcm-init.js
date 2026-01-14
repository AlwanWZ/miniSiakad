/**
 * Firebase Cloud Messaging - Laravel Version
 * Plain JavaScript (no modules) - works better with Laravel
 */

console.log('🔥 FCM Initialization Starting...');

// ============================================================================
// Firebase Configuration (dari Firebase Console)
// ============================================================================
const FIREBASE_CONFIG = {
    apiKey: "AIzaSyCPHdCmjFGWzGO5gtCXSSVdajIEbROwQn4",
    authDomain: "khs-mhs-7d450.firebaseapp.com",
    projectId: "khs-mhs-7d450",
    storageBucket: "khs-mhs-7d450.firebasestorage.app",
    messagingSenderId: "566043790732",
    appId: "1:566043790732:web:5c557099b8daac59315aa9",
    measurementId: "G-SD6JQW8H93"
};

const VAPID_KEY = document.querySelector('meta[name="firebase-vapid-key"]')?.getAttribute('content');

let messaging = null;
let app = null;

// ============================================================================
// Wait for Firebase SDK to load (from CDN in layout)
// ============================================================================
function initializeFCM() {
    if (!window.firebase) {
        console.error('❌ Firebase SDK not loaded yet. Retrying in 1s...');
        setTimeout(initializeFCM, 1000);
        return;
    }

    console.log('✅ Firebase SDK detected');

    try {
        // Initialize Firebase
        app = firebase.initializeApp(FIREBASE_CONFIG);
        console.log('✅ Firebase app initialized');

        // Get Messaging instance
        messaging = firebase.messaging();
        console.log('✅ Firebase Messaging initialized');

        // Check VAPID Key
        if (!VAPID_KEY || VAPID_KEY === '') {
            console.error('❌ FATAL: VAPID Key not found!');
            console.error('Add to layout: <meta name="firebase-vapid-key" content="YOUR_KEY">');
            return;
        }
        console.log('✅ VAPID Key configured');

        // Listen for foreground messages
        messaging.onMessage((payload) => {
            console.log('📬 Foreground message received:', payload);
            
            const notificationTitle = payload.notification?.title || 'Notification';
            const notificationOptions = {
                body: payload.notification?.body || '',
                icon: '/favicon.ico',
                badge: '/logo-small.png',
                tag: 'fcm-notification',
                data: payload.data || {},
            };

            if (payload.notification?.image) {
                notificationOptions.image = payload.notification.image;
            }

            new Notification(notificationTitle, notificationOptions);
            window.dispatchEvent(new CustomEvent('fcm-message', { detail: payload }));
        });

        console.log('✅ Foreground message handler registered');
        console.log('✅ FCM Initialization Complete!');

    } catch (error) {
        console.error('❌ FCM initialization error:', error);
    }
}

// ============================================================================
// Register Service Worker
// ============================================================================
async function registerServiceWorker() {
    if (!('serviceWorker' in navigator)) {
        console.warn('⚠️ Service Workers not supported');
        return null;
    }

    try {
        console.log('🔄 Registering Service Worker...');
        const registration = await navigator.serviceWorker.register('/firebase-messaging-sw.js', {
            scope: '/'
        });
        console.log('✅ Service Worker registered');
        return registration;
    } catch (error) {
        console.error('❌ Service Worker registration failed:', error);
        return null;
    }
}

// ============================================================================
// Request Notification Permission
// ============================================================================
async function requestNotificationPermission() {
    if (!messaging) {
        console.error('❌ Messaging not initialized');
        return null;
    }

    try {
        console.log('🔔 Requesting notification permission...');

        if (Notification.permission === 'denied') {
            console.warn('⚠️ Notifications are blocked');
            return null;
        }

        if (Notification.permission === 'granted') {
            console.log('✅ Permission already granted');
            return await getFCMToken();
        }

        const permission = await Notification.requestPermission();
        console.log('📋 Permission result:', permission);

        if (permission === 'granted') {
            return await getFCMToken();
        }
        return null;

    } catch (error) {
        console.error('❌ Permission request error:', error);
        return null;
    }
}

// ============================================================================
// Get FCM Token
// ============================================================================
async function getFCMToken() {
    if (!messaging || !VAPID_KEY) {
        console.error('❌ Messaging or VAPID Key not ready');
        return null;
    }

    try {
        console.log('🔑 Getting FCM token...');
        
        // Make sure we have a valid service worker
        const registration = await navigator.serviceWorker.ready;
        console.log('✅ Service Worker ready for getToken');
        
        const token = await firebase.messaging().getToken({ 
            vapidKey: VAPID_KEY,
            serviceWorkerRegistration: registration
        });
        
        if (token) {
            console.log('✅ FCM Token obtained:', token.substring(0, 30) + '...');
            await registerTokenWithBackend(token);
            return token;
        } else {
            console.warn('⚠️ No FCM token available');
            return null;
        }
    } catch (error) {
        console.error('❌ Error getting FCM token:', error.message);
        console.error('Details:', error);
        return null;
    }
}

// ============================================================================
// Register Token with Backend
// ============================================================================
async function registerTokenWithBackend(token) {
    try {
        console.log('📤 Registering token with backend...');
        
        const response = await fetch('/api/fcm-tokens/register', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify({
                token: token,
                device_name: 'Web Browser',
                user_agent: navigator.userAgent
            })
        });

        // Check if response is JSON
        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            console.error('❌ Backend did not return JSON. Got:', contentType);
            const text = await response.text();
            console.error('Response body:', text.substring(0, 200));
            return false;
        }

        if (response.ok) {
            const data = await response.json();
            console.log('✅ Token registered with backend:', data.message);
            return true;
        } else {
            const data = await response.json();
            console.error('❌ Backend error (status ' + response.status + '):', data);
            return false;
        }
    } catch (error) {
        console.error('❌ Backend registration error:', error.message);
        return false;
    }
}

// ============================================================================
// Public API
// ============================================================================
window.fcmManager = {
    init: async () => {
        await registerServiceWorker();
        initializeFCM();
    },
    enableNotifications: async () => {
        return await requestNotificationPermission();
    },
    getToken: async () => {
        if (messaging && VAPID_KEY) {
            return await firebase.messaging().getToken({ vapidKey: VAPID_KEY });
        }
        return null;
    },
    checkPermission: () => Notification.permission,
    testNotification: () => {
        new Notification('Test Notification', {
            body: 'FCM is working!',
            icon: '/favicon.ico'
        });
    },
    viewStatus: () => {
        console.log('📋 FCM Status:');
        console.log('  App initialized:', !!app);
        console.log('  Messaging ready:', !!messaging);
        console.log('  VAPID Key:', VAPID_KEY ? 'YES ✅' : 'NO ❌');
        console.log('  Permission:', Notification.permission);
    }
};

// ============================================================================
// Auto-initialize when DOM ready
// ============================================================================
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        console.log('📦 DOM loaded, initializing FCM...');
        window.fcmManager.init();
    });
} else {
    console.log('📦 DOM already loaded, initializing FCM...');
    window.fcmManager.init();
}

console.log('✅ FCM Module loaded');
console.log('  📍 Use: window.fcmManager.enableNotifications()');
console.log('  📍 Use: window.fcmManager.testNotification()');
console.log('  📍 Use: window.fcmManager.viewStatus()');
