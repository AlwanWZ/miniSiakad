@extends('layouts.app')

@section('title', 'Test Desktop Notification')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card" style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(18, 140, 126, 0.03)); border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(18, 140, 126, 0.15); border: 1px solid rgba(18, 140, 126, 0.2);">
                <div style="background: linear-gradient(135deg, #128C7E, #075E54); padding: 24px; color: white;">
                    <h2 style="margin: 0; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-bell"></i>Test Notifikasi Desktop
                    </h2>
                    <p style="margin: 8px 0 0 0; opacity: 0.9;">Kirim notifikasi test ke perangkat Anda</p>
                </div>
                
                <div style="padding: 32px;">
                    <div id="statusBox" style="display: none; padding: 16px; border-radius: 8px; margin-bottom: 24px; border-left: 4px solid #10b981; background: #dcfce7; color: #166534;"></div>

                    <div style="background: #f0f9fa; padding: 16px; border-radius: 8px; margin-bottom: 24px; border-left: 4px solid #06b6d4;">
                        <h5 style="margin-top: 0; color: #0f172a;">Status Sistem</h5>
                        <ul style="margin: 0; padding-left: 20px; font-size: 14px; color: #0f172a;">
                            <li id="notifSupport">
                                <span id="notifIcon">❓</span> Dukungan Notifikasi: <strong id="notifStatus">Mengecek...</strong>
                            </li>
                            <li id="permStatus" style="margin-top: 8px;">
                                <span id="permIcon">❓</span> Izin Notifikasi: <strong id="permText">Mengecek...</strong>
                            </li>
                            <li id="tokenStatus" style="margin-top: 8px;">
                                <span id="tokenIcon">❓</span> Token FCM: <strong id="tokenText">Mengecek...</strong>
                            </li>
                            <li id="swStatus" style="margin-top: 8px;">
                                <span id="swIcon">❓</span> Service Worker: <strong id="swText">Mengecek...</strong>
                            </li>
                        </ul>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 24px;">
                        <button id="requestPermBtn" onclick="requestNotificationPermission()" style="
                            background: linear-gradient(135deg, #128C7E, #075E54);
                            color: white;
                            padding: 12px;
                            border: none;
                            border-radius: 8px;
                            font-weight: 600;
                            cursor: pointer;
                            transition: all 0.3s ease;
                            display: none;
                        " onmouseover="this.style.boxShadow='0 8px 16px rgba(18, 140, 126, 0.3)'" onmouseout="this.style.boxShadow='none'">
                            <i class="fas fa-check-circle"></i> Aktifkan Izin Notifikasi
                        </button>

                        <button id="sendTestBtn" onclick="sendTestNotification()" style="
                            background: linear-gradient(135deg, #3b82f6, #2563eb);
                            color: white;
                            padding: 12px;
                            border: none;
                            border-radius: 8px;
                            font-weight: 600;
                            cursor: pointer;
                            transition: all 0.3s ease;
                        " onmouseover="this.style.boxShadow='0 8px 16px rgba(59, 130, 246, 0.3)'" onmouseout="this.style.boxShadow='none'">
                            <i class="fas fa-paper-plane"></i> Kirim Notifikasi Test
                        </button>

                        <button onclick="checkNotificationStatus()" style="
                            background: linear-gradient(135deg, #f59e0b, #d97706);
                            color: white;
                            padding: 12px;
                            border: none;
                            border-radius: 8px;
                            font-weight: 600;
                            cursor: pointer;
                            transition: all 0.3s ease;
                        " onmouseover="this.style.boxShadow='0 8px 16px rgba(245, 158, 11, 0.3)'" onmouseout="this.style.boxShadow='none'">
                            <i class="fas fa-sync"></i> Cek Status Notifikasi
                        </button>
                    </div>

                    <div id="debugInfo" style="background: #f5f5f5; padding: 16px; border-radius: 8px; display: none;">
                        <h6 style="margin-top: 0;">Debug Info:</h6>
                        <pre id="debugContent" style="margin: 0; font-size: 12px; overflow-x: auto; max-height: 200px;"></pre>
                    </div>
                </div>
            </div>

            <div class="card" style="margin-top: 24px; background: linear-gradient(135deg, #fef3c7, #fef08a); border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2); border: 1px solid rgba(245, 158, 11, 0.3);">
                <div style="background: linear-gradient(135deg, #f59e0b, #fbbf24); padding: 16px; color: white;">
                    <h6 style="margin: 0; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-lightbulb"></i>Tips
                    </h6>
                </div>
                <div style="padding: 16px;">
                    <ul style="margin: 0; padding-left: 20px; font-size: 13px; color: #92400e;">
                        <li style="margin-bottom: 8px;">Pastikan browser Anda mendukung notifikasi (Chrome, Firefox, Edge)</li>
                        <li style="margin-bottom: 8px;">Aktifkan izin notifikasi untuk domain ini</li>
                        <li style="margin-bottom: 8px;">Service Worker harus aktif untuk notifikasi background</li>
                        <li style="margin-bottom: 8px;">Notifikasi test akan muncul seperti pesan dari dosen</li>
                        <li>Jika notifikasi tidak muncul, cek console browser (F12)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function checkSystemStatus() {
    // Check notification support
    const notifSupported = 'Notification' in window;
    document.getElementById('notifIcon').textContent = notifSupported ? '✅' : '❌';
    document.getElementById('notifStatus').textContent = notifSupported ? 'Didukung' : 'Tidak Didukung';

    // Check permission
    const permission = Notification.permission;
    document.getElementById('permIcon').textContent = permission === 'granted' ? '✅' : (permission === 'denied' ? '❌' : '⚠️');
    document.getElementById('permText').textContent = permission.charAt(0).toUpperCase() + permission.slice(1);

    if (permission === 'default') {
        document.getElementById('requestPermBtn').style.display = 'block';
    }

    // Check FCM token
    const token = localStorage.getItem('fcm_token');
    document.getElementById('tokenIcon').textContent = token ? '✅' : '⚠️';
    document.getElementById('tokenText').textContent = token ? 'Tersedia' : 'Belum ada';

    // Check Service Worker
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.getRegistrations().then(registrations => {
            const hasServiceWorker = registrations.length > 0;
            document.getElementById('swIcon').textContent = hasServiceWorker ? '✅' : '⚠️';
            document.getElementById('swText').textContent = hasServiceWorker ? 'Aktif' : 'Belum didaftarkan';
        });
    }
}

function requestNotificationPermission() {
    if ('Notification' in window) {
        Notification.requestPermission().then(permission => {
            console.log('Permission result:', permission);
            document.getElementById('requestPermBtn').style.display = permission === 'granted' ? 'none' : 'block';
            checkSystemStatus();
        });
    }
}

function sendTestNotification() {
    const btn = document.getElementById('sendTestBtn');
    btn.disabled = true;
    btn.textContent = 'Mengirim...';

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    fetch('/api/notifications/test-send', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        
        if (!response.ok) {
            return response.text().then(text => {
                throw new Error(`HTTP ${response.status}: ${text}`);
            });
        }
        return response.json();
    })
    .then(data => {
        console.log('Success response:', data);
        showStatus(data.message || 'Notifikasi berhasil dikirim', data.success ? 'success' : 'error');
        if (data.success) {
            checkSystemStatus();
        }
        btn.disabled = false;
        btn.textContent = '<i class="fas fa-paper-plane"></i> Kirim Notifikasi Test';
    })
    .catch(error => {
        console.error('Fetch error:', error);
        showStatus('Error: ' + error.message, 'error');
        btn.disabled = false;
        btn.textContent = '<i class="fas fa-paper-plane"></i> Kirim Notifikasi Test';
    });
}

function checkNotificationStatus() {
    fetch('/api/notifications/check-status', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Status check response:', data);
        showDebugInfo(data);
        showStatus(`Notifikasi tidak terbaca: ${data.unread_count || 0}`, 'success');
    })
    .catch(error => {
        console.error('Status check error:', error);
        showStatus('Error: ' + error.message, 'error');
    });
}

function showStatus(message, type) {
    const box = document.getElementById('statusBox');
    box.textContent = message;
    box.style.display = 'block';
    box.style.borderColor = type === 'success' ? '#10b981' : '#ef4444';
    box.style.background = type === 'success' ? '#dcfce7' : '#fee2e2';
    box.style.color = type === 'success' ? '#166534' : '#991b1b';

    setTimeout(() => {
        box.style.display = 'none';
    }, 5000);
}

function showDebugInfo(data) {
    const debugBox = document.getElementById('debugInfo');
    const debugContent = document.getElementById('debugContent');
    debugContent.textContent = JSON.stringify(data, null, 2);
    debugBox.style.display = 'block';
}

// Check system status on load
document.addEventListener('DOMContentLoaded', checkSystemStatus);
</script>
@endsection
