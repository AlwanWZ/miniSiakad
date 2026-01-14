// FCM Desktop Notification Debugger & Fixer
// Run this in browser console (F12) on any page

console.log('='.repeat(60));
console.log('🔧 FCM DESKTOP NOTIFICATION DEBUGGER');
console.log('='.repeat(60));

// Test 1: Check Firebase
console.log('\n📌 TEST 1: Firebase Initialization');
try {
    if (window.firebase) {
        console.log('✅ Firebase SDK loaded');
        if (firebase.apps.length > 0) {
            console.log('✅ Firebase app initialized');
            console.log('  Project ID:', firebase.app().options.projectId);
        } else {
            console.log('❌ Firebase app NOT initialized');
        }
    } else {
        console.log('❌ Firebase SDK not loaded');
    }
} catch (error) {
    console.error('❌ Error checking Firebase:', error);
}

// Test 2: Check Service Worker
console.log('\n📌 TEST 2: Service Worker');
navigator.serviceWorker.getRegistrations().then(registrations => {
    if (registrations.length > 0) {
        console.log('✅ Service Worker registered');
        registrations.forEach(reg => {
            console.log('  Scope:', reg.scope);
            console.log('  Active:', reg.active ? '✅' : '❌');
            console.log('  Waiting:', reg.waiting ? '⏳ Yes' : 'No');
        });
    } else {
        console.log('❌ No Service Worker registered');
        console.log('   → Check if /firebase-messaging-sw.js exists');
        console.log('   → Check browser console for errors');
    }
}).catch(err => console.error('❌ Error:', err));

// Test 3: Check Notification Permission
console.log('\n📌 TEST 3: Notification Permission');
console.log('  Current status:', Notification.permission);
if (Notification.permission === 'granted') {
    console.log('  ✅ User allowed notifications');
} else if (Notification.permission === 'denied') {
    console.log('  ❌ User blocked notifications');
    console.log('  → Need to reset in browser settings');
} else {
    console.log('  ⏳ User not prompted yet');
    console.log('  → Will request when FCM initializes');
}

// Test 4: Check FCM Token
console.log('\n📌 TEST 4: FCM Token Registration');
if (window.firebase && firebase.messaging) {
    const messaging = firebase.messaging();
    
    messaging.getToken({ vapidKey: 'BSLg1QkHXY1hb4CXnXS4s5m0z0Y1L4z4NzH3O5pX8vX9k2j3R7s8T9u0V1w2X3y4z5A6b7C8d9E0f1G2h3I4' })
        .then(token => {
            if (token) {
                console.log('✅ FCM Token obtained:');
                console.log('  ', token.substring(0, 50) + '...');
                console.log('\n  Checking if registered in database...');
                
                // Check if token is in database
                fetch('/api/fcm-tokens')
                    .then(r => r.json())
                    .then(data => {
                        const isRegistered = data.some(t => t.token === token);
                        if (isRegistered) {
                            console.log('  ✅ Token registered in database');
                        } else {
                            console.log('  ❌ Token NOT in database');
                            console.log('  → Registering now...');
                            registerToken(token);
                        }
                    });
            } else {
                console.log('❌ No FCM Token obtained');
                console.log('  Reasons could be:');
                console.log('  1. User blocked notifications');
                console.log('  2. Browser doesn\'t support FCM');
                console.log('  3. Firebase not initialized');
            }
        })
        .catch(err => console.error('❌ Error getting token:', err));
} else {
    console.log('❌ Firebase Messaging not available');
}

