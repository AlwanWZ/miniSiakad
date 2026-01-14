// Desktop Notification System - Enhanced for WhatsApp-like notifications
// This handles both Firebase and local notifications

class DesktopNotificationManager {
    constructor() {
        this.isSupported = 'Notification' in window;
        this.isServiceWorkerSupported = 'serviceWorker' in navigator;
        this.notificationPermission = Notification.permission;
        this.init();
    }

    init() {
        console.log('[Notification Manager] Initializing...');
        console.log('📢 Notification supported:', this.isSupported);
        console.log('🔧 Service Worker supported:', this.isServiceWorkerSupported);
        console.log('✅ Permission:', this.notificationPermission);

        // Register service worker
        if (this.isServiceWorkerSupported) {
            navigator.serviceWorker.register('/firebase-messaging-sw.js')
                .then(reg => {
                    console.log('✅ Service Worker registered successfully');
                    // Get FCM token
                    this.setupFCM();
                })
                .catch(err => console.error('❌ Service Worker registration failed:', err));
        }

        // Request notification permission
        if (this.isSupported && this.notificationPermission === 'default') {
            this.requestPermission();
        }
    }

    requestPermission() {
        Notification.requestPermission().then(permission => {
            console.log('📢 Notification permission:', permission);
            if (permission === 'granted') {
                this.setupFCM();
            }
        });
    }

    setupFCM() {
        // Check if Firebase is loaded
        if (typeof firebase === 'undefined') {
            console.warn('⚠️ Firebase not loaded, skipping FCM setup');
            return;
        }

        try {
            const messaging = firebase.messaging();
            
            // Get VAPID key
            const vapidKey = document.querySelector('meta[name="firebase-vapid-key"]')?.getAttribute('content');
            console.log('🔑 VAPID Key present:', !!vapidKey);

            // Get FCM token
            messaging.getToken({ vapidKey: vapidKey })
                .then(token => {
                    if (token) {
                        console.log('✅ FCM Token obtained:', token.substring(0, 30) + '...');
                        
                        // Save to localStorage immediately
                        localStorage.setItem('fcm_token', token);
                        localStorage.setItem('fcm_token_saved_at', new Date().toISOString());
                        console.log('💾 Token saved to localStorage');
                        
                        // Try to save to server (non-blocking)
                        this.saveFcmTokenToServer(token);
                    } else {
                        console.warn('⚠️ No FCM token available');
                    }
                })
                .catch(err => {
                    console.error('❌ FCM token error:', err.code, err.message);
                });

            // Handle foreground messages
            messaging.onMessage((payload) => {
                console.log('📨 Foreground message:', payload);
                this.showWhatsAppStyleNotification(payload);
            });

        } catch (error) {
            console.error('❌ FCM setup error:', error);
        }
    }

    saveFcmTokenToServer(token) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        if (!csrfToken) {
            console.warn('⚠️ CSRF token not found, skipping server save');
            return;
        }

