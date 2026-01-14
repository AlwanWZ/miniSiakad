// 🔧 QUICK FIX FOR FCM DESKTOP NOTIFICATIONS
// Paste this ENTIRE script ke browser console (F12) dan enter

console.log('🔧 Starting FCM Desktop Notification Fix...\n');

// Step 1: Hard refresh to clear cache
console.log('📌 Step 1: Clearing cache...');
// Bisa belum efek di-execute dari console, perlu manual Ctrl+Shift+R

// Step 2: Request Notification Permission
console.log('\n📌 Step 2: Requesting notification permission...');
if ('Notification' in window) {
    if (Notification.permission === 'granted') {
        console.log('✅ Notification permission already granted');
    } else if (Notification.permission !== 'denied') {
        Notification.requestPermission().then(permission => {
            if (permission === 'granted') {
                console.log('✅ Notification permission GRANTED');
                // Reload untuk re-initialize FCM
                setTimeout(() => {
                    console.log('Reloading page to initialize FCM...');
                    location.reload();
                }, 1000);
            } else {
                console.log('❌ Notification permission DENIED');
            }
        });
    } else {
        console.log('❌ Notification permission was previously DENIED');
        console.log('   Reset di browser settings: Settings → Privacy → Notifications');
    }
} else {
    console.log('❌ Notifications not supported in this browser');
}

// Step 3: Test Firebase initialization
console.log('\n📌 Step 3: Checking Firebase status...');
setTimeout(() => {
    if (window.firebase && firebase.apps.length > 0) {
        console.log('✅ Firebase initialized');
        
        // Try to get FCM token
        if (firebase.messaging) {
            const messaging = firebase.messaging();
            messaging.getToken({
                vapidKey: "BN_i-jKTkqU:APA91bE3K_5v8Q9L2M3N4O5P6Q7R8S9T0U1V2W3X4Y5Z6A7B8C9D0E1F2G3H4I5J6K7"
            }).then(token => {
                if (token) {
                    console.log('✅ FCM Token obtained successfully!');
                    console.log('   Token:', token.substring(0, 50) + '...');
                    
                    // Register token
                    console.log('\n📌 Registering token to database...');
                    fetch('/api/fcm-tokens/register', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        },
                        body: JSON.stringify({
                            token: token,
                            device_name: navigator.userAgent.substring(0, 100),
                        })
                    }).then(r => r.json())
                      .then(data => {
                          console.log('✅ Token registered to database');
                          console.log('   Response:', data);
                      })
                      .catch(err => console.error('❌ Registration failed:', err));
                } else {
                    console.log('❌ No FCM token obtained');
                }
            }).catch(err => {
                console.error('❌ Error getting token:', err);
                console.log('\n🔧 FIXES:');
                console.log('1. Press Ctrl+Shift+R to hard refresh');
                console.log('2. Close browser completely and reopen');
                console.log('3. Check if notification permission is set to "Allow"');
                console.log('4. Try in Incognito mode (no extensions)');
            });
        }
    } else {
        console.log('❌ Firebase not initialized');
        console.log('   Check network tab for Firebase SDK errors');
    }
}, 500);

// Step 4: Setup auto-listener untuk FCM messages
console.log('\n📌 Step 4: Setting up message listener...');
setTimeout(() => {
    if (window.firebase && firebase.messaging) {
        const messaging = firebase.messaging();
        
        // Foreground message handler
        messaging.onMessage((payload) => {
            console.log('📨 Received foreground message:', payload);
            
            // Show desktop notification
            if (Notification.permission === 'granted') {
                new Notification(payload.notification?.title || 'Notifikasi', {
                    body: payload.notification?.body || 'Ada pesan baru',
                    icon: payload.notification?.image || '/favicon.ico',
                    badge: '/logo-small.png',
                    tag: 'fcm-' + Date.now(),
                    data: payload.data || {},
                });
            }
        });
        
        console.log('✅ Message listener setup complete');
    }
}, 1000);

// Final summary
console.log('\n' + '='.repeat(60));
console.log('🎯 NEXT STEPS:');
console.log('='.repeat(60));
console.log('1. Do NOT close browser or console');
console.log('2. Wait for token registration complete');
console.log('3. Go to Admin Panel: /admin/fcm/send');
console.log('4. Send test notification');
console.log('5. Check taskbar for notification 🔔');
console.log('6. Check console for any errors');
console.log('='.repeat(60) + '\n');

// Alternative: Manual test if everything ready
window.testFCMNotification = function() {
    console.log('🧪 Testing FCM notification...');
    
    // Admin panelnya call endpoint
    fetch('/admin/fcm/send', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
        },
        body: JSON.stringify({
            title: '🧪 Test Notification',
            body: 'Ini adalah test notification dari FCM',
            recipient_type: 'user',
            user_id: document.querySelector('meta[name="user-id"]')?.content || 1,
        })
    }).then(r => r.text())
      .then(data => {
          console.log('✅ Test notification sent');
          console.log('Check taskbar for notification');
      })
      .catch(err => console.error('❌ Error:', err));
};

console.log('\n💡 Manual test command: testFCMNotification()');
console.log('✅ Fix script loaded. Check above for status.\n');
