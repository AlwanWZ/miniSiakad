// ✅ FCM Comprehensive Diagnostic & Fix Tool
// Paste this in browser console (F12) to diagnose FCM issues

console.clear();
console.log('%c🔧 FCM DIAGNOSTIC TOOL - MULAI DIAGNOSIS', 'color: blue; font-size: 16px; font-weight: bold;');
console.log('=====================================\n');

// ============================================
// 1. CHECK NOTIFICATION PERMISSION
// ============================================
console.log('%c1️⃣ CEK PERMISSION NOTIFIKASI', 'color: green; font-size: 14px; font-weight: bold;');
console.log('-----------------------------------');

if ('Notification' in window) {
    console.log('✅ Notification API tersedia');
    console.log('📍 Status:', Notification.permission);
    
    if (Notification.permission === 'default') {
        console.warn('⚠️ MASALAH: Belum menerima permission');
        console.log('💡 SOLUSI: Klik tombol "Allow" di browser');
        console.log('   Atau: Settings → Privacy → Notifications → Izinkan');
        
        // Auto request permission
        console.log('\n🔔 Meminta permission...');
        Notification.requestPermission().then(permission => {
            console.log('📍 Permission result:', permission);
            if (permission === 'granted') {
                console.log('✅ Permission DITERIMA!');
            } else {
                console.error('❌ Permission DITOLAK');
            }
        });
    } else if (Notification.permission === 'granted') {
        console.log('✅ Permission GRANTED');
    } else if (Notification.permission === 'denied') {
        console.error('❌ Permission DENIED');
        console.error('⚠️ MASALAH: Notifikasi sudah ditolak');
        console.log('💡 SOLUSI: Buka Settings → Privacy → Notifications');
        console.log('         Hapus block untuk localhost');
    }
} else {
    console.error('❌ Notification API TIDAK tersedia');
}

// ============================================
// 2. CHECK SERVICE WORKER
// ============================================
console.log('\n%c2️⃣ CEK SERVICE WORKER', 'color: green; font-size: 14px; font-weight: bold;');
console.log('-----------------------------------');

if ('serviceWorker' in navigator) {
    console.log('✅ Service Worker API tersedia');
    
    navigator.serviceWorker.getRegistrations().then(registrations => {
        if (registrations.length > 0) {
            console.log(`✅ ${registrations.length} Service Worker terdaftar:`);
            registrations.forEach((reg, idx) => {
                console.log(`   [${idx + 1}] ${reg.scope}`);
                console.log(`       Active: ${reg.active ? '✅' : '❌'}`);
            });
        } else {
            console.error('❌ MASALAH: Tidak ada Service Worker terdaftar');
            console.log('💡 SOLUSI: Reload halaman (F5)');
            console.log('         Atau hard refresh (Ctrl+Shift+R)');
        }
    });
    
    // Check firebase-messaging-sw.js specifically
    fetch('/firebase-messaging-sw.js')
        .then(res => {
            if (res.ok) {
                console.log('✅ firebase-messaging-sw.js dapat diakses');
            } else {
                console.error('❌ firebase-messaging-sw.js returns:', res.status);
            }
        })
        .catch(err => {
            console.error('❌ firebase-messaging-sw.js ERROR:', err);
        });
} else {
    console.error('❌ Service Worker API TIDAK tersedia');
}

// ============================================
// 3. CHECK FIREBASE
// ============================================
console.log('\n%c3️⃣ CEK FIREBASE', 'color: green; font-size: 14px; font-weight: bold;');
console.log('-----------------------------------');

if (typeof firebase !== 'undefined') {
    console.log('✅ Firebase library loaded');
    
    try {
        const app = firebase.app();
        console.log('✅ Firebase app initialized');
        console.log('   Project ID:', app.options.projectId);
        
        if (firebase.messaging) {
            console.log('✅ Firebase Messaging tersedia');
        } else {
            console.error('❌ Firebase Messaging TIDAK tersedia');
        }
    } catch (error) {
        console.error('❌ Firebase error:', error.message);
    }
} else {
    console.error('❌ Firebase TIDAK loaded');
    console.log('💡 SOLUSI: Periksa apakah <script> Firebase ada di HTML');
}

// ============================================
// 4. CHECK FCM TOKEN
// ============================================
console.log('\n%c4️⃣ CEK FCM TOKEN', 'color: green; font-size: 14px; font-weight: bold;');
console.log('-----------------------------------');

const storedToken = localStorage.getItem('fcm_token');
const storedTs = localStorage.getItem('fcm_token_timestamp');

if (storedToken) {
    console.log('✅ FCM token tersimpan di localStorage');
    console.log(`   Token: ${storedToken.substring(0, 30)}...`);
    if (storedTs) {
        console.log(`   Stored at: ${new Date(parseInt(storedTs)).toLocaleString()}`);
    }
} else {
    console.warn('⚠️ MASALAH: Tidak ada FCM token tersimpan');
    console.log('💡 SOLUSI: fcm-registration.js harus dijalankan');
}

// ============================================
// 5. CHECK FCM REGISTRATION FILE
// ============================================
console.log('\n%c5️⃣ CEK FCM REGISTRATION', 'color: green; font-size: 14px; font-weight: bold;');
console.log('-----------------------------------');

fetch('/js/fcm-registration.js')
    .then(res => {
        if (res.ok) {
            console.log('✅ fcm-registration.js dapat diakses');
            return res.text();
        } else {
            throw new Error(`HTTP ${res.status}`);
        }
    })
    .then(content => {
        if (content.includes('Notification.requestPermission')) {
            console.log('✅ fcm-registration.js berisi permission request');
        }
        if (content.includes('messaging.getToken')) {
            console.log('✅ fcm-registration.js berisi getToken call');
        }
    })
    .catch(err => {
        console.error('❌ fcm-registration.js ERROR:', err);
    });

