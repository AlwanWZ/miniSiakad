// 🔧 FCM AUTO-FIX & RECOVERY SCRIPT
// Paste ini di console (F12) untuk auto-repair semua FCM issues

console.clear();
console.log('%c🚀 FCM AUTO-FIX SCRIPT', 'color: red; font-size: 16px; font-weight: bold;');
console.log('Attempting automatic recovery...\n');

let fixReport = {
    timestamp: new Date().toLocaleString(),
    fixes: [],
    issues: []
};

// ============================================
// FIX 1: Permission
// ============================================
console.log('🔄 [FIX 1] Requesting Notification Permission...');
if ('Notification' in window) {
    Notification.requestPermission().then(permission => {
        if (permission === 'granted') {
            console.log('✅ [FIX 1] Permission GRANTED');
            fixReport.fixes.push('Permission: granted');
            
            // Send test notification
            new Notification('✅ FCM Connected!', {
                body: 'Notification system is working! Notifikasi desktop berhasil aktif!',
                icon: '🔔',
                tag: 'fcm-fix-test'
            });
        } else {
            console.error('❌ [FIX 1] Permission DENIED');
            fixReport.issues.push('Permission: ' + permission);
        }
    });
} else {
    console.error('❌ [FIX 1] Notification API not available');
    fixReport.issues.push('Notification API not available');
}

// ============================================
// FIX 2: Clear LocalStorage & Reset
// ============================================
console.log('\n🔄 [FIX 2] Clearing LocalStorage...');
try {
    const oldToken = localStorage.getItem('fcm_token');
    localStorage.removeItem('fcm_token');
    localStorage.removeItem('fcm_token_timestamp');
    localStorage.removeItem('fcm_notification_shown');
    sessionStorage.clear();
    console.log('✅ [FIX 2] Storage cleared');
    fixReport.fixes.push('Storage cleared');
} catch (e) {
    console.error('❌ [FIX 2] Error clearing storage:', e);
    fixReport.issues.push('Storage clear error: ' + e.message);
}

// ============================================
// FIX 3: Unregister Old Service Workers
// ============================================
console.log('\n🔄 [FIX 3] Unregistering old Service Workers...');
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.getRegistrations().then(registrations => {
        registrations.forEach(reg => {
            reg.unregister();
            console.log(`   ✅ Unregistered: ${reg.scope}`);
        });
        
        if (registrations.length > 0) {
            console.log(`✅ [FIX 3] ${registrations.length} SW unregistered`);
            fixReport.fixes.push(`Service Workers: ${registrations.length} unregistered`);
        } else {
            console.log('ℹ️  [FIX 3] No old Service Workers found');
        }
        
        // Now reload to register fresh
        console.log('\n🔄 Reloading page for fresh Service Worker registration...');
        setTimeout(() => {
            location.reload(true); // Hard reload
        }, 1000);
    });
} else {
    console.error('❌ Service Worker not supported');
}

// ============================================
// FIX 4: Load FCM Registration
// ============================================
console.log('\n🔄 [FIX 4] Loading FCM Registration Script...');
setTimeout(() => {
    try {
        let script = document.createElement('script');
        script.src = '/js/fcm-registration.js?v=' + Date.now(); // Cache bust
        script.async = true;
        script.onload = () => {
            console.log('✅ [FIX 4] fcm-registration.js loaded');
            fixReport.fixes.push('FCM registration script loaded');
        };
        script.onerror = () => {
            console.error('❌ [FIX 4] fcm-registration.js failed to load');
            fixReport.issues.push('FCM registration script load failed');
        };
        document.head.appendChild(script);
    } catch (e) {
        console.error('❌ [FIX 4] Error loading FCM registration:', e);
        fixReport.issues.push('FCM load error: ' + e.message);
    }
}, 2000);

// ============================================
// WAIT & VERIFY
// ============================================
console.log('\n⏳ Waiting for registration to complete (3 seconds)...');

