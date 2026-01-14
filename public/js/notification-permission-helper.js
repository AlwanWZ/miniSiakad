/**
 * Notification Permission Helper
 * Ensure notifications have permission before polling
 */

class NotificationPermissionHelper {
    static async requestPermission() {
        if (!('Notification' in window)) {
            console.warn('⚠️ Browser tidak support Notification API');
            return false;
        }

        if (Notification.permission === 'granted') {
            console.log('✅ Notification permission already granted');
            return true;
        }

        if (Notification.permission === 'denied') {
            console.warn('⛔ Notification permission denied by user');
            return false;
        }

        // permission === 'default', ask user
        console.log('🔔 Requesting notification permission from user...');
        try {
            const permission = await Notification.requestPermission();
            
            if (permission === 'granted') {
                console.log('✅ User granted notification permission');
                // Test notification
                new Notification('✅ Notifikasi Aktif', {
                    body: 'Desktop notification sudah aktif untuk miniSiakad',
                    tag: 'permission-test',
                });
                return true;
            } else {
                console.warn('❌ User denied notification permission');
                return false;
            }
        } catch (error) {
            console.error('❌ Error requesting permission:', error);
            return false;
        }
    }

    static getStatus() {
        if (!('Notification' in window)) {
            return { supported: false, permission: 'not-supported' };
        }

        return {
            supported: true,
            permission: Notification.permission,
            granted: Notification.permission === 'granted'
        };
    }

    static displayStatus() {
        const status = this.getStatus();
        console.group('🔔 Notification Status');
        console.log('Supported:', status.supported);
        console.log('Permission:', status.permission);
        console.log('Granted:', status.granted);
        console.groupEnd();
    }
}

// Auto-display status on load
window.addEventListener('DOMContentLoaded', () => {
    NotificationPermissionHelper.displayStatus();
});
