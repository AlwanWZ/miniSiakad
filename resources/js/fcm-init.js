/**
 * Firebase Cloud Messaging Initialization
 * This file initializes FCM and handles notification permissions
 * MUST be loaded in your main layout/blade file
 */

import { initializeApp } from 'firebase/app';
import { getMessaging, getToken, onMessage } from 'firebase/messaging';

console.log('🔥 FCM Module Starting...');

// ============================================================================
// STEP 1: Firebase Configuration (MUST MATCH YOUR PROJECT)
// ============================================================================
const firebaseConfig = {
    apiKey: "AIzaSyCPHdCmjFGWzGO5gtCXSSVdajIEbROwQn4",
    authDomain: "khs-mhs-7d450.firebaseapp.com",
    projectId: "khs-mhs-7d450",
    storageBucket: "khs-mhs-7d450.firebasestorage.app",
    messagingSenderId: "566043790732",
    appId: "1:566043790732:web:5c557099b8daac59315aa9",
    measurementId: "G-SD6JQW8H93"
};

// ============================================================================
// STEP 2: Initialize Firebase App
// ============================================================================
let app;
let messaging;

try {
    app = initializeApp(firebaseConfig);
    console.log('✅ Firebase app initialized');
} catch (error) {
    console.error('❌ Firebase initialization failed:', error);
}

// ============================================================================
// STEP 3: Get Messaging Instance
// ============================================================================
try {
    messaging = getMessaging(app);
    console.log('✅ Firebase Messaging initialized');
} catch (error) {
    console.error('❌ Firebase Messaging initialization failed:', error);
}

// ============================================================================
// STEP 4: VAPID Key (Required for Web Push)
// ============================================================================
const VAPID_KEY = document.querySelector('meta[name="firebase-vapid-key"]')?.getAttribute('content');

if (!VAPID_KEY || VAPID_KEY === '') {
    console.error('❌ FATAL: VAPID Key not found in meta tag!');
    console.error('This is REQUIRED for desktop notifications to work.');
    console.error('Steps to fix:');
    console.error('1. Go to Firebase Console → Project Settings → Cloud Messaging');
    console.error('2. Under "Web Push certificates", click "Generate Key Pair"');
    console.error('3. Copy the PUBLIC KEY');
    console.error('4. Add to .env: FIREBASE_VAPID_KEY=your_public_key_here');
    console.error('5. Run: php artisan config:clear');
    console.error('6. Hard refresh browser: Ctrl+Shift+R');
} else {
    console.log('✅ VAPID Key configured:', VAPID_KEY.substring(0, 30) + '...');
}

// ============================================================================
// STEP 5: Request Notification Permission & Get Token
// ============================================================================
export async function initFCM() {
    try {
        console.log('🔔 Requesting notification permission...');
        
        // Check if notifications already allowed
        if (Notification.permission === 'denied') {
            console.warn('⚠️ Notifications are blocked. User must enable in browser settings.');
            return null;
        }

        if (Notification.permission === 'granted') {
            console.log('✅ Notification permission already granted');
            return await getFCMToken();
        }

        // Request permission
        const permission = await Notification.requestPermission();
        console.log('📋 Permission result:', permission);

        if (permission === 'granted') {
            console.log('✅ Notification permission granted');
            return await getFCMToken();
        } else {
            console.warn('⚠️ Notification permission denied by user');
            return null;
        }

    } catch (error) {
        console.error('❌ Error during FCM initialization:', error);
        return null;
    }
}

// ============================================================================
// STEP 6: Get FCM Token from Firebase
// ============================================================================
async function getFCMToken() {
    if (!messaging) {
        console.error('❌ Messaging not initialized');
        return null;
    }

    if (!VAPID_KEY) {
        console.error('❌ VAPID Key is required to get FCM token');
        return null;
    }

    try {
        console.log('🔑 Getting FCM token...');
        const token = await getToken(messaging, { vapidKey: VAPID_KEY });
        
        if (token) {
            console.log('✅ FCM Token obtained:', token.substring(0, 20) + '...');
            
            // Send token to backend to save in database
            await registerTokenWithBackend(token);
            return token;
        } else {
            console.warn('⚠️ No FCM token available. User may not have granted permission.');
            return null;
        }
    } catch (error) {
        console.error('❌ Error getting FCM token:', error);
        return null;
    }
}