// ============================================
// 6. TEST NOTIFICATION
// ============================================
console.log('\n%c6️⃣ TEST NOTIFIKASI DESKTOP', 'color: green; font-size: 14px; font-weight: bold;');
console.log('-----------------------------------');

if (Notification.permission === 'granted') {
    console.log('🔔 Mengirim test notification...');
    new Notification('Test Notification', {
        body: 'Jika Anda melihat ini di desktop, notifikasi BERFUNGSI! ✅',
        icon: '🔔',
        tag: 'test-notification'
    });
    console.log('✅ Test notification dikirim');
    console.log('   Periksa taskbar Windows');
} else {
    console.warn('⚠️ Tidak bisa test notification (permission belum granted)');
}

// ============================================
// 7. CHECK API ENDPOINTS
// ============================================
console.log('\n%c7️⃣ CEK API ENDPOINTS', 'color: green; font-size: 14px; font-weight: bold;');
console.log('-----------------------------------');

Promise.all([
    fetch('/api/notifications').then(r => r.status),
    fetch('/api/user').then(r => r.status),
    fetch('/api/fcm-token').then(r => r.status).catch(e => 'N/A')
]).then(([notifStatus, userStatus, tokenStatus]) => {
    console.log(`API /api/notifications: ${notifStatus === 200 ? '✅' : '❌'} ${notifStatus}`);
    console.log(`API /api/user: ${userStatus === 200 ? '✅' : '❌'} ${userStatus}`);
    console.log(`API /api/fcm-token: ${tokenStatus === 200 ? '✅' : '❌'} ${tokenStatus}`);
});

// ============================================
// 8. SUMMARY & RECOMMENDATIONS
// ============================================
console.log('\n%c📊 SUMMARY & REKOMENDASI', 'color: purple; font-size: 14px; font-weight: bold;');
console.log('=====================================');

const checks = {
    notification_api: 'Notification' in window,
    service_worker: 'serviceWorker' in navigator,
    firebase_loaded: typeof firebase !== 'undefined',
    fcm_token: localStorage.getItem('fcm_token') !== null,
    permission_granted: Notification.permission === 'granted'
};

console.log('\nStatus Checklist:');
Object.entries(checks).forEach(([key, value]) => {
    console.log(`${value ? '✅' : '❌'} ${key}`);
});

const allOk = Object.values(checks).every(v => v);

if (allOk) {
    console.log('\n✅ SEMUA CHECKS BERHASIL!');
    console.log('Notifikasi seharusnya berfungsi. Coba buat task/announcement.');
} else {
    console.log('\n⚠️ ADA YANG BELUM BENAR. Lihat masalah di atas.');
    console.log('\n💡 SOLUSI CEPAT:');
    console.log('1. Hard refresh: Ctrl+Shift+R (3 kali)');
    console.log('2. Klik "Allow" ketika diminta permission');
    console.log('3. Tunggu 2 detik untuk firebase initialize');
    console.log('4. Buka DevTools → Application → Service Workers');
    console.log('5. Pastikan firebase-messaging-sw.js aktif');
}

console.log('\n=====================================\n');

// ============================================
// HELPER FUNCTIONS
// ============================================
window.fcmDiagnostic = {
    // Clear everything and start fresh
    reset: function() {
        console.log('🔄 Resetting FCM...');
        localStorage.removeItem('fcm_token');
        localStorage.removeItem('fcm_token_timestamp');
        sessionStorage.clear();
        
        // Unregister service workers
        navigator.serviceWorker.getRegistrations().then(registrations => {
            registrations.forEach(reg => {
                reg.unregister();
                console.log('🗑️ Unregistered:', reg.scope);
            });
        });
        
        console.log('✅ Reset selesai. Reload halaman sekarang.');
        console.log('   Manual refresh: F5 atau Ctrl+R');
        console.log('   Hard refresh: Ctrl+Shift+R');
    },
    
    // Request permission
    requestPermission: function() {
        console.log('🔔 Requesting notification permission...');
        Notification.requestPermission().then(permission => {
            console.log('📍 Result:', permission);
            if (permission === 'granted') {
                console.log('✅ Permission granted!');
                // Test notification
                new Notification('Permission Granted!', {
                    body: 'Notifikasi desktop sekarang aktif ✅'
                });
            }
        });
    },
    
    // Get current status
    status: function() {
        console.log('%c📊 CURRENT FCM STATUS', 'color: blue; font-weight: bold;');
        console.log('Notification API:', 'Notification' in window ? '✅' : '❌');
        console.log('Service Worker:', 'serviceWorker' in navigator ? '✅' : '❌');
        console.log('Firebase:', typeof firebase !== 'undefined' ? '✅' : '❌');
        console.log('FCM Token:', localStorage.getItem('fcm_token') ? '✅' : '❌');
        console.log('Permission:', Notification.permission);
    },
    
    // Manual test
    testNotification: function(title = 'Test Notifikasi', body = 'Jika Anda lihat ini, desktop notifikasi bekerja! ✅') {
        if (Notification.permission === 'granted') {
            new Notification(title, {
                body: body,
                icon: '🔔'
            });
            console.log('✅ Test notification sent');
        } else {
            console.error('❌ Permission not granted');
        }
    }
};

console.log('%c💡 AVAILABLE COMMANDS', 'color: orange; font-weight: bold;');
console.log('fcmDiagnostic.reset() - Reset semua FCM dan localStorage');
console.log('fcmDiagnostic.requestPermission() - Request permission baru');
console.log('fcmDiagnostic.status() - Check status saat ini');
console.log('fcmDiagnostic.testNotification() - Kirim test notification');
