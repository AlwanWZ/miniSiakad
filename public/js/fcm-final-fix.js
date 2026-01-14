// 🔧 FCM FINAL FIX SCRIPT - Clear Cache & Hard Initialize
// Paste ini di console untuk fix final FCM issues

console.clear();
console.log('%c🔧 FCM FINAL FIX - CACHE CLEAR & REINIT', 'color: red; font-size: 16px; font-weight: bold;');

// Step 1: Clear all storage
console.log('\n1️⃣ Clearing all storage...');
localStorage.clear();
sessionStorage.clear();
console.log('✅ Storage cleared');

// Step 2: Unregister all Service Workers
console.log('\n2️⃣ Unregistering old Service Workers...');
navigator.serviceWorker.getRegistrations().then(regs => {
    regs.forEach(reg => {
        reg.unregister();
        console.log(`   ✅ Unregistered: ${reg.scope}`);
    });
    console.log(`Total unregistered: ${regs.length}`);
});

// Step 3: Clear caches
console.log('\n3️⃣ Clearing application caches...');
if (window.caches) {
    caches.keys().then(names => {
        names.forEach(name => {
            caches.delete(name);
            console.log(`   ✅ Deleted cache: ${name}`);
        });
    });
}

// Step 4: Wait and reload
console.log('\n4️⃣ Reloading page in 2 seconds...');
console.log('=====================================');
console.log('AFTER RELOAD:');
console.log('1. Wait 3 seconds for SW to register');
console.log('2. Check for "Allow" permission dialog');
console.log('3. Click "Allow"');
console.log('4. Wait 5 seconds for Firebase init');
console.log('5. Check console for FCM ready message');
console.log('6. Try creating a task');
console.log('=====================================');

setTimeout(() => {
    console.log('🔄 Hard reloading now...');
    location.reload(true);
}, 2000);
