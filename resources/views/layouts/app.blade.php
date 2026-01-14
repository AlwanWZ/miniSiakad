<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @auth
        <meta name="user-id" content="{{ Auth::id() }}">
    @endauth
    <!-- Firebase VAPID Key for Web Push Notifications -->
    <meta name="firebase-vapid-key" content="{{ env('FIREBASE_VAPID_KEY', '') }}">
    <title>@yield('title', 'Application') - miniSiakad</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark-mode.css') }}">
    <!-- Chart.js Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <!-- Firebase SDK (CDN) -->
    <script src="https://www.gstatic.com/firebasejs/12.7.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/12.7.0/firebase-messaging-compat.js"></script>
    <!-- Load Bootstrap & Theme as standalone scripts (not modules) -->
    <script defer src="{{ asset('js/bootstrap.js') }}"></script>
    <script defer src="{{ asset('js/theme.js') }}"></script>
    <!-- Notification Permission Helper (must load before poller) -->
    <script defer src="{{ asset('js/notification-permission-helper.js') }}"></script>
    <!-- FCM Token Manager (NEW - Simplified) -->
    <script defer src="{{ asset('js/fcm-token-manager.js') }}"></script>
    <!-- Desktop Notification Poller (for real-time notifications) -->
    <script defer src="{{ asset('js/desktop-notification-poller.js') }}"></script>
    <!-- Load app.js as module -->
    <script type="module" defer src="{{ asset('js/app.js') }}"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            background: #f8fafc;
            color: #1e293b;
            transition: background 0.3s ease, color 0.3s ease;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f8fafc;
            color: #1e293b;
            min-height: 100vh;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        html.dark-mode {
            background: #0f172a;
            color: #f1f5f9;
            transition: background 0.3s ease, color 0.3s ease;
        }

        html.dark-mode body {
            background: #0f172a;
            color: #f1f5f9;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
    </style>
    @yield('styles')
    <!-- Dashboard Calendar Styles (Global) -->
    @include('components.dashboard-calendar-styles')
</head>
<body>
    @include('components.navbar')

    <main style="min-height: calc(100vh - 80px); background: inherit; display: block; width: 100%; padding: 0;">
        @yield('content')
    </main>

    <script>
        // Dark mode toggle - Unified with theme.js
        function toggleTheme(event) {
            if (event) event.preventDefault();
            const html = document.documentElement;
            const isDark = html.classList.contains('dark-mode');
            
            if (isDark) {
                html.classList.remove('dark-mode');
                localStorage.setItem('app_theme', 'light');
            } else {
                html.classList.add('dark-mode');
                localStorage.setItem('app_theme', 'dark');
            }
        }

        window.toggleTheme = toggleTheme;

        // Load dark mode preference - Using consistent storage key
        const savedTheme = localStorage.getItem('app_theme') || 'light';
        if (savedTheme === 'dark') {
            document.documentElement.classList.add('dark-mode');
        } else {
            document.documentElement.classList.remove('dark-mode');
        }
    </script>

    <!-- Dashboard Calendar Modal (Full Featured - Accessible from All Pages) -->
    @include('components.dashboard-calendar-modal')

    <!-- Ensure modal script is ready -->
    <script>
        // Wait for DOM ready and verify modal is loaded
        document.addEventListener('DOMContentLoaded', function() {
            let attempts = 0;
            const checkModal = setInterval(() => {
                if (typeof openCalendarModal === 'function') {
                    console.log('[App] ✓ Calendar modal loaded');
                    window.openCalendarModal = openCalendarModal;
                    clearInterval(checkModal);
                } else {
                    attempts++;
                    if (attempts > 30) {
                        console.warn('[App] Modal delayed but will work when needed');
                        clearInterval(checkModal);
                    }
                }
            }, 50);
        });
    </script>

    <!-- Firebase SDK -->
    <script src="https://www.gstatic.com/firebasejs/10.0.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.0.0/firebase-messaging-compat.js"></script>
    
    <!-- FCM Registration -->
    <script src="{{ asset('js/fcm-registration.js') }}"></script>

    @yield('scripts')
</body>
</html>
