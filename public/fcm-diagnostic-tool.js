/**
 * FCM Diagnostic Tool
 * Paste this in Chrome Console to diagnose FCM issues
 * 
 * Usage:
 * 1. Open Chrome DevTools (F12)
 * 2. Go to Console tab
 * 3. Copy paste all code below
 * 4. Press Enter
 * 5. Follow the diagnostics
 */

// ============================================================================
// FCM DIAGNOSTIC TOOL
// ============================================================================

console.log('%c🔥 FCM DIAGNOSTIC TOOL STARTED', 'color: red; font-weight: bold; font-size: 16px');
console.log('%c='.repeat(50), 'color: gray');

const diagnostics = {
    checks: [],
    errors: [],
    warnings: [],
    
    log: function(status, message, detail = '') {
        const icon = status === 'success' ? '✅' : status === 'error' ? '❌' : status === 'warning' ? '⚠️' : 'ℹ️';
        console.log(`${icon} ${message}`, detail ? `\n   → ${detail}` : '');
        
        this.checks.push({
            status,
            message,
            detail
        });
        
        if (status === 'error') this.errors.push(message);
        if (status === 'warning') this.warnings.push(message);
    },
    
    // ========================================================================
    // CHECK 1: Browser Support
    // ========================================================================
    checkBrowserSupport: function() {
        console.log('%n\n🌐 CHECK 1: Browser Support', 'color: blue; font-weight: bold');
        
        const checks = {
            'ServiceWorker': 'serviceWorker' in navigator,
            'Notifications': 'Notification' in window,
            'Web Push': 'PushManager' in window,
            'Crypto API': 'crypto' in window,
        };
        
        for (const [name, supported] of Object.entries(checks)) {
            if (supported) {
                this.log('success', `${name} API supported`);
            } else {
                this.log('error', `${name} API NOT supported`, 'Browser version may be too old');
            }
        }
    },
    
    // ========================================================================
    // CHECK 2: Firebase Configuration
    // ========================================================================
    checkFirebaseConfig: function() {
        console.log('%n\n🔑 CHECK 2: Firebase Configuration', 'color: blue; font-weight: bold');
        
        // Check if Firebase is defined
        if (typeof firebase === 'undefined') {
            this.log('error', 'Firebase SDK not loaded', 'Check if script tags are loaded in page');
            return;
        }
        
        this.log('success', 'Firebase SDK is loaded');
        
        // Check if app is initialized
        try {
            const app = firebase.app();
            this.log('success', 'Firebase app initialized');
            
            // Get config
            const config = app.options;
            console.log('   Firebase Config:', config);
            
            // Check required keys
            const requiredKeys = ['apiKey', 'projectId', 'messagingSenderId'];
            for (const key of requiredKeys) {
                if (config[key]) {
                    this.log('success', `${key} configured`);
                } else {
                    this.log('error', `${key} missing or empty`, `Found in config: ${JSON.stringify(config)}`);
                }
            }
        } catch (error) {
            this.log('error', 'Firebase app not initialized', error.message);
        }
    },
    
    // ========================================================================
    // CHECK 3: VAPID Key
    // ========================================================================
    checkVAPIDKey: function() {
        console.log('%n\n🔐 CHECK 3: VAPID Key Configuration', 'color: blue; font-weight: bold');
        
        const vapidMeta = document.querySelector('meta[name="firebase-vapid-key"]');
        if (!vapidMeta) {
            this.log('error', 'VAPID Key meta tag not found', 'Add: <meta name="firebase-vapid-key" content="...">');
            return;
        }
        
        const vapidKey = vapidMeta.getAttribute('content');
        if (!vapidKey) {
            this.log('error', 'VAPID Key meta tag empty', 'Set content attribute with actual VAPID key');
            return;
        }
        
        if (vapidKey === 'YOUR_VAPID_KEY_HERE') {
            this.log('error', 'VAPID Key is placeholder', 'Replace with actual key from Firebase Console');
            return;
        }
        
        if (vapidKey.length < 50) {
            this.log('warning', 'VAPID Key seems short', `Length: ${vapidKey.length} (expected 100+)`);
            return;
        }
        
        this.log('success', 'VAPID Key configured', `Key length: ${vapidKey.length}`);
    },
    
    // ========================================================================
    // CHECK 4: Service Worker
    // ========================================================================
    checkServiceWorker: function() {
        console.log('%n\n⚙️  CHECK 4: Service Worker', 'color: blue; font-weight: bold');
        
        if (!('serviceWorker' in navigator)) {
            this.log('error', 'Service Worker API not supported');
            return;
        }
        
        navigator.serviceWorker.getRegistrations()
            .then(registrations => {
                if (registrations.length === 0) {
                    this.log('warning', 'No service workers registered', 'FCM service worker should be registered');
                } else {
                    this.log('success', `${registrations.length} service worker(s) registered`);
                    registrations.forEach((reg, index) => {
                        console.log(`   [${index + 1}] Scope: ${reg.scope}`);
                    });
                }
            })
            .catch(error => {
                this.log('error', 'Error getting service workers', error.message);
            });
    },
    
    // ========================================================================
    // CHECK 5: Notification Permission
    // ========================================================================
    checkNotificationPermission: function() {
        console.log('%n\n🔔 CHECK 5: Notification Permission', 'color: blue; font-weight: bold');
        
        const permission = Notification.permission;
        
        switch (permission) {
            case 'granted':
                this.log('success', 'Notification permission: GRANTED ✅');
                break;
            case 'denied':
                this.log('error', 'Notification permission: DENIED ❌', 'User blocked notifications. Must reset in Chrome settings.');
                break;
            case 'default':
                this.log('warning', 'Notification permission: NOT ASKED YET', 'Permission dialog will show on first use');
                break;
        }
    },
    
    // ========================================================================
    // CHECK 6: Messaging Instance
    // ========================================================================
    checkMessagingInstance: function() {
        console.log('%n\n📬 CHECK 6: Firebase Messaging Instance', 'color: blue; font-weight: bold');
        
        try {
            const messaging = firebase.messaging();
            if (messaging) {
                this.log('success', 'Firebase Messaging instance created');
            } else {
                this.log('error', 'Firebase Messaging instance is null');
            }
        } catch (error) {
            this.log('error', 'Error getting messaging instance', error.message);
        }
    },
    
    // ========================================================================
    // CHECK 7: CSRF Token
    // ========================================================================
    checkCSRFToken: function() {
        console.log('%n\n🛡️  CHECK 7: CSRF Token (for token registration)', 'color: blue; font-weight: bold');
        
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        if (!csrfMeta) {
            this.log('error', 'CSRF token meta tag not found');
            return;
        }
        
        const csrfToken = csrfMeta.getAttribute('content');
        if (!csrfToken) {
            this.log('error', 'CSRF token is empty');
            return;
        }
        
        this.log('success', 'CSRF token present', `Length: ${csrfToken.length}`);
    },
    
    // ========================================================================
    // CHECK 8: User Authentication
    // ========================================================================
    checkAuth: function() {
        console.log('%n\n👤 CHECK 8: User Authentication', 'color: blue; font-weight: bold');
        
        const userMeta = document.querySelector('meta[name="user-id"]');
        if (!userMeta) {
            this.log('warning', 'user-id meta tag not found', 'Only logged-in users need this');
            return;
        }
        
        const userId = userMeta.getAttribute('content');
        if (userId) {
            this.log('success', 'User authenticated', `User ID: ${userId}`);
        } else {
            this.log('error', 'User ID is empty');
        }
    },
    
    // ========================================================================
    // CHECK 9: API Endpoint
    // ========================================================================
    checkAPIEndpoint: function() {
        console.log('%n\n🌐 CHECK 9: Backend API Availability', 'color: blue; font-weight: bold');
        
        fetch('/api/fcm-tokens', {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            }
        })
        .then(response => {
            if (response.ok) {
                this.log('success', 'API endpoint /api/fcm-tokens is accessible');
                return response.json();
            } else if (response.status === 401) {
                this.log('warning', 'API returned 401 Unauthorized', 'User must be logged in');
                return null;
            } else {
                this.log('error', `API returned ${response.status}`, response.statusText);
                return null;
            }
        })
        .then(data => {
            if (data && data.tokens) {
                this.log('success', `Found ${data.tokens.length} stored FCM token(s)`);
                data.tokens.forEach((token, index) => {
                    const status = token.is_active ? '✅' : '❌';
                    console.log(`   [${index + 1}] ${status} Device: ${token.device_name}, Created: ${token.created_at}`);
                });
            }
        })
        .catch(error => {
            this.log('error', 'Error accessing API endpoint', error.message);
        });
    },
    
    // ========================================================================
    // CHECK 10: FCM Manager
    // ========================================================================
    checkFCMManager: function() {
        console.log('%n\n🎛️  CHECK 10: FCM Manager Availability', 'color: blue; font-weight: bold');
        
        if (typeof window.fcmManager !== 'undefined') {
            this.log('success', 'FCM Manager is available');
            console.log('   Available commands:');
            console.log('   - window.fcmManager.initFCM()');
            console.log('   - window.fcmManager.registerServiceWorker()');
            console.log('   - window.fcmManager.getToken()');
            console.log('   - window.fcmManager.checkPermission()');
            console.log('   - window.fcmManager.testNotification()');
        } else {
            this.log('error', 'FCM Manager not found', 'fcm-init.js may not be loaded');
        }
    },
    
    // ========================================================================
    // Summary Report
    // ========================================================================
    printSummary: function() {
        console.log('%n\n' + '='.repeat(50), 'color: gray');
        console.log('%c📊 DIAGNOSTIC SUMMARY', 'color: green; font-weight: bold; font-size: 14px');
        console.log('%n' + '='.repeat(50), 'color: gray');
        
        const total = this.checks.length;
        const success = this.checks.filter(c => c.status === 'success').length;
        const errors = this.errors.length;
        const warnings = this.warnings.length;
        
        console.log(`Total Checks: ${total}`);
        console.log(`✅ Success: ${success}`);
        console.log(`❌ Errors: ${errors}`);
        console.log(`⚠️  Warnings: ${warnings}`);
        
        if (errors === 0 && warnings === 0) {
            console.log('%c\n✅ ALL CHECKS PASSED! FCM should be working.', 'color: green; font-weight: bold');
            console.log('Try sending a test notification to verify.');
        } else if (errors > 0) {
            console.log('%c\n❌ ERRORS FOUND! See issues above.', 'color: red; font-weight: bold');
            console.log('\nFix errors:');
            this.errors.forEach((err, i) => {
                console.log(`${i + 1}. ${err}`);
            });
        }
        
        if (warnings > 0) {
            console.log('\nWarnings:');
            this.warnings.forEach((warn, i) => {
                console.log(`${i + 1}. ${warn}`);
            });
        }
    }
};

