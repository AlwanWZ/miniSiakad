@extends('layouts.app')

@section('title', 'Test Desktop Notification')

@section('content')
<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Main Card -->
            <div class="card" style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(18, 140, 126, 0.05)); border-radius: 16px; overflow: hidden; box-shadow: 0 8px 24px rgba(18, 140, 126, 0.15); border: 1px solid rgba(18, 140, 126, 0.2);">
                <!-- Header -->
                <div style="background: linear-gradient(135deg, #128C7E, #075E54); padding: 28px; color: white;">
                    <h1 style="margin: 0 0 8px 0; font-weight: 700; font-size: 28px; display: flex; align-items: center; gap: 12px;">
                        <i class="fas fa-bell"></i>
                        Desktop Notification Test
                    </h1>
                    <p style="margin: 0; opacity: 0.95; font-size: 16px;">Uji sistem notifikasi desktop dengan WhatsApp-style UI</p>
                </div>

                <!-- Content -->
                <div style="padding: 32px;">
                    <!-- Status Message -->
                    <div id="statusBox" style="
                        display: none;
                        padding: 16px;
                        border-radius: 10px;
                        margin-bottom: 24px;
                        border-left: 4px solid #10b981;
                        background: #dcfce7;
                        color: #166534;
                        animation: slideIn 0.3s ease;
                    "></div>

                    <!-- System Status -->
                    <div style="background: linear-gradient(135deg, rgba(6, 182, 212, 0.05), rgba(18, 140, 126, 0.05)); padding: 20px; border-radius: 12px; margin-bottom: 28px; border: 1px solid rgba(6, 182, 212, 0.15);">
                        <h5 style="margin-top: 0; margin-bottom: 16px; color: #0f172a; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                            <i class="fas fa-heartbeat"></i>System Status
                        </h5>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <!-- Notification Support -->
                            <div style="background: white; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                    <span id="notifIcon" style="font-size: 20px;">❓</span>
                                    <span style="font-size: 13px; color: #64748b; font-weight: 600;">Notification Support</span>
                                </div>
                                <div id="notifStatus" style="font-weight: 700; color: #0f172a; font-size: 14px;">Checking...</div>
                            </div>

                            <!-- Permission Status -->
                            <div style="background: white; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                    <span id="permIcon" style="font-size: 20px;">❓</span>
                                    <span style="font-size: 13px; color: #64748b; font-weight: 600;">Permission Status</span>
                                </div>
                                <div id="permText" style="font-weight: 700; color: #0f172a; font-size: 14px;">Checking...</div>
                            </div>

                            <!-- FCM Token -->
                            <div style="background: white; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                    <span id="tokenIcon" style="font-size: 20px;">❓</span>
                                    <span style="font-size: 13px; color: #64748b; font-weight: 600;">FCM Token</span>
                                </div>
                                <div id="tokenText" style="font-weight: 700; color: #0f172a; font-size: 14px;">Checking...</div>
                                <div id="tokenDebug" style="font-size: 11px; color: #94a3b8; margin-top: 4px; display: none;"></div>
                            </div>

                            <!-- Service Worker -->
                            <div style="background: white; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                    <span id="swIcon" style="font-size: 20px;">❓</span>
                                    <span style="font-size: 13px; color: #64748b; font-weight: 600;">Service Worker</span>
                                </div>
                                <div id="swText" style="font-weight: 700; color: #0f172a; font-size: 14px;">Checking...</div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 24px;">
                        <button id="requestPermBtn" onclick="requestNotificationPermission()" style="
                            display: none;
                            background: linear-gradient(135deg, #128C7E, #075E54);
                            color: white;
                            padding: 14px;
                            border: none;
                            border-radius: 8px;
                            font-weight: 600;
                            cursor: pointer;
                            transition: all 0.3s ease;
                            font-size: 14px;
                        " onmouseover="this.style.boxShadow='0 8px 16px rgba(18, 140, 126, 0.4)'; this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='none'; this.style.transform='translateY(0)'">
                            <i class="fas fa-check-circle"></i> Enable Notifications
                        </button>

                        <button id="sendTestBtn" onclick="sendTestNotification()" style="
                            background: linear-gradient(135deg, #3b82f6, #2563eb);
                            color: white;
                            padding: 14px;
                            border: none;
                            border-radius: 8px;
                            font-weight: 600;
                            cursor: pointer;
                            transition: all 0.3s ease;
                            font-size: 14px;
                        " onmouseover="this.style.boxShadow='0 8px 16px rgba(59, 130, 246, 0.4)'; this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='none'; this.style.transform='translateY(0)'">
                            <i class="fas fa-paper-plane"></i> Send Test Notification
                        </button>

                        <button onclick="checkNotificationStatus()" style="
                            background: linear-gradient(135deg, #f59e0b, #d97706);
                            color: white;
                            padding: 14px;
                            border: none;
                            border-radius: 8px;
                            font-weight: 600;
                            cursor: pointer;
                            transition: all 0.3s ease;
                            font-size: 14px;
                        " onmouseover="this.style.boxShadow='0 8px 16px rgba(245, 158, 11, 0.4)'; this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='none'; this.style.transform='translateY(0)'">
                            <i class="fas fa-sync"></i> Check Status
                        </button>

                        <button id="refreshBtn" onclick="location.reload()" style="
                            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
                            color: white;
                            padding: 14px;
                            border: none;
                            border-radius: 8px;
                            font-weight: 600;
                            cursor: pointer;
                            transition: all 0.3s ease;
                            font-size: 14px;
                        " onmouseover="this.style.boxShadow='0 8px 16px rgba(139, 92, 246, 0.4)'; this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='none'; this.style.transform='translateY(0)'">
                            <i class="fas fa-redo"></i> Refresh Page
                        </button>
                    </div>

                    <!-- Debug Info -->
                    <div id="debugInfo" style="background: #f5f5f5; padding: 16px; border-radius: 8px; display: none; border: 1px solid #e2e8f0;">
                        <h6 style="margin: 0 0 12px 0; font-weight: 700; color: #0f172a;">Debug Information:</h6>
                        <pre id="debugContent" style="margin: 0; font-size: 12px; overflow-x: auto; max-height: 250px; background: white; padding: 12px; border-radius: 6px; border: 1px solid #e2e8f0;"></pre>
                    </div>
                </div>
            </div>

            <!-- Info Card -->
            <div class="card" style="margin-top: 24px; background: linear-gradient(135deg, #fef3c7, #fef08a); border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2); border: 1px solid rgba(245, 158, 11, 0.3);">
                <div style="background: linear-gradient(135deg, #f59e0b, #fbbf24); padding: 16px; color: white;">
                    <h6 style="margin: 0; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-lightbulb"></i>Tips & Information
                    </h6>
                </div>
                <div style="padding: 16px;">
                    <ul style="margin: 0; padding-left: 20px; font-size: 13px; color: #92400e; line-height: 1.8;">
                        <li>✅ Browser harus mendukung Notification API (Chrome, Firefox, Edge, Safari)</li>
                        <li>✅ Aktifkan izin notifikasi untuk domain ini</li>
                        <li>✅ Service Worker akan menangani notifikasi di background</li>
                        <li>✅ Notifikasi akan muncul dengan style WhatsApp (hijau, header di atas)</li>
                        <li>❌ Jika tidak muncul, buka DevTools (F12) untuk cek error</li>
                        <li>💡 Token FCM mungkin belum tersedia jika halaman baru dibuka</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

html.dark-mode .card {
    background: rgba(30, 41, 59, 0.95) !important;
    border-color: #334155 !important;
}

html.dark-mode #debugContent {
    background: #0f172a !important;
    color: #f1f5f9 !important;
    border-color: #334155 !important;
}
</style>

<script>
// ============================================================================
// 1. CHECK SYSTEM STATUS
// ============================================================================
function checkSystemStatus() {
    console.log('🔍 Checking system status...');

    // 1. Notification Support
    const notifSupported = 'Notification' in window;
    document.getElementById('notifIcon').textContent = notifSupported ? '✅' : '❌';
    document.getElementById('notifStatus').textContent = notifSupported ? 'Supported' : 'Not Supported';
    console.log('  - Notification Support:', notifSupported);

    // 2. Permission Status
    const permission = Notification.permission || 'default';
    const permIcon = permission === 'granted' ? '✅' : (permission === 'denied' ? '❌' : '⚠️');
    const permText = permission === 'granted' ? 'Granted' : (permission === 'denied' ? 'Denied' : 'Not asked yet');
    document.getElementById('permIcon').textContent = permIcon;
    document.getElementById('permText').textContent = permText;
    console.log('  - Permission:', permission);

    // Show request button if needed
    if (permission === 'default') {
        document.getElementById('requestPermBtn').style.display = 'block';
    } else {
        document.getElementById('requestPermBtn').style.display = 'none';
    }

    // 3. FCM Token
    const token = localStorage.getItem('fcm_token');
    const tokenSavedAt = localStorage.getItem('fcm_token_saved_at');
    const tokenIcon = token ? '✅' : '⚠️';
    const tokenText = token ? 'Available' : 'Not available yet';
    document.getElementById('tokenIcon').textContent = tokenIcon;
    document.getElementById('tokenText').textContent = tokenText;
    
    // Show debug info
    const tokenDebug = document.getElementById('tokenDebug');
    if (token) {
        tokenDebug.textContent = `Saved: ${new Date(tokenSavedAt).toLocaleTimeString()}`;
        tokenDebug.style.display = 'block';
    } else {
        tokenDebug.textContent = 'Waiting for Firebase initialization...';
        tokenDebug.style.display = 'block';
    }
    
    console.log('  - FCM Token:', token ? `✅ Found (${token.substring(0, 30)}...)` : '⚠️ Not found');
    console.log('  - Token last saved:', tokenSavedAt || 'Never');

    // 4. Service Worker
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.getRegistrations().then(registrations => {
            const hasServiceWorker = registrations.length > 0;
            const swIcon = hasServiceWorker ? '✅' : '⚠️';
            const swText = hasServiceWorker ? `Active (${registrations.length})` : 'Not registered';
            document.getElementById('swIcon').textContent = swIcon;
            document.getElementById('swText').textContent = swText;
            console.log('  - Service Workers:', hasServiceWorker ? `✅ Found (${registrations.length})` : '⚠️ Not registered');
        }).catch(err => {
            console.error('Service Worker check error:', err);
            document.getElementById('swIcon').textContent = '❌';
            document.getElementById('swText').textContent = 'Error checking';
        });
    } else {
        document.getElementById('swIcon').textContent = '❌';
        document.getElementById('swText').textContent = 'Not supported';
    }

    console.log('✅ System status check completed\n');
}

// ============================================================================
// 2. REQUEST NOTIFICATION PERMISSION
// ============================================================================
function requestNotificationPermission() {
    console.log('🔔 Requesting notification permission...');
    
    if ('Notification' in window) {
        Notification.requestPermission().then(permission => {
            console.log('📋 Permission result:', permission);
            document.getElementById('requestPermBtn').style.display = permission === 'granted' ? 'none' : 'block';
            checkSystemStatus();
            
            if (permission === 'granted') {
                showStatus('✅ Notification permission granted!', 'success');
            } else if (permission === 'denied') {
                showStatus('❌ Notification permission denied. Please enable it in browser settings.', 'error');
            }
        }).catch(err => {
            console.error('Permission request error:', err);
            showStatus('❌ Error requesting permission: ' + err.message, 'error');
        });
    } else {
        showStatus('❌ Notifications not supported in this browser', 'error');
    }
}

// ============================================================================
// 3. SEND TEST NOTIFICATION
// ============================================================================
function sendTestNotification() {
    const btn = document.getElementById('sendTestBtn');
    btn.disabled = true;
    btn.textContent = '<i class="fas fa-spinner fa-spin"></i> Sending...';

    console.log('📤 Sending test notification...');

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (!csrfToken) {
        console.error('❌ CSRF token not found');
        showStatus('❌ CSRF token missing', 'error');
        btn.disabled = false;
        btn.textContent = '<i class="fas fa-paper-plane"></i> Send Test Notification';
        return;
    }

    fetch('/api/test-notification', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        credentials: 'same-origin'
    })
    .then(response => {
        console.log('  - HTTP Status:', response.status);
        console.log('  - Content-Type:', response.headers.get('content-type'));
        
        if (!response.ok) {
            return response.text().then(text => {
                console.error('  - Response body:', text.substring(0, 200));
                throw new Error(`HTTP ${response.status}: ${text.substring(0, 100)}`);
            });
        }
        return response.json();
    })
    .then(data => {
        console.log('✅ Test notification created successfully:', data);
        showStatus('✅ ' + (data.message || 'Test notification sent!'), 'success');
        
        // Trigger desktop notification directly
        if (Notification.permission === 'granted') {
            const notification = new Notification('Test Notification', {
                icon: 'https://via.placeholder.com/192?text=Test',
                body: 'This is a test desktop notification from miniSiakad',
                tag: 'test-notification-' + Date.now(),
                requireInteraction: false
            });
            
            notification.onclick = function() {
                window.focus();
                notification.close();
            };
        }
        
        checkSystemStatus();
    })
    .catch(error => {
        console.error('❌ Send error:', error);
        showStatus('❌ Error: ' + error.message, 'error');
    })
    .finally(() => {
        btn.disabled = false;
        btn.textContent = '<i class="fas fa-paper-plane"></i> Send Test Notification';
    });
}

