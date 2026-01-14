// ==========================================
// Bootstrap - Initialize CSRF & Axios
// ==========================================

// Set CSRF token globally
(function() {
    const token = document.querySelector('meta[name="csrf-token"]');
    if (token) {
        const csrfToken = token.getAttribute('content');
        window.csrfToken = csrfToken;
        
        // Set default headers for fetch API
        window.defaultFetchHeaders = {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        };
        
        console.log('✓ Bootstrap: CSRF token loaded');
    } else {
        console.error('✗ Bootstrap: CSRF token not found in meta tag!');
    }
})();

console.log('✓ Bootstrap initialized');