// Test 5: Test Desktop Notification
console.log('\n📌 TEST 5: Manual Desktop Notification Test');
if (Notification.permission === 'granted') {
    try {
        new Notification('✅ Test Notification', {
            body: 'Jika Anda melihat ini, desktop notifications berfungsi!',
            icon: '/favicon.ico',
            badge: '/logo-small.png',
            tag: 'test-notification',
        });
        console.log('✅ Test notification sent to desktop');
    } catch (error) {
        console.error('❌ Error sending notification:', error);
    }
} else if (Notification.permission === 'denied') {
    console.log('❌ Cannot send - notifications blocked by user');
} else {
    console.log('⏳ Requesting permission first...');
    Notification.requestPermission().then(permission => {
        if (permission === 'granted') {
            console.log('✅ Permission granted! Sending test notification...');
            new Notification('✅ Test Notification', {
                body: 'Desktop notifications sekarang aktif!',
                icon: '/favicon.ico',
            });
        }
    });
}

// Helper function: Register token
async function registerToken(token) {
    try {
        const response = await fetch('/api/fcm-tokens/register', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            },
            body: JSON.stringify({
                token: token,
                device_name: navigator.userAgent.substring(0, 100),
            })
        });
        
        if (response.ok) {
            console.log('  ✅ Token registered successfully');
        } else {
            console.log('  ❌ Failed to register token');
            console.log('  Response:', await response.text());
        }
    } catch (error) {
        console.error('  ❌ Error:', error);
    }
}

// Summary
console.log('\n' + '='.repeat(60));
console.log('📋 QUICK FIXES');
console.log('='.repeat(60));
console.log('\n1️⃣  If Service Worker NOT registered:');
console.log('   Check if /public/firebase-messaging-sw.js exists');
console.log('   Check browser console for 404 errors');
console.log('   Hard refresh: Ctrl+Shift+R');

console.log('\n2️⃣  If Permission DENIED:');
console.log('   Chrome: Settings → Privacy → Notifications');
console.log('   Firefox: about:preferences → Privacy → Permissions');
console.log('   Find "localhost:8000" and Reset');

console.log('\n3️⃣  If Token NOT in database:');
console.log('   Run: registerToken(token)');
console.log('   Or reload page to auto-register');

console.log('\n4️⃣  To test FCM from Admin:');
console.log('   1. Go to /admin/fcm/send');
console.log('   2. Send test notification');
console.log('   3. Check desktop for notification');

console.log('\n' + '='.repeat(60));
console.log('💡 USEFUL COMMANDS');
console.log('='.repeat(60));

window.fcmDebug = {
    // View all tokens in browser
    viewTokens: async () => {
        const response = await fetch('/api/fcm-tokens');
        const tokens = await response.json();
        console.table(tokens);
        return tokens;
    },
    
    // Manually request permission
    requestPermission: async () => {
        const permission = await Notification.requestPermission();
        console.log('Permission:', permission);
        return permission;
    },
    
    // Get current token
    getToken: async () => {
        if (firebase.messaging) {
            const token = await firebase.messaging().getToken({ 
                vapidKey: 'BSLg1QkHXY1hb4CXnXS4s5m0z0Y1L4z4NzH3O5pX8vX9k2j3R7s8T9u0V1w2X3y4z5A6b7C8d9E0f1G2h3I4' 
            });
            console.log('Token:', token);
            return token;
        }
    },
    
    // Test notification
    testNotification: () => {
        new Notification('🧪 Test Notification', {
            body: 'This is a test notification',
            icon: '/favicon.ico',
            badge: '/logo-small.png',
            tag: 'test',
            requireInteraction: true,
        });
        console.log('✅ Test notification sent');
    },
    
    // Clear all tokens (use carefully!)
    clearTokens: async () => {
        if (confirm('Hapus semua FCM tokens? Pastikan Anda yakin!')) {
            const tokens = await fcmDebug.viewTokens();
            for (const token of tokens) {
                await fetch(`/api/fcm-tokens/${token.id}`, { method: 'DELETE' });
            }
            console.log('✅ All tokens cleared');
        }
    }
};

console.log('\n✅ Available commands:');
console.log('   fcmDebug.viewTokens()');
console.log('   fcmDebug.getToken()');
console.log('   fcmDebug.testNotification()');
console.log('   fcmDebug.requestPermission()');
console.log('   fcmDebug.clearTokens()');
console.log('\n' + '='.repeat(60));
