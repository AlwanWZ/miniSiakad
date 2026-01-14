/**
 * Firebase Connectivity Test - Client Side
 * Gunakan di browser console untuk test koneksi Firebase
 */

class FirebaseConnectivityTest {
    constructor() {
        this.apiBase = window.location.origin;
        this.token = this.getAuthToken();
        this.results = {
            timestamp: new Date().toISOString(),
            checks: {}
        };
    }

    /**
     * Get auth token dari localStorage
     */
    getAuthToken() {
        return localStorage.getItem('auth_token') || 
               sessionStorage.getItem('auth_token') ||
               null;
    }

    /**
     * Test 1: Check token availability
     */
    async testToken() {
        this.results.checks.token = {
            exists: !!this.token,
            token_preview: this.token ? this.token.substring(0, 20) + '...' : null
        };

        if (!this.token) {
            console.warn('⚠️ No auth token found. Login first!');
            return false;
        }

        console.log('✅ Auth token found');
        return true;
    }

    /**
     * Test 2: Check localStorage cache
     */
    testLocalStorage() {
        const calendarCache = localStorage.getItem('calendar_events_cache');
        const cacheTimestamp = localStorage.getItem('calendar_cache_timestamp');

        this.results.checks.localStorage = {
            calendar_cache_exists: !!calendarCache,
            cache_timestamp: cacheTimestamp,
            cache_size: calendarCache ? calendarCache.length : 0,
            cache_age_minutes: this.getCacheAge(cacheTimestamp)
        };

        if (calendarCache) {
            try {
                const parsed = JSON.parse(calendarCache);
                this.results.checks.localStorage.cache_count = Object.keys(parsed).length;
                console.log('✅ LocalStorage cache found with', Object.keys(parsed).length, 'events');
            } catch (e) {
                console.error('❌ Cache JSON invalid:', e.message);
                this.results.checks.localStorage.error = e.message;
            }
        } else {
            console.log('⚠️ No cache found in localStorage');
        }

        return !!calendarCache;
    }

    /**
     * Get cache age in minutes
     */
    getCacheAge(timestamp) {
        if (!timestamp) return null;
        const now = new Date();
        const cached = new Date(timestamp);
        return Math.round((now - cached) / 60000);
    }

    /**
     * Test 3: Test server health check endpoint
     */
    async testServerHealth() {
        try {
            const response = await fetch(`${this.apiBase}/api/firebase/health`);
            const data = await response.json();

            this.results.checks.server_health = {
                status_code: response.status,
                response: data
            };

            if (response.ok && data.status === 'online') {
                console.log('✅ Server connected to Firebase');
                return true;
            } else {
                console.error('❌ Server offline:', data.message);
                return false;
            }
        } catch (error) {
            console.error('❌ Health check failed:', error.message);
            this.results.checks.server_health = {
                error: error.message
            };
            return false;
        }
    }

