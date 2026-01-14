// Console Test Script for Calendar Modal
// Paste this in browser console (F12) to test

// Test 1: Check if global modal exists
console.log('🔍 Test 1: Checking if global calendar modal exists...');
const modal = document.getElementById('globalCalendarModal');
console.log(modal ? '✅ Global calendar modal found' : '❌ Global calendar modal NOT found');

// Test 2: Check if functions are available
console.log('\n🔍 Test 2: Checking if functions are available...');
console.log(typeof window.openGlobalCalendarModal === 'function' ? '✅ openGlobalCalendarModal exists' : '❌ openGlobalCalendarModal missing');
console.log(typeof window.closeGlobalCalendarModal === 'function' ? '✅ closeGlobalCalendarModal exists' : '❌ closeGlobalCalendarModal missing');
console.log(typeof window.previousMonthGlobal === 'function' ? '✅ previousMonthGlobal exists' : '❌ previousMonthGlobal missing');
console.log(typeof window.nextMonthGlobal === 'function' ? '✅ nextMonthGlobal exists' : '❌ nextMonthGlobal missing');

// Test 3: Try opening modal
console.log('\n🔍 Test 3: Trying to open calendar modal...');
try {
    const result = window.openGlobalCalendarModal();
    console.log(result ? '✅ Modal opened successfully' : '❌ Modal open returned false');
} catch (error) {
    console.error('❌ Error opening modal:', error);
}

// Test 4: Check navbar button
console.log('\n🔍 Test 4: Checking navbar calendar button...');
const navBtn = document.querySelector('button[onclick*="openGlobalCalendarModal"]');
console.log(navBtn ? '✅ Navbar calendar button found' : '❌ Navbar calendar button NOT found');

// Test 5: Check Tasks and KHS clickable elements
console.log('\n🔍 Test 5: Checking navbar links...');
const tasksDiv = document.querySelector('div[onclick*="tasks"]');
const khsLink = document.querySelector('a[href*="khs"]');
console.log(tasksDiv ? '✅ Tasks element found' : '❌ Tasks element NOT found');
console.log(khsLink ? '✅ KHS link found' : '❌ KHS link NOT found');

// Test 6: API connectivity
console.log('\n🔍 Test 6: Testing API connectivity...');
fetch('/api/marked-dates')
    .then(res => res.json())
    .then(data => {
        console.log('✅ API /api/marked-dates is accessible');
        console.log('📊 Marked dates:', data);
    })
    .catch(err => {
        console.error('❌ API error:', err);
    });

// Test 7: Summary
console.log('\n' + '='.repeat(50));
console.log('✅ ALL TESTS COMPLETED - Check above for results');
console.log('='.repeat(50));

// Quick commands for manual testing
console.log('\n💡 Quick test commands:');
console.log('  • openGlobalCalendarModal() - Open modal');
console.log('  • closeGlobalCalendarModal() - Close modal');
console.log('  • document.getElementById("globalCalendarModal").style.display - Check visibility');