// ============================================================================
// RUN ALL CHECKS
// ============================================================================

diagnostics.checkBrowserSupport();
diagnostics.checkFirebaseConfig();
diagnostics.checkVAPIDKey();
diagnostics.checkServiceWorker();
diagnostics.checkNotificationPermission();
diagnostics.checkMessagingInstance();
diagnostics.checkCSRFToken();
diagnostics.checkAuth();
diagnostics.checkAPIEndpoint();
diagnostics.checkFCMManager();
diagnostics.printSummary();

// ============================================================================
// QUICK REFERENCE COMMANDS
// ============================================================================

console.log('%n\n' + '='.repeat(50), 'color: gray');
console.log('%c💡 QUICK REFERENCE COMMANDS', 'color: blue; font-weight: bold; font-size: 14px');
console.log('%n' + '='.repeat(50), 'color: gray');

console.log(`
// Get current FCM token
await window.fcmManager.getToken()

// Check notification permission
window.fcmManager.checkPermission()

// Request permission (if not already granted)
await window.fcmManager.initFCM()

// Register service worker
await window.fcmManager.registerServiceWorker()

// Test local notification
window.fcmManager.testNotification()

// Get stored tokens from backend
fetch('/api/fcm-tokens').then(r => r.json()).then(d => console.log(d))

// View all meta tags
document.querySelectorAll('meta').forEach(m => console.log(m.name, m.content))

// Clear service workers (if stuck)
navigator.serviceWorker.getRegistrations().then(r => r.forEach(reg => reg.unregister()))
`);

console.log('%c✅ Diagnostics complete. Check results above.', 'color: green; font-weight: bold');
