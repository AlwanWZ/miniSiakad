<!-- Notification Dropdown -->
<div style="position: relative; display: inline-block;">
    <!-- Notification Bell Icon with Badge -->
    @auth
    <button id="notificationBellBtn" onclick="window.location.href='{{ route('notifications.index') }}'" 
            style="position: relative; cursor: pointer; font-size: 20px; color: #64748b; transition: color 0.3s ease; text-decoration: none; display: flex; align-items: center; justify-content: center; background: none; border: none; padding: 8px;" 
            class="notification-icon" 
            onmouseover="this.style.color='#3b82f6'" 
            onmouseout="this.style.color='#64748b'" 
            title="Notifikasi">
        <i class="fas fa-bell"></i>
        @php
            $unreadCount = auth()->user()->notifications()->where('read', false)->count();
        @endphp
        @if($unreadCount > 0)
            <div id="notificationBadge" 
                 style="position: absolute; top: -8px; right: -8px; background: #ef4444; color: white; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 600; animation: pulse 2s infinite;">
                <span id="notificationCount">{{ $unreadCount }}</span>
            </div>
        @else
            <div id="notificationBadge" style="display: none; position: absolute; top: -8px; right: -8px; background: #ef4444; color: white; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 600; animation: pulse 2s infinite;">
                <span id="notificationCount">0</span>
            </div>
        @endif
    </button>
</div>

@endauth
