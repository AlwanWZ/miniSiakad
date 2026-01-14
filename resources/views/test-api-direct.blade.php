@extends('layouts.app')

@section('title', 'Test API Direktly')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-lg-10">
            <h2>🧪 Test API Notification Langsung</h2>
            
            <div class="alert alert-info">
                <strong>Langkah:</strong>
                <ol>
                    <li>Click "Request Permission" - allow notification di browser</li>
                    <li>Click "Check Unread API" - lihat apa response dari server</li>
                    <li>Jika ada unread: Click "Display Each" - tampilin notif satu per satu</li>
                    <li>Atau go to dosen tab, kirim pesan, kembali ke sini, click "Check Unread API" lagi</li>
                </ol>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">1. Permission</h5>
                </div>
                <div class="card-body">
                    <p>Current: <strong id="permStatus">unknown</strong></p>
                    <button class="btn btn-primary" onclick="requestPermission()">Request Permission</button>
                    <button class="btn btn-secondary" onclick="showPermissionStatus()">Check Status</button>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">2. Check API</h5>
                </div>
                <div class="card-body">
                    <button class="btn btn-success" onclick="checkAPI()">Check Unread API</button>
                    <hr>
                    <pre id="apiResponse" style="background: #f5f5f5; padding: 15px; border-radius: 8px; max-height: 300px; overflow-y: auto;">Waiting for response...</pre>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">3. Display Notifications</h5>
                </div>
                <div class="card-body">
                    <p>Display stored notifications as desktop notifications:</p>
                    <button class="btn btn-warning" onclick="displayStored()">Display Each Notification</button>
                    <button class="btn btn-danger" onclick="testDirectNotif()">Test Direct Notification (Like /test)</button>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Debug Info</h5>
                </div>
                <div class="card-body">
                    <pre id="debugInfo" style="background: #f5f5f5; padding: 15px; border-radius: 8px; font-size: 12px;">Loading...</pre>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let storedNotifications = [];

function updateDebugInfo() {
    const info = {
        'User ID': document.querySelector('[data-user-id]')?.getAttribute('data-user-id') || 'Not logged in',
        'Permission': Notification.permission,
        'Support': 'Notification' in window ? 'Yes' : 'No',
        'Stored Count': storedNotifications.length,
    };

    document.getElementById('debugInfo').textContent = 
        Object.entries(info).map(([k, v]) => `${k}: ${v}`).join('\n');
}

function showPermissionStatus() {
    const status = Notification.permission;
    document.getElementById('permStatus').textContent = status;
    console.log('Permission:', status);
}

function requestPermission() {
    console.log('Requesting permission...');
    Notification.requestPermission().then(perm => {
        console.log('Response:', perm);
        showPermissionStatus();
        
        if (perm === 'granted') {
            new Notification('✅ Izin Notifikasi Diberikan', {
                body: 'Desktop notification sekarang aktif',
                tag: 'permission-test',
            });
        }
    });
}

function checkAPI() {
    const responseDiv = document.getElementById('apiResponse');
    responseDiv.textContent = 'Loading...';
    
    console.log('Checking API...');
    
    fetch('/api/notifications/unread', {
        credentials: 'same-origin',
        headers: {
            'Accept': 'application/json',
        }
    })
        .then(r => {
            console.log('Response:', r.status);
            if (!r.ok) {
                throw new Error(`HTTP ${r.status}`);
            }
            return r.json();
        })
        .then(data => {
            console.log('Data:', data);
            
            storedNotifications = data.notifications || [];
            
            let display = `✅ API Response OK\n\n`;
            display += `Unread Count: ${data.unread_count}\n`;
            display += `Total Notifications: ${data.notifications?.length || 0}\n\n`;
            
            if (data.notifications && data.notifications.length > 0) {
                display += `Notifications:\n`;
                data.notifications.forEach((n, i) => {
                    display += `\n${i + 1}. [${n.type}] ${n.title}\n`;
                    display += `   From: ${n.from}\n`;
                    display += `   Body: ${n.body}\n`;
                    display += `   Created: ${n.created_at}\n`;
                });
            } else {
                display += `No unread notifications yet.`;
            }
            
            responseDiv.textContent = display;
            updateDebugInfo();
        })
        .catch(err => {
            console.error('Error:', err);
            responseDiv.textContent = `❌ Error: ${err.message}`;
        });
}

function displayStored() {
    console.log('Displaying', storedNotifications.length, 'notifications');
    
    if (Notification.permission !== 'granted') {
        alert('Permission not granted. Click "Request Permission" first.');
        return;
    }
    
    if (storedNotifications.length === 0) {
        alert('No notifications to display. Click "Check Unread API" first.');
        return;
    }
    
    storedNotifications.forEach((notif, i) => {
        // Delay each notification
        setTimeout(() => {
            const title = `[${i + 1}/${storedNotifications.length}] ${notif.title}`;
            console.log('Showing:', title);
            
            new Notification(title, {
                body: notif.body,
                tag: `notif-${notif.id}`,
                requireInteraction: notif.type === 'task',
            });
        }, i * 1000);  // 1 second delay between each
    });
}

function testDirectNotif() {
    console.log('Test direct notification (like /notifications/test)');
    
    if (Notification.permission !== 'granted') {
        alert('Permission not granted!');
        return;
    }
    
    const notification = new Notification('Direct Test Notification', {
        body: 'This is a direct test without API call',
        tag: 'direct-test',
        requireInteraction: false
    });
    
    notification.onclick = () => {
        window.focus();
        notification.close();
    };
}

// On load
document.addEventListener('DOMContentLoaded', () => {
    showPermissionStatus();
    updateDebugInfo();
});
</script>
@endsection
