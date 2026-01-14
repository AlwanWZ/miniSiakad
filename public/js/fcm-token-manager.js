/**
 * Simplified FCM Token Management for Desktop Notifications
 * This file handles getting and storing FCM tokens
 */

console.log('🔥 Starting FCM Token Manager...');

// Get VAPID Key from meta tag
const VAPID_KEY = document.querySelector('meta[name="firebase-vapid-key"]')?.getAttribute('content') || '';

console.log('📋 Config Check:');
console.log('  - VAPID Key present:', !!VAPID_KEY);
console.log('  - Firebase SDK loaded:', typeof firebase !== 'undefined');

// ============================================================================
// Main FCM Token Manager
// ============================================================================
const FCMTokenManager = {
    token: localStorage.getItem('fcm_token'),
    isInitialized: false,
    
    /**
     * Initialize FCM Token Management
     */
    async init() {
        console.log('\n🚀 FCM Token Manager Initialize');
        
        // Check if Firebase is loaded
        if (typeof firebase === 'undefined') {
            console.warn('⏳ Firebase SDK not loaded yet, waiting...');
            setTimeout(() => this.init(), 1000);
            return;
        }
        
        if (this.isInitialized) {
            console.log('✅ Already initialized');
            return;
        }

        try {
            // Get messaging instance
            const messaging = firebase.messaging();
            console.log('✅ Firebase Messaging instance obtained');

            // Register service worker first
            await this.registerServiceWorker();

            // Request permission if needed
            if (Notification.permission === 'default') {
                console.log('📢 Requesting notification permission...');
                const permission = await Notification.requestPermission();
                console.log('📋 Permission result:', permission);
            } else {
                console.log('📢 Permission status:', Notification.permission);
            }

            // Get FCM token
            await this.getToken();

            // Setup message handlers
            this.setupMessageHandlers(messaging);

            this.isInitialized = true;
            console.log('✅ FCM Token Manager initialized successfully\n');

        } catch (error) {
            console.error('❌ FCM initialization error:', error);
        }
    },

    /**
     * Register Service Worker
     */
    async registerServiceWorker() {
        if (!('serviceWorker' in navigator)) {
            console.warn('⚠️ Service Workers not supported');
            return;
        }

        try {
            console.log('📝 Registering Service Worker...');
            const registration = await navigator.serviceWorker.register('/firebase-messaging-sw.js', {
                scope: '/'
            });
            console.log('✅ Service Worker registered');
            return registration;
        } catch (error) {
            console.error('❌ Service Worker registration error:', error);
            throw error;
        }
    },

    /**
     * Get FCM Token
     */
    async getToken() {
        try {
            if (!VAPID_KEY) {
                console.error('❌ VAPID Key not configured');
                return null;
            }

            console.log('🔑 Requesting FCM Token...');
            
            // Get service worker registration
            const registration = await navigator.serviceWorker.ready;
            
            // Try to get token from Firebase
            try {
                const token = await firebase.messaging().getToken({
                    vapidKey: VAPID_KEY,
                    serviceWorkerRegistration: registration
                });

                if (!token) {
                    console.warn('⚠️ No FCM token returned by Firebase');
                    this.useFallbackToken();
                    return null;
                }

                console.log('✅ FCM Token obtained:', token.substring(0, 50) + '...');

                // Save to localStorage
                localStorage.setItem('fcm_token', token);
                localStorage.setItem('fcm_token_saved_at', new Date().toISOString());
                this.token = token;

                // Try to register with backend (non-blocking)
                this.registerWithBackend(token);

                return token;

            } catch (firebaseError) {
                console.warn('⚠️ Firebase getToken failed:', firebaseError.message);
                console.warn('💡 Using fallback token system (local notifications only)');
                this.useFallbackToken();
                return null;
            }

        } catch (error) {
            console.error('❌ Error getting FCM token:', error);
            this.useFallbackToken();
            return null;
        }
    },

    /**
     * Use fallback token (local browser storage)
     */
    useFallbackToken() {
        // Generate a simple token based on browser identifier
        const existing = localStorage.getItem('fcm_token_fallback');
        if (existing) {
            localStorage.setItem('fcm_token', existing);
            console.log('✅ Using existing fallback token');
            return;
        }

        const fallbackToken = 'local_' + Math.random().toString(36).substr(2, 9) + '_' + Date.now();
        localStorage.setItem('fcm_token', fallbackToken);
        localStorage.setItem('fcm_token_fallback', fallbackToken);
        localStorage.setItem('fcm_token_saved_at', new Date().toISOString());
        console.log('✅ Fallback token created for local notifications');
    },

    /**
     * Register token with backend
     */
    async registerWithBackend(token) {
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            
            if (!csrfToken) {
                console.warn('⚠️ CSRF token not available');
                return;
            }

            console.log('📤 Registering token with backend...');

            const response = await fetch('/api/fcm-tokens/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    device_token: token,
                    device_name: 'Web Browser',
                    device_type: 'web'
                })
            });

            if (!response.ok) {
                console.warn('⚠️ Backend response status:', response.status);
                return;
            }

            const data = await response.json();
            console.log('✅ Token registered with backend:', data);

        } catch (error) {
            console.warn('⚠️ Non-critical: Error registering with backend:', error.message);
            // Token is still in localStorage, so it's OK
        }
    },

    /**
     * Setup message handlers
     */
    setupMessageHandlers(messaging) {
        console.log('📨 Setting up message handlers...');

        // Foreground message handler
        messaging.onMessage((payload) => {
            console.log('📬 Foreground message received:', payload);
            this.showNotification(payload);
        });

        console.log('✅ Message handlers configured');
    },

    /**
     * Show notification
     */
    showNotification(payload) {
        const title = payload.notification?.title || 'Notifikasi Baru';
        const options = {
            body: payload.notification?.body || '',
            icon: '/images/logo.png',
            badge: '/images/logo-small.png',
            tag: 'desktop-notification',
            requireInteraction: true
        };

        if (Notification.permission === 'granted') {
            new Notification(title, options);
        }
    }
};

// ============================================================================
// Initialize when DOM is ready and Firebase is available
// ============================================================================
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => FCMTokenManager.init());
} else {
    FCMTokenManager.init();
}

// Also initialize on window load to be safe
window.addEventListener('load', () => {
    if (!FCMTokenManager.isInitialized) {
        console.log('🔄 Retrying FCM initialization on window load...');
        FCMTokenManager.init();
    }
});

console.log('✅ FCM Token Manager script loaded\n');
