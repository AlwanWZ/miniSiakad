@extends('layouts.app')

@section('title', 'Notification Debug')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-lg-8">
            <h2>🔍 Notification Polling Debug</h2>
            
            <div class="card mb-4">
                <div class="card-body">
                    <h5>System Status</h5>
                    <div id="statusDiv" style="background: #f5f5f5; padding: 15px; border-radius: 8px; font-family: monospace; font-size: 12px; white-space: pre-wrap; line-height: 1.6;">
                        Loading...
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h5>Polling Log</h5>
                    <div id="logDiv" style="background: #f5f5f5; padding: 15px; border-radius: 8px; font-family: monospace; font-size: 12px; white-space: pre-wrap; line-height: 1.6; max-height: 400px; overflow-y: auto;">
                        Waiting for polls...
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5>Test Actions</h5>
                    <button class="btn btn-primary" onclick="testPermission()">Test Permission</button>
                    <button class="btn btn-success" onclick="manualPoll()">Manual Poll Now</button>
                    <button class="btn btn-warning" onclick="clearLog()">Clear Log</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let pollLog = [];

function log(msg) {
    const time = new Date().toLocaleTimeString();
    const logEntry = `[${time}] ${msg}`;
    pollLog.push(logEntry);
    
    // Keep only last 50 entries
    if (pollLog.length > 50) {
        pollLog.shift();
    }
    
    const logDiv = document.getElementById('logDiv');
    logDiv.textContent = pollLog.join('\n');
    logDiv.scrollTop = logDiv.scrollHeight;
}

function updateStatus() {
    const status = {
        'User ID': document.querySelector('[data-user-id]')?.getAttribute('data-user-id') || 'Not logged in',
        'Notification Support': 'Notification' in window ? 'Yes' : 'No',
        'Permission': Notification.permission,
        'Poller Running': window.desktopNotificationPoller?.timerId ? 'Yes (' + window.desktopNotificationPoller.timerId + ')' : 'No',
        'Last Notification IDs': window.desktopNotificationPoller?.lastNotificationIds?.length || 0,
    };

    const statusDiv = document.getElementById('statusDiv');
    statusDiv.textContent = Object.entries(status)
        .map(([k, v]) => `${k}: ${v}`)
        .join('\n');

    log('Status updated');
}

function testPermission() {
    log('Testing permission...');
    
    if (!('Notification' in window)) {
        log('❌ Notification not supported');
        return;
    }

    if (Notification.permission === 'granted') {
        log('✅ Permission already granted');
        new Notification('Test Notification', {
            body: 'Permission is working!',
            tag: 'test',
        });
    } else if (Notification.permission === 'default') {
        log('🔔 Requesting permission...');
        Notification.requestPermission().then(perm => {
            log('Permission response: ' + perm);
            updateStatus();
        });
    } else {
        log('❌ Permission denied');
    }
}

function manualPoll() {
    log('🔄 Manual poll triggered...');
    
    fetch('/api/notifications/unread', {
        credentials: 'same-origin',
        headers: { 'Accept': 'application/json' }
    })
        .then(r => {
            log(`Response: ${r.status} ${r.statusText}`);
            if (!r.ok) throw new Error(`HTTP ${r.status}`);
            return r.json();
        })
        .then(data => {
            log(`✅ Got data: ${data.notifications?.length || 0} unread`);
            if (data.notifications?.length > 0) {
                log('Notifications:');
                data.notifications.forEach(n => {
                    log(`  - [${n.type}] ${n.title}`);
                });
            }
        })
        .catch(err => {
            log(`❌ Error: ${err.message}`);
        });
}

function clearLog() {
    pollLog = [];
    document.getElementById('logDiv').textContent = 'Log cleared';
    log('Log cleared');
}

// Setup auto logging from global poller
if (window.desktopNotificationPoller) {
    const originalPoll = window.desktopNotificationPoller.poll;
    window.desktopNotificationPoller.poll = function() {
        log('📊 Polling...');
        originalPoll.call(this);
    };

    const originalDisplay = window.desktopNotificationPoller.displayNotification;
    window.desktopNotificationPoller.displayNotification = function(notif) {
        log(`🔔 Displaying: [${notif.type}] ${notif.title}`);
        originalDisplay.call(this, notif);
    };
}

// Initial status
document.addEventListener('DOMContentLoaded', () => {
    log('Debug page loaded');
    updateStatus();
    setInterval(updateStatus, 5000);
});
</script>
@endsection
