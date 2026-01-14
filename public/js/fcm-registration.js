// FCM Registration and Notification Handler
// Include this script in your main layout (app.blade.php)

document.addEventListener('DOMContentLoaded', function() {
    // Initialize FCM
    initializeFCM();
});

async function initializeFCM() {
    // Check if FCM is supported
    if (!('serviceWorker' in navigator)) {
        console.warn('Service Worker not supported');
        return;
    }

    // Check if user is authenticated
    const userId = document.querySelector('meta[name="user-id"]')?.content;
    if (!userId) {
        console.log('User not authenticated, skipping FCM initialization');
        return;
    }

    try {
        // Initialize Firebase
        if (!firebase.apps.length) {
            try {
                firebase.initializeApp({
                    apiKey: "AIzaSyC0D5DpRR9V3Sh-wD-JKk-PnJqhVp5S8z4",
                    authDomain: "khs-mhs-7d450.firebaseapp.com",
                    projectId: "khs-mhs-7d450",
                    storageBucket: "khs-mhs-7d450.appspot.com",
                    messagingSenderId: "1025839797698",
                    appId: "1:1025839797698:web:6c9eb3c27d69c5e9d93c3d",
                    measurementId: "G-G6DQMKHZ50"
                });
                console.log('✅ Firebase initialized');
            } catch (err) {
                console.log('Firebase already initialized or error:', err.code);
            }
        }

        // Register service worker
        const registration = await navigator.serviceWorker.register('/firebase-messaging-sw.js', {
            scope: '/'
        });
        console.log('✅ Service Worker registered successfully');

        // Get FCM instance
        const messaging = firebase.messaging();

        // Handle foreground messages
        messaging.onMessage((payload) => {
            console.log('[onMessage] Received message: ', payload);

            // Show notification in foreground
            const { title, body, image } = payload.notification;
            const options = {
                body: body,
                icon: '/favicon.ico',
                badge: '/logo-small.png',
                tag: 'fcm-notification',
                requireInteraction: false,
            };

            if (image) {
                options.image = image;
            }

            // Show desktop notification
            if (Notification.permission === 'granted') {
                new Notification(title, options);
            }

            // Also emit event for page to handle
            window.dispatchEvent(new CustomEvent('fcmMessage', {
                detail: { title, body, data: payload.data }
            }));
        });

        // Request notification permission
        const permission = Notification.permission;
        if (permission === 'default') {
            await Notification.requestPermission();
        }

        // Get FCM token
        if (Notification.permission === 'granted') {
            try {
                // Note: For production, use your actual Firebase VAPID key
                // Format from Firebase Console: Project Settings → Cloud Messaging
                // For testing, we'll try without VAPID key first (browser will still work)
                const token = await messaging.getToken();

                if (token) {
                    console.log('✅ FCM Token obtained (without explicit VAPID):', token);
                    localStorage.setItem('fcm_token', token);
                    localStorage.setItem('fcm_token_timestamp', Date.now());
                    // Send token to server
                    await registerFCMToken(token);
                } else {
                    console.warn('No FCM token available');
                }
            } catch (error) {
                console.error('❌ Error getting FCM token:', error.message);
                console.log('Attempting fallback token retrieval...');
                // Fallback: try without VAPID key
                try {
                    const fallbackToken = await messaging.getToken();
                    if (fallbackToken) {
                        console.log('✅ Fallback FCM Token obtained:', fallbackToken);
                        localStorage.setItem('fcm_token', fallbackToken);
                        localStorage.setItem('fcm_token_timestamp', Date.now());
                        await registerFCMToken(fallbackToken);
                    }
                } catch (fallbackError) {
                    console.error('❌ Fallback also failed:', fallbackError.message);
                }
            }
        } else {
            console.log('Notification permission not granted');
        }

    } catch (error) {
        console.error('FCM initialization error:', error);
    }
}

async function registerFCMToken(token) {
    try {
        // Get device info
        const userAgent = navigator.userAgent;
        const deviceName = getDeviceName(userAgent);
        const browserType = getBrowserType(userAgent);

        const response = await fetch('/api/fcm-tokens/register', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            credentials: 'include',
            body: JSON.stringify({
                token: token,
                device_name: deviceName,
                browser_type: browserType,
                user_agent: userAgent,
            }),
        });

        const data = await response.json();

        if (response.ok) {
            console.log('✅ FCM token registered successfully:', data);
            
            // Store token in localStorage for later use
            localStorage.setItem('fcm_token', token);
            localStorage.setItem('fcm_token_registered_at', new Date().toISOString());
            
            return data;
        } else {
            console.error('❌ Failed to register FCM token:', data);
        }
    } catch (error) {
        console.error('Error registering FCM token:', error);
    }
}

function getDeviceName(userAgent) {
    // Parse device name from user agent
    const devices = {
        'Windows': 'Windows PC',
        'Macintosh': 'Mac',
        'Linux': 'Linux',
        'iPhone': 'iPhone',
        'iPad': 'iPad',
        'Android': 'Android Device',
    };

    for (const [key, value] of Object.entries(devices)) {
        if (userAgent.includes(key)) {
            return value;
        }
    }

    return 'Unknown Device';
}

function getBrowserType(userAgent) {
    // Parse browser type from user agent
    const browsers = {
        'Chrome': 'Chrome',
        'Firefox': 'Firefox',
        'Safari': 'Safari',
        'Edge': 'Edge',
        'Opera': 'Opera',
    };

    for (const [key, value] of Object.entries(browsers)) {
        if (userAgent.includes(key)) {
            return value;
        }
    }

    return 'Web';
}

// Listen for FCM messages
window.addEventListener('fcmMessage', (event) => {
    const { title, body, data } = event.detail;
    console.log('📬 New notification received:', title, body);
    
    // Update page content if needed
    // For example, refresh task list, update task counter, etc.
});

// Export functions for manual use
window.FCM = {
    initializeFCM,
    registerFCMToken,
    getDeviceName,
    getBrowserType,
};
