// Console Test Script for Notification Center
// Paste this in browser console (F12 → Console tab) to test

console.log('%c🔔 NOTIFICATION CENTER TEST SCRIPT', 'color: blue; font-size: 16px; font-weight: bold;');
console.log('%c========================================', 'color: blue; font-size: 12px;');

// Test 1: Check if notification dropdown exists
console.log('\n🔍 Test 1: Checking notification dropdown...');
const dropdown = document.getElementById('notificationDropdown');
if (dropdown) {
    console.log('✅ Notification dropdown found');
    console.log('   Display:', dropdown.style.display || 'hidden');
} else {
    console.error('❌ Notification dropdown NOT found');
}

// Test 2: Check if bell button exists
console.log('\n🔍 Test 2: Checking bell button...');
const bellBtn = document.getElementById('notificationBellBtn');
if (bellBtn) {
    console.log('✅ Bell button found');
    console.log('   Click to toggle:', bellBtn.onclick ? 'Yes' : 'No');
} else {
    console.error('❌ Bell button NOT found');
}

// Test 3: Check if badge exists
console.log('\n🔍 Test 3: Checking notification badge...');
const badge = document.getElementById('notificationBadge');
if (badge) {
    console.log('✅ Badge element found');
    console.log('   Display:', badge.style.display);
    console.log('   Count:', document.getElementById('notificationCount')?.textContent);
} else {
    console.error('❌ Badge element NOT found');
}

// Test 4: Check API endpoint
console.log('\n🔍 Test 4: Testing API endpoint...');
fetch('/api/notifications/unread-count', {
    method: 'GET',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    }
})
.then(res => res.json())
.then(data => {
    console.log('✅ API endpoint /api/notifications/unread-count works');
    console.log('   Unread count:', data.count);
})
.catch(err => {
    console.error('❌ API endpoint error:', err);
});

// Test 5: Check notification list endpoint
console.log('\n🔍 Test 5: Testing notification list endpoint...');
fetch('/api/notifications/list', {
    method: 'GET',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    }
})
.then(res => res.json())
.then(data => {
    console.log('✅ API endpoint /api/notifications/list works');
    console.log('   Total notifications:', data.length);
    if (data.length > 0) {
        console.log('   Latest notification:');
        console.log('   - Title:', data[0].title);
        console.log('   - Type:', data[0].type);
        console.log('   - Read:', data[0].read);
    }
})
.catch(err => {
    console.error('❌ API endpoint error:', err);
});

// Test 6: Check if functions exist
console.log('\n🔍 Test 6: Checking notification functions...');
console.log(typeof window.toggleNotificationDropdown === 'function' ? '✅ toggleNotificationDropdown exists' : '❌ toggleNotificationDropdown missing');
console.log(typeof window.loadNotifications === 'function' ? '✅ loadNotifications exists' : '❌ loadNotifications missing');
console.log(typeof window.renderNotifications === 'function' ? '✅ renderNotifications exists' : '❌ renderNotifications missing');
console.log(typeof window.viewNotification === 'function' ? '✅ viewNotification exists' : '❌ viewNotification missing');
console.log(typeof window.deleteNotification === 'function' ? '✅ deleteNotification exists' : '❌ deleteNotification missing');
console.log(typeof window.markAllAsRead === 'function' ? '✅ markAllAsRead exists' : '❌ markAllAsRead missing');
console.log(typeof window.updateNotificationBadge === 'function' ? '✅ updateNotificationBadge exists' : '❌ updateNotificationBadge missing');

// Test 7: Check dark mode
console.log('\n🔍 Test 7: Checking dark mode...');
const htmlElement = document.documentElement;
const isDarkMode = htmlElement.classList.contains('dark-mode');
console.log('✅ Dark mode status:', isDarkMode ? 'ON' : 'OFF');

// Test 8: Manual toggle test
console.log('\n🔍 Test 8: Manual tests you can run...');
console.log('%cRun these commands in console:', 'color: green; font-weight: bold;');
console.log('1. toggleNotificationDropdown()     - Toggle dropdown');
console.log('2. loadNotifications()              - Load notifications');
console.log('3. updateNotificationBadge()        - Update badge count');
console.log('4. markAllAsRead()                  - Mark all as read');
console.log('5. deleteNotification(ID)           - Delete by ID');
console.log('6. viewNotification(ID)             - View notification');

// Summary
console.log('\n' + '='.repeat(50));
console.log('%c✅ TEST COMPLETED', 'color: green; font-size: 14px; font-weight: bold;');
console.log('='.repeat(50));
console.log('\n📝 NEXT STEPS:');
console.log('1. Click the bell icon 🔔 to open dropdown');
console.log('2. Check if notifications load properly');
console.log('3. Click a notification to mark as read');
console.log('4. Check if badge count updates');
console.log('5. Try dark mode (click moon icon)');

// Quick function to test notification manually
window.testNotification = function() {
    console.log('%c🔔 Simulating notification test...', 'color: blue; font-weight: bold;');
    
    // Simulate a notification in dropdown
    const testData = [
        {
            id: 999,
            title: 'Test Notifikasi',
            message: 'Ini adalah notifikasi test untuk memverifikasi notification center berfungsi dengan baik',
            type: 'system',
            read: false,
            created_at: new Date().toISOString(),
            related_url: '/dashboard'
        }
    ];
    
    console.log('Notification data:', testData);
    window.renderNotifications(testData);
    
    // Show dropdown
    const dropdown = document.getElementById('notificationDropdown');
    if (dropdown) {
        dropdown.style.display = 'block';
        console.log('✅ Dropdown opened with test notification');
    }
};

console.log('\n💡 BONUS: Run testNotification() to see test notification in dropdown');