    /**
     * Test 4: Full connectivity check (requires auth)
     */
    async testFullConnectivity() {
        if (!this.token) {
            console.warn('⚠️ Auth required for full check. Login first!');
            return null;
        }

        try {
            const response = await fetch(`${this.apiBase}/api/firebase/check`, {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${this.token}`,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            this.results.checks.full_connectivity = {
                status_code: response.status,
                firebase_status: data.status,
                response: data
            };

            if (response.ok && data.status === 'CONNECTED') {
                console.log('✅ Full Firebase connectivity check passed');
                this.printConnectivityDetails(data);
                return true;
            } else {
                console.error('❌ Connectivity check failed:', data.message);
                console.log('Details:', data.checks);
                return false;
            }
        } catch (error) {
            console.error('❌ Full check error:', error.message);
            this.results.checks.full_connectivity = {
                error: error.message
            };
            return false;
        }
    }

    /**
     * Test 5: User-specific data check (requires auth)
     */
    async testUserData() {
        if (!this.token) {
            console.warn('⚠️ Auth required. Login first!');
            return null;
        }

        try {
            const response = await fetch(`${this.apiBase}/api/firebase/user-data`, {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${this.token}`,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            this.results.checks.user_data = {
                status_code: response.status,
                response: data
            };

            if (response.ok) {
                console.log('✅ User data check passed');
                console.log('Calendar events:', data.firebase_data.calendar.count);
                console.log('KHS records:', data.firebase_data.khs.count);
                return true;
            } else {
                console.error('❌ User data check failed:', data.message);
                return false;
            }
        } catch (error) {
            console.error('❌ User data error:', error.message);
            this.results.checks.user_data = {
                error: error.message
            };
            return false;
        }
    }

    /**
     * Test 6: Network status check
     */
    testNetworkStatus() {
        const online = navigator.onLine;
        this.results.checks.network = {
            online: online,
            type: navigator.connection?.effectiveType || 'unknown',
            connection_type: navigator.connection?.type || 'unknown'
        };

        if (online) {
            console.log('✅ Network online');
        } else {
            console.error('❌ Network offline');
        }

        return online;
    }

    /**
     * Run all tests
     */
    async runAll() {
        console.clear();
        console.log('🔍 Firebase Connectivity Test Started...\n');

        // Sync tests
        this.testNetworkStatus();
        this.testLocalStorage();
        await this.testToken();

        // Async tests
        await this.testServerHealth();
        await this.testFullConnectivity();
        await this.testUserData();

        this.printSummary();
        return this.results;
    }

    /**
     * Print connectivity details
     */
    printConnectivityDetails(data) {
        console.group('📊 Firebase Details');
        console.log('Project ID:', data.checks.credentials_json.project_id);
        console.log('Credentials Valid:', data.checks.credentials_json.valid_json);
        console.log('Database Read:', data.checks.database_read.success);
        console.log('Database Write:', data.checks.database_write.success);
        console.groupEnd();
    }

    /**
     * Print summary
     */
    printSummary() {
        console.log('\n========================================');
        console.log('📋 TEST SUMMARY');
        console.log('========================================\n');

        // Count results
        const checks = this.results.checks;
        const total = Object.keys(checks).length;
        let passed = 0;

        if (checks.network?.online) passed++;
        if (checks.token?.exists) passed++;
        if (checks.localStorage?.cache_exists) passed++;
        if (checks.server_health?.response?.status === 'online') passed++;
        if (checks.full_connectivity?.firebase_status === 'CONNECTED') passed++;
        if (checks.user_data?.status_code === 200) passed++;

        console.log(`Checks Passed: ${passed}/${total}\n`);

        // Detailed results
        console.table({
            'Network': checks.network?.online ? '✅' : '❌',
            'Auth Token': checks.token?.exists ? '✅' : '❌',
            'LocalStorage': checks.localStorage?.cache_exists ? '✅' : '⚠️',
            'Server Health': checks.server_health?.response?.status === 'online' ? '✅' : '❌',
            'Firebase Connected': checks.full_connectivity?.firebase_status === 'CONNECTED' ? '✅' : '❌',
            'User Data': checks.user_data?.status_code === 200 ? '✅' : '❌'
        });

        console.log('\n📌 Results stored in: window.firebaseTest.results');
        console.log('📌 Full logs:', this.results);
    }

    /**
     * Export results as JSON
     */
    export() {
        return JSON.stringify(this.results, null, 2);
    }

    /**
     * Quick status - simple one-liner
     */
    async quickStatus() {
        const network = navigator.onLine;
        const token = !!this.token;
        const cache = !!localStorage.getItem('calendar_events_cache');

        console.log(`
🔌 Quick Status:
  Network: ${network ? '✅' : '❌'}
  Token: ${token ? '✅' : '❌'}
  Cache: ${cache ? '✅' : '⚠️'}
        `);

        return { network, token, cache };
    }
}

// Initialize and expose globally
const firebaseTest = new FirebaseConnectivityTest();
window.firebaseTest = firebaseTest;

// Auto-run on load if needed
// firebaseTest.runAll();