        // Try to register token with server
        fetch('/api/fcm-tokens/register', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            credentials: 'same-origin',
            body: JSON.stringify({ 
                device_token: token,
                device_type: 'web'
            })
        })
        .then(response => {
            if (!response.ok) {
                console.warn('⚠️ Server responded with status:', response.status);
            }
            return response.json();
        })
        .then(data => {
            console.log('✅ FCM token registered with server:', data);
        })
        .catch(error => {
            console.warn('⚠️ Non-blocking: Error saving FCM token to server:', error.message);
            // Continue anyway - token is already in localStorage
        });
    }

    showWhatsAppStyleNotification(payload) {
        // Extract notification data
        const title = payload.notification?.title || 'Notifikasi Baru';
        const body = payload.notification?.body || '';
        const data = payload.data || {};

        // Show native notification if permitted
        if (this.notificationPermission === 'granted' && this.isServiceWorkerSupported) {
            navigator.serviceWorker.ready.then(registration => {
                registration.showNotification(title, {
                    body: body,
                    icon: '/images/logo.png',
                    badge: '/images/logo-small.png',
                    tag: 'whatsapp-style-notif',
                    requireInteraction: true, // Keep notification visible until user closes it
                    actions: [
                        { action: 'open', title: 'Buka' },
                        { action: 'close', title: 'Tutup' }
                    ],
                    data: data
                });
            });
        }

        // Show in-app toast notification (WhatsApp style)
        this.showInAppWhatsAppNotification(title, body, data);
    }

    showInAppWhatsAppNotification(title, body, data) {
        const notificationId = 'toast-' + Date.now();
        
        const html = `
            <div id="${notificationId}" class="whatsapp-notification" style="
                position: fixed;
                top: 20px;
                right: 20px;
                background: white;
                border-radius: 12px;
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
                max-width: 420px;
                z-index: 10000;
                overflow: hidden;
                animation: slideInRight 0.3s ease-out;
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            ">
                <div style="
                    background: linear-gradient(135deg, #128C7E 0%, #075E54 100%);
                    color: white;
                    padding: 12px 16px;
                    display: flex;
                    align-items: center;
                    gap: 12px;
                ">
                    <div style="
                        width: 40px;
                        height: 40px;
                        background: rgba(255,255,255,0.2);
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        flex-shrink: 0;
                    ">
                        <i class="fas fa-envelope" style="font-size: 20px;"></i>
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <div style="
                            font-weight: 600;
                            font-size: 14px;
                            white-space: nowrap;
                            overflow: hidden;
                            text-overflow: ellipsis;
                        ">${title}</div>
                        <div style="
                            font-size: 12px;
                            opacity: 0.9;
                            white-space: nowrap;
                            overflow: hidden;
                            text-overflow: ellipsis;
                            margin-top: 2px;
                        ">${body.substring(0, 50)}</div>
                    </div>
                    <button onclick="document.getElementById('${notificationId}').remove()" style="
                        background: none;
                        border: none;
                        color: white;
                        cursor: pointer;
                        font-size: 20px;
                        padding: 0;
                        width: 30px;
                        height: 30px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        opacity: 0.7;
                        transition: opacity 0.2s;
                    " onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.7'">
                        ×
                    </button>
                </div>
                <div style="
                    padding: 12px 16px;
                    color: #333;
                    font-size: 13px;
                    line-height: 1.5;
                    border-top: 1px solid #f0f0f0;
                ">
                    ${body}
                </div>
                <div style="
                    background: #f5f5f5;
                    padding: 8px 16px;
                    display: flex;
                    gap: 8px;
                    border-top: 1px solid #e0e0e0;
                ">
                    <button onclick="location.href='/notifications'; document.getElementById('${notificationId}').remove()" style="
                        flex: 1;
                        background: none;
                        border: none;
                        color: #128C7E;
                        font-weight: 600;
                        font-size: 12px;
                        cursor: pointer;
                        padding: 8px;
                        border-radius: 4px;
                        transition: background 0.2s;
                    " onmouseover="this.style.background='rgba(18, 140, 126, 0.1)'" onmouseout="this.style.background='transparent'">
                        BUKA
                    </button>
                    <button onclick="document.getElementById('${notificationId}').remove()" style="
                        flex: 1;
                        background: none;
                        border: none;
                        color: #666;
                        font-weight: 600;
                        font-size: 12px;
                        cursor: pointer;
                        padding: 8px;
                        border-radius: 4px;
                        transition: background 0.2s;
                    " onmouseover="this.style.background='#efefef'" onmouseout="this.style.background='transparent'">
                        TUTUP
                    </button>
                </div>
            </div>
            <style>
                @keyframes slideInRight {
                    from {
                        transform: translateX(420px);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }
                @keyframes slideOutRight {
                    from {
                        transform: translateX(0);
                        opacity: 1;
                    }
                    to {
                        transform: translateX(420px);
                        opacity: 0;
                    }
                }
            </style>
        `;

        document.body.insertAdjacentHTML('beforeend', html);

        // Auto remove after 8 seconds
        setTimeout(() => {
            const elem = document.getElementById(notificationId);
            if (elem) {
                elem.style.animation = 'slideOutRight 0.3s ease-out';
                setTimeout(() => elem.remove(), 300);
            }
        }, 8000);
    }
}

// Initialize notification manager when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.notificationManager = new DesktopNotificationManager();
    });
} else {
    window.notificationManager = new DesktopNotificationManager();
}
