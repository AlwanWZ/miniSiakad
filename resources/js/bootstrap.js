import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Set CSRF token from meta tag
const token = document.querySelector('meta[name="csrf-token"]');
if (token) {
    const csrfToken = token.getAttribute('content');
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
    console.log('✓ Axios initialized with CSRF token:', csrfToken.substring(0, 20) + '...');
} else {
    console.error('✗ CSRF token not found in meta tag!');
}

console.log('✓ Axios global object available:', typeof window.axios);