// ============================================================================
// STEP 7: Send Token to Backend
// ============================================================================
async function registerTokenWithBackend(token) {
    try {
        console.log('📤 Sending FCM token to backend...');
        
        const response = await fetch('/api/fcm-tokens/register', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            },
            body: JSON.stringify({
                token: token,
                user_agent: navigator.userAgent
            })
        });

        if (response.ok) {
            const data = await response.json();
            console.log('✅ Token registered with backend:', data.message);
            return true;
        } else {
            console.error('❌ Backend rejected token:', response.status);
            return false;
        }
    } catch (error) {
        console.error('❌ Error registering token with backend:', error);
        return false;
    }
}

// ============================================================================
// STEP 8: Handle Foreground Messages
// ============================================================================
if (messaging) {
    onMessage(messaging, (payload) => {
        console.log('📬 Received foreground message:', payload);
        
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

        // Show notification even if app is in focus
        new Notification(notificationTitle, notificationOptions);

        // Also dispatch custom event for app to handle
        window.dispatchEvent(new CustomEvent('fcm-message', { detail: payload }));
    });

    console.log('✅ Foreground message handler registered');
}

// ============================================================================
// STEP 9: Register Service Worker
// ============================================================================
export async function registerServiceWorker() {
    if (!('serviceWorker' in navigator)) {
        console.warn('⚠️ Service Workers not supported in this browser');
        return null;
    }

    try {
        console.log('🔄 Registering service worker...');
        const registration = await navigator.serviceWorker.register('/firebase-messaging-sw.js', {
            scope: '/'
        });
        console.log('✅ Service Worker registered:', registration);
        return registration;
    } catch (error) {
        console.error('❌ Service Worker registration failed:', error);
        return null;
    }
}

// ============================================================================
// STEP 10: Auto-initialize on DOM Ready
// ============================================================================
document.addEventListener('DOMContentLoaded', async () => {
    console.log('📦 DOM loaded, initializing FCM...');
    
    // First register service worker
    await registerServiceWorker();
    
    // Then check current notification permission status
    const permissionStatus = Notification.permission;
    console.log('🔔 Current notification permission:', permissionStatus);
    
    if (permissionStatus === 'granted') {
        // Permission already granted, get token immediately
        const token = await initFCM();
        if (token) {
            console.log('🎉 FCM fully initialized! Desktop notifications ready.');
        }
    } else if (permissionStatus === 'default') {
        // Not asked yet - show gentle prompt to user
        console.log('💡 User can enable notifications when they click the notification prompt');
        // Don't auto-request - wait for browser's native prompt or user action
    } else if (permissionStatus === 'denied') {
        console.warn('⚠️ Notifications blocked by user. They can re-enable in browser settings:');
        console.warn('  Chrome: Settings → Privacy → Notifications → Find this site');
        console.warn('  Firefox: Settings → Privacy → Permissions → Notifications → Remove or Allow');
    }
});

// ============================================================================
// STEP 11: Allow manual FCM initialization via button click
// ============================================================================
window.addEventListener('fcm-enable-notifications', async (event) => {
    console.log('🔔 User is enabling notifications...');
    const token = await initFCM();
    if (token) {
        console.log('✅ FCM successfully initialized with token!');
        window.dispatchEvent(new CustomEvent('fcm-enabled', { detail: { token } }));
    } else {
        console.error('❌ Failed to initialize FCM');
        window.dispatchEvent(new CustomEvent('fcm-failed'));
    }
});

// ============================================================================
// Export for manual usage
// ============================================================================
window.fcmManager = {
    initFCM,
    registerServiceWorker,
    enableNotifications: async () => {
        console.log('🔔 Enabling notifications...');
        return await initFCM();
    },
    getToken: async () => {
        if (messaging && VAPID_KEY) {
            return await getToken(messaging, { vapidKey: VAPID_KEY });
        }
        return null;
    },
    checkPermission: () => Notification.permission,
    testNotification: () => {
        new Notification('Test Notification from FCM', {
            body: 'FCM is working! This is a test notification.',
            icon: '/favicon.ico',
            tag: 'fcm-test'
        });
    },
    viewConfig: () => {
        console.log('📋 FCM Configuration:');
        console.log('  Project ID:', firebaseConfig.projectId);
        console.log('  VAPID Key:', VAPID_KEY ? 'Configured ✅' : 'MISSING ❌');
        console.log('  Messaging:', messaging ? 'Ready ✅' : 'Not ready ❌');
        console.log('  Permission:', Notification.permission);
    }
};

console.log('✅ FCM Module loaded. Use window.fcmManager to control.');
console.log('  💡 Call: window.fcmManager.enableNotifications() to request permission');
console.log('  💡 Call: window.fcmManager.testNotification() to test');
console.log('  💡 Call: window.fcmManager.viewConfig() to see config status');