// ============================================================================
// 4. CHECK NOTIFICATION STATUS
// ============================================================================
function checkNotificationStatus() {
    console.log('🔍 Checking notification status...');
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    fetch('/api/test-status', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        credentials: 'same-origin'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('✅ Status response:', data);
        showDebugInfo(data);
        showStatus(`✅ Total notifications: ${data.unread_count || 0} unread`, 'success');
    })
    .catch(error => {
        console.error('❌ Status check error:', error);
        showStatus('❌ Error: ' + error.message, 'error');
    });
}

// ============================================================================
// 5. SHOW STATUS MESSAGE
// ============================================================================
function showStatus(message, type) {
    const box = document.getElementById('statusBox');
    box.textContent = message;
    box.style.display = 'block';
    
    if (type === 'success') {
        box.style.borderColor = '#10b981';
        box.style.background = '#dcfce7';
        box.style.color = '#166534';
    } else {
        box.style.borderColor = '#ef4444';
        box.style.background = '#fee2e2';
        box.style.color = '#991b1b';
    }

    // Auto-hide after 6 seconds
    setTimeout(() => {
        box.style.display = 'none';
    }, 6000);
}

// ============================================================================
// 6. SHOW DEBUG INFO
// ============================================================================
function showDebugInfo(data) {
    const debugBox = document.getElementById('debugInfo');
    const debugContent = document.getElementById('debugContent');
    debugContent.textContent = JSON.stringify(data, null, 2);
    debugBox.style.display = 'block';
}

// ============================================================================
// 7. INITIALIZE ON PAGE LOAD
// ============================================================================
document.addEventListener('DOMContentLoaded', function() {
    console.log('===== NOTIFICATION TEST PAGE INITIALIZED =====\n');
    checkSystemStatus();
    
    // Log to help with debugging
    console.log('Current user ID:', document.querySelector('meta[name="user-id"]')?.getAttribute('content') || 'Not logged in');
    console.log('CSRF Token:', document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ? '✅ Present' : '❌ Missing');
});
</script>
@endsection