setTimeout(() => {
    console.log('\n%c📊 VERIFICATION REPORT', 'color: blue; font-weight: bold;');
    console.log('=====================================\n');
    
    // Check 1: Permission
    console.log('1. Notification Permission:');
    console.log(`   Status: ${Notification.permission}`);
    if (Notification.permission === 'granted') {
        console.log('   ✅ PASS');
    } else {
        console.log('   ⚠️ NEEDS ATTENTION');
    }
    
    // Check 2: Service Worker
    console.log('\n2. Service Worker:');
    navigator.serviceWorker.getRegistrations().then(regs => {
        if (regs.length > 0) {
            console.log(`   Registered: ${regs.length}`);
            regs.forEach(reg => console.log(`   ✅ ${reg.scope}`));
        } else {
            console.log('   ⚠️ No Service Workers found');
        }
    });
    
    // Check 3: Firebase
    console.log('\n3. Firebase:');
    if (typeof firebase !== 'undefined') {
        console.log('   ✅ Loaded');
        try {
            firebase.app();
            console.log('   ✅ Initialized');
        } catch (e) {
            console.log('   ❌ Not initialized');
        }
    } else {
        console.log('   ❌ Not loaded');
    }
    
    // Check 4: FCM Token
    console.log('\n4. FCM Token:');
    const token = localStorage.getItem('fcm_token');
    if (token) {
        console.log(`   ✅ Found: ${token.substring(0, 30)}...`);
    } else {
        console.log('   ⏳ Waiting for token (may appear shortly)');
    }
    
    // Check 5: API
    console.log('\n5. API Endpoints:');
    fetch('/api/notifications', { method: 'OPTIONS' }).then(r => {
        console.log(`   Notifications: ${r.status === 200 || r.status === 204 ? '✅' : '❌'}`);
    }).catch(e => console.log('   Notifications: ❌ Error'));
    
    console.log('\n=====================================');
    console.log('✅ Auto-fix complete!');
    console.log('\nNext steps:');
    console.log('1. Wait 3-5 seconds for FCM to initialize');
    console.log('2. Check if "Allow" permission dialog appears');
    console.log('3. Run: fcmDiagnostic.testNotification()');
    console.log('4. Create a task and watch for 🔔 notification');
    
}, 5000);

// ============================================
// EMERGENCY RESET FUNCTION
// ============================================
window.fcmEmergencyReset = function() {
    console.log('%c🚨 EMERGENCY RESET', 'color: red; font-weight: bold;');
    
    // Step 1: Clear everything
    console.log('Step 1: Clearing all storage...');
    localStorage.clear();
    sessionStorage.clear();
    
    // Step 2: Unregister SWs
    console.log('Step 2: Unregistering Service Workers...');
    navigator.serviceWorker.getRegistrations().then(regs => {
        regs.forEach(reg => reg.unregister());
    });
    
    // Step 3: Clear cache if possible
    console.log('Step 3: Clearing application cache...');
    if (window.caches) {
        caches.keys().then(names => {
            names.forEach(name => caches.delete(name));
        });
    }
    
    console.log('✅ Emergency reset complete!');
    console.log('🔄 NOW: Do these steps:');
    console.log('  1. Close this browser window completely');
    console.log('  2. Clear browser cache: Ctrl+Shift+Delete');
    console.log('  3. Reopen browser');
    console.log('  4. Go to app URL');
    console.log('  5. Click "Allow" for notifications');
};

console.log('\n💡 Emergency command available:');
console.log('   fcmEmergencyReset()');

// ============================================
// FINAL INSTRUCTIONS
// ============================================
console.log('\n%c✅ AUTO-FIX COMPLETE', 'color: green; font-size: 14px; font-weight: bold;');
console.log('=====================================');
console.log('The page will reload now to register new Service Worker');
console.log('When page reloads:');
console.log('1. Click "Allow" if permission dialog appears');
console.log('2. Wait 3-5 seconds for Firebase to initialize');
console.log('3. Check console for "FCM ready" message');
console.log('4. Try creating a task to test notification');
console.log('=====================================');
