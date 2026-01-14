/**
 * Desktop Notification Poller
 * 
 * Polling untuk notifikasi terbaru dan auto-display sebagai desktop notification
 * Ini adalah jembatan antara Laravel notifications dan browser Notification API
 */

class DesktopNotificationPoller {
    constructor() {
        this.pollingInterval = 5000; // 5 detik
        this.timerId = null;
        this.lastNotificationIds = [];
        this.enabled = true;
    }

    /**
     * Start polling untuk notifikasi baru
     */
    start() {
        if (this.timerId) {
            console.log('⚠️ Poller sudah berjalan');
            return;
        }

        console.log('🔄 Desktop Notification Poller dimulai (interval: ' + this.pollingInterval + 'ms)');
        
        // Ensure permission first
        const self = this;  // Save context
        
        if (typeof NotificationPermissionHelper !== 'undefined') {
            NotificationPermissionHelper.requestPermission().then(function(granted) {
                if (granted) {
                    console.log('✅ Permission ready, starting polling');
                    self._startPolling();
                } else {
                    console.warn('⚠️ Permission not granted, retrying in 10s');
                    setTimeout(function() {
                        if (Notification.permission === 'default') {
                            self.start();
                        }
                    }, 10000);
                }
            });
        } else {
            // If helper not available, start immediately
            console.warn('⚠️ NotificationPermissionHelper not available, starting without permission check');
            this._startPolling();
        }
    }

    /**
     * Internal: start actual polling
     */
    _startPolling() {
        console.log('🚀 Starting actual polling...');
        // Poll immediately
        this.poll();
        
        // Then poll every X seconds
        const self = this;
        this.timerId = setInterval(function() {
            self.poll();
        }, this.pollingInterval);
        
        console.log('✅ Polling timer started with ID:', this.timerId);
    }

    /**
     * Stop polling
     */
    stop() {
        if (this.timerId) {
            clearInterval(this.timerId);
            this.timerId = null;
            console.log('⏹️ Desktop Notification Poller berhenti');
        }
    }

    /**
     * Single poll - check notifikasi terbaru
     */
    poll() {
        if (!this.enabled) return;

        const self = this;
        const pollStart = performance.now();

        fetch('/api/notifications/unread', {
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
            }
        })
            .then(function(response) {
                const pollTime = (performance.now() - pollStart).toFixed(0);
                
                if (!response.ok) {
                    if (response.status === 401) {
                        console.warn('⚠️ [' + pollTime + 'ms] Poll: Not authenticated (401)');
                    } else {
                        console.warn('⚠️ [' + pollTime + 'ms] Poll response not OK:', response.status);
                    }
                    return null;
                }
                return response.json();
            })
            .then(function(data) {
                if (data) {
                    const pollTime = (performance.now() - pollStart).toFixed(0);
                    if (data.notifications && data.notifications.length > 0) {
                        console.log('📊 [' + pollTime + 'ms] Poll: ' + data.notifications.length + ' unread');
                    }
                    self.processNotifications(data);
                }
            })
            .catch(function(error) {
                console.warn('⚠️ Poll error:', error.message);
            });
    }

    /**
     * Process notifications dan display yang baru
     */
    processNotifications(data) {
        if (!data.success || !data.notifications || data.notifications.length === 0) {
            return;
        }

        console.log('📨 Poll returned ' + data.notifications.length + ' unread notifications');

        // Check untuk notifikasi baru (yang belum ditampilkan sebelumnya)
        const self = this;
        const newNotifications = data.notifications.filter(function(notif) {
            return !self.lastNotificationIds.includes(notif.id);
        });

        if (newNotifications.length === 0) {
            return;
        }

        console.log('🆕 Found ' + newNotifications.length + ' new notifications');

        // Update cache
        this.lastNotificationIds = data.notifications.map(function(n) { return n.id; });

        // Display notifikasi baru
        const self2 = this;
        newNotifications.forEach(function(notif) {
            self2.displayNotification(notif);
        });
    }

    /**
     * Display desktop notification
     */
    displayNotification(notif) {
        // Check permission
        if (Notification.permission !== 'granted') {
            console.warn('⚠️ Notification permission not granted. Current:', Notification.permission);
            return;
        }

        // Prepare icon berdasarkan type
        const icons = {
            'message': '📬',
            'task': '✓',
            'announcement': '📢',
            'system': 'ℹ️',
        };

        const iconEmoji = icons[notif.type] || '📬';

        // Create notification
        try {
            const notification = new Notification(
                iconEmoji + ' ' + notif.title,
                {
                    body: notif.body,
                    tag: `notification-${notif.id}`,
                    requireInteraction: notif.type === 'task', // Task require interaction (deadline penting)
                    timestamp: new Date(notif.created_at).getTime(),
                    data: {
                        id: notif.id,
                        type: notif.type,
                        from: notif.from,
                    }
                }
            );

            // Log
            console.log('🔔 Desktop notification ditampilkan:', {
                type: notif.type,
                title: notif.title,
                body: notif.body,
                from: notif.from,
            });

            // Click handler
            notification.onclick = () => {
                window.focus();
                
                // Navigate based on type
                this.navigateByType(notif.type);
                
                notification.close();
            };
        } catch (e) {
            console.error('❌ Error creating notification:', e);
        }
    }

    /**
     * Navigate ke halaman yang sesuai berdasarkan type notifikasi
     */
    navigateByType(type) {
        const routes = {
            'message': '/messages',
            'task': '/tasks',
            'announcement': '/announcements',
        };

        const route = routes[type];
        if (route) {
            window.location.href = route;
        }
    }

    /**
     * Set polling interval (dalam ms)
     */
    setInterval(ms) {
        this.pollingInterval = ms;
        
        // Restart jika sudah berjalan
        if (this.timerId) {
            this.stop();
            this.start();
        }
    }
}

// Create global instance
const desktopNotificationPoller = new DesktopNotificationPoller();

// Auto-start ketika DOM ready dan user logged in
document.addEventListener('DOMContentLoaded', () => {
    // Check if user is authenticated (ada JWT token atau session)
    const userElement = document.querySelector('[data-user-id]');
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    
    if (userElement || csrfToken) {
        console.log('👤 User detected, starting notification poller');
        // Start polling
        desktopNotificationPoller.start();
    } else {
        console.log('👤 No user detected');
    }
});

// Stop polling saat page unload
window.addEventListener('beforeunload', () => {
    desktopNotificationPoller.stop();
});
