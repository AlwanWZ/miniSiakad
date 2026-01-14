<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Firebase VAPID Key for Web Push Notifications -->
    <meta name="firebase-vapid-key" content="{{ env('FIREBASE_VAPID_KEY', '') }}">
    <title>@yield('title') - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dark-mode.css') }}">
    <!-- Firebase SDK (CDN) -->
    <script src="https://www.gstatic.com/firebasejs/12.7.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/12.7.0/firebase-messaging-compat.js"></script>
    <!-- FCM Initialization (after Firebase SDK) -->
    <script defer src="{{ asset('fcm-init.js') }}"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Immediate Theme Load - No Flash -->
    <script>
        (function() {
            const STORAGE_KEY = 'app_theme';
            const DARK_CLASS = 'dark-mode';
            const savedTheme = localStorage.getItem(STORAGE_KEY) || 'light';
            
            if (savedTheme === 'dark') {
                document.documentElement.classList.add(DARK_CLASS);
            }
            
            // Disable transitions during initial load
            document.documentElement.style.transition = 'none';
        })();
    </script>

    <style>
        :root {
            --primary: #667eea;
            --primary-dark: #764ba2;
            --secondary: #3b82f6;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --light: #f8fafc;
            --dark: #0f172a;
            --gray: #64748b;
            --bg-light: #ffffff;
            --text-light: #0f172a;
            --border-light: #e2e8f0;
        }

        html.dark-mode {
            --bg-light: #0f172a;
            --text-light: #f1f5f9;
            --border-light: #334155;
        }

        html {
            scroll-behavior: smooth;
        }

        html, body {
            margin: 0;
            padding: 0;
        }

        body {
            background: #f1f5f9;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        html.dark-mode body {
            background: #0f172a !important;
            color: #f1f5f9 !important;
        }

        /* Enable transitions after initial load */
        html:not(.no-transition) body {
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .admin-wrapper {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 100vh;
        }

        .admin-sidebar {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100vh;
            overflow-y: auto;
            padding: 0;
            z-index: 1000;
        }

        html.dark-mode .admin-sidebar {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }

        .admin-sidebar-header {
            padding: 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .admin-sidebar-header h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-sidebar-nav {
            padding: 20px 0;
        }

        .admin-sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .admin-sidebar-nav a:hover {
            background: rgba(255, 255, 255, 0.08);
            color: white;
        }

        .admin-sidebar-nav a.active {
            background: rgba(59, 130, 246, 0.3);
            color: white;
            border-left-color: #3b82f6;
        }

        .admin-sidebar-nav a i {
            width: 20px;
            text-align: center;
        }

        .admin-content {
            grid-column: 2;
            padding: 32px;
            margin-left: 0;
        }

        .admin-topbar {
            background: white;
            padding: 20px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        html.dark-mode .admin-topbar {
            background: #1e293b;
            color: #f1f5f9;
        }

        .admin-topbar h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }

        .admin-topbar-actions {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .theme-toggle {
            background: none;
            border: none;
            color: #475569;
            cursor: pointer;
            font-size: 20px;
            padding: 8px 12px;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .theme-toggle:hover {
            background: #f1f5f9;
            color: #1e293b;
        }

        html.dark-mode .theme-toggle {
            color: #cbd5e1;
        }

        [data-toggle-theme] {
            background: rgba(255, 255, 255, 0.2) !important;
            color: white !important;
            border: 2px solid rgba(255, 255, 255, 0.3) !important;
        }

        html.dark-mode [data-toggle-theme] {
            background: rgba(255, 255, 255, 0.1) !important;
            border-color: rgba(255, 255, 255, 0.2) !important;
        }

        html.dark-mode .theme-toggle:hover {
            background: #334155;
            color: #f1f5f9;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        html.dark-mode .stat-card {
            background: #1e293b;
            color: #f1f5f9;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .stat-card-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 16px;
        }

        .stat-card-value {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .stat-card-label {
            font-size: 14px;
            color: #94a3b8;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5568d3, #6a3f90);
            color: white;
        }

        .table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
        }

        html.dark-mode .table {
            background: #1e293b;
            color: #f1f5f9;
        }

        .table thead th {
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            font-weight: 600;
            color: #0f172a;
        }

        html.dark-mode .table thead th {
            background: #0f172a;
            border-bottom: 2px solid #334155;
            color: #f1f5f9;
        }

        .table tbody tr {
            border-bottom: 1px solid #e2e8f0;
            transition: background-color 0.2s ease;
        }

        html.dark-mode .table tbody tr {
            border-bottom: 1px solid #334155;
        }

        .table tbody tr:hover {
            background: #f8fafc;
        }

        html.dark-mode .table tbody tr:hover {
            background: #0f172a;
        }

        .badge {
            font-weight: 600;
            padding: 6px 12px;
        }

        .form-control, .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 12px;
            background-color: #ffffff;
            color: #1e293b;
        }

        html.dark-mode .form-control,
        html.dark-mode .form-select {
            background: #1e293b;
            color: #f1f5f9;
            border-color: #334155;
        }

        html.dark-mode .form-control::placeholder {
            color: #94a3b8;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background-color: #ffffff;
            color: #1e293b;
        }

        html.dark-mode .form-control:focus,
        html.dark-mode .form-select:focus {
            background: #1e293b;
            color: #f1f5f9;
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
            margin-bottom: 24px;
        }

        /* ========== COMPREHENSIVE DARK MODE ========== */
        
        /* BASE DARK MODE COLORS & CONTRAST */
        html.dark-mode {
            --dm-bg-primary: #0f172a;
            --dm-bg-secondary: #1e293b;
            --dm-text-primary: #f1f5f9;
            --dm-text-secondary: #cbd5e1;
            --dm-text-muted: #94a3b8;
            --dm-border: #334155;
            --dm-border-light: #475569;
            --dm-accent: #60a5fa;
            --dm-success: #10b981;
            --dm-warning: #f59e0b;
            --dm-danger: #ef4444;
        }

        /* Tables */
        table {
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        html.dark-mode table {
            background: var(--dm-bg-secondary);
            color: var(--dm-text-primary);
        }

        html.dark-mode table thead {
            background: var(--dm-bg-primary);
        }

        html.dark-mode table thead th {
            color: var(--dm-text-primary);
            border-color: var(--dm-border);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        html.dark-mode table tbody td {
            border-color: var(--dm-border);
            color: var(--dm-text-secondary);
        }

        html.dark-mode table tbody tr {
            transition: background-color 0.2s ease;
        }

        html.dark-mode table tbody tr:hover {
            background: var(--dm-border-light);
        }

        html.dark-mode table tbody tr:hover td {
            color: var(--dm-text-primary);
        }

        /* Cards & Boxes */
        html.dark-mode [style*="background: white"] {
            background: var(--dm-bg-secondary) !important;
            color: var(--dm-text-primary) !important;
            border-color: var(--dm-border) !important;
        }

        html.dark-mode .card {
            background: var(--dm-bg-secondary);
            border-color: var(--dm-border);
            color: var(--dm-text-primary);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        html.dark-mode .card-header {
            background: var(--dm-bg-primary);
            border-color: var(--dm-border);
            color: var(--dm-text-primary);
        }

        html.dark-mode .card-footer {
            background: var(--dm-bg-primary);
            border-color: var(--dm-border);
        }

        html.dark-mode .stat-card {
            background: var(--dm-bg-secondary);
            color: var(--dm-text-primary);
            border-color: var(--dm-border);
        }

        /* Badges - Enhanced Contrast */
        html.dark-mode .badge {
            transition: all 0.3s ease;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
        }

        html.dark-mode .badge-primary {
            background: #1e40af;
            color: #e0e7ff;
        }

        html.dark-mode .badge-success {
            background: #065f46;
            color: #86efac;
        }

        html.dark-mode .badge-danger {
            background: #7f1d1d;
            color: #fca5a5;
        }

        html.dark-mode .badge-warning {
            background: #78350f;
            color: #fcd34d;
        }

        html.dark-mode .badge-info {
            background: #164e63;
            color: #67e8f9;
        }

        html.dark-mode .badge-secondary {
            background: #475569;
            color: #e2e8f0;
        }

        /* Modals - Enhanced for Dark Mode */
        html.dark-mode .modal-content {
            background: var(--dm-bg-secondary);
            color: var(--dm-text-primary);
            border-color: var(--dm-border);
        }

        html.dark-mode .modal-header {
            background: var(--dm-bg-primary);
            border-bottom-color: var(--dm-border);
            color: var(--dm-text-primary);
        }

        html.dark-mode .modal-footer {
            background: var(--dm-bg-primary);
            border-top-color: var(--dm-border);
        }

        html.dark-mode .modal-header .btn-close {
            filter: brightness(1.2);
            opacity: 0.8;
        }

        html.dark-mode .modal-header .btn-close:hover {
            opacity: 1;
        }

        html.dark-mode .modal-body {
            color: var(--dm-text-secondary);
        }

        /* Text colors - Enhanced Contrast */
        html.dark-mode h1, 
        html.dark-mode h2, 
        html.dark-mode h3, 
        html.dark-mode h4, 
        html.dark-mode h5, 
        html.dark-mode h6 {
            color: var(--dm-text-primary);
            font-weight: 700;
        }

        html.dark-mode p {
            color: var(--dm-text-secondary);
        }

        html.dark-mode label {
            color: var(--dm-text-secondary);
            font-weight: 500;
        }

        html.dark-mode small, html.dark-mode .small {
            color: var(--dm-text-muted);
        }

        html.dark-mode a {
            color: var(--dm-accent);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        html.dark-mode a:hover {
            color: #93c5fd;
            text-decoration: underline;
        }

        /* Buttons - Enhanced Dark Mode */
        html.dark-mode .btn {
            transition: all 0.3s ease;
            font-weight: 600;
        }

        html.dark-mode .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-color: #1d4ed8;
            color: var(--dm-text-primary);
        }

        html.dark-mode .btn-primary:hover {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            border-color: #1e40af;
        }

        html.dark-mode .btn-secondary {
            background: var(--dm-border-light);
            border-color: var(--dm-border-light);
            color: var(--dm-text-primary);
        }

        html.dark-mode .btn-secondary:hover {
            background: #64748b;
            border-color: #64748b;
        }

        html.dark-mode .btn-light {
            background: var(--dm-bg-primary);
            border-color: var(--dm-border);
            color: var(--dm-text-primary);
        }

        html.dark-mode .btn-light:hover {
            background: var(--dm-border-light);
            border-color: var(--dm-border-light);
            color: var(--dm-text-primary);
        }

        html.dark-mode .btn-success {
            background: var(--dm-success);
            border-color: var(--dm-success);
            color: white;
        }

        html.dark-mode .btn-danger {
            background: var(--dm-danger);
            border-color: var(--dm-danger);
            color: white;
        }

        html.dark-mode .btn-warning {
            background: var(--dm-warning);
            border-color: var(--dm-warning);
            color: #000;
        }

        /* Input fields - Better Dark Mode */
        html.dark-mode .form-control,
        html.dark-mode .form-select,
        html.dark-mode textarea {
            background: var(--dm-bg-primary);
            color: var(--dm-text-primary);
            border-color: var(--dm-border);
            transition: all 0.3s ease;
        }

        html.dark-mode .form-control::placeholder,
        html.dark-mode textarea::placeholder {
            color: var(--dm-text-muted);
        }

        html.dark-mode .form-control:focus,
        html.dark-mode .form-select:focus,
        html.dark-mode textarea:focus {
            background: var(--dm-bg-secondary);
            color: var(--dm-text-primary);
            border-color: var(--dm-accent);
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.1);
        }

        html.dark-mode .input-group-text {
            background: var(--dm-bg-primary);
            border-color: var(--dm-border);
            color: var(--dm-text-secondary);
        }

        /* Borders and separators */
        html.dark-mode hr {
            border-color: var(--dm-border);
            opacity: 0.5;
        }

        html.dark-mode .divider {
            background: var(--dm-border);
        }

        /* Alerts - Enhanced Contrast */
        html.dark-mode .alert {
            border-radius: 8px;
            font-weight: 500;
        }

        html.dark-mode .alert-primary {
            background: #1e3a8a;
            color: #e0e7ff;
            border-color: #1e40af;
        }

        html.dark-mode .alert-success {
            background: #064e3b;
            color: #86efac;
            border-color: #065f46;
        }

        html.dark-mode .alert-danger {
            background: #7f1d1d;
            color: #fca5a5;
            border-color: #991b1b;
        }

        html.dark-mode .alert-warning {
            background: #78350f;
            color: #fcd34d;
            border-color: #92400e;
        }

        html.dark-mode .alert-info {
            background: #164e63;
            color: #67e8f9;
            border-color: #06b6d4;
        }

        /* Dropdowns */
        html.dark-mode .dropdown-menu {
            background: var(--dm-bg-secondary);
            border-color: var(--dm-border);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
        }

        html.dark-mode .dropdown-item {
            color: var(--dm-text-secondary);
            transition: all 0.2s ease;
        }

        html.dark-mode .dropdown-item:hover {
            background: var(--dm-border-light);
            color: var(--dm-text-primary);
        }

        html.dark-mode .dropdown-divider {
            border-color: var(--dm-border);
        }

        /* Pagination */
        html.dark-mode .pagination {
            gap: 4px;
        }

        html.dark-mode .page-link {
            background: var(--dm-bg-secondary);
            color: var(--dm-accent);
            border-color: var(--dm-border);
            transition: all 0.2s ease;
        }

        html.dark-mode .page-link:hover {
            background: var(--dm-border-light);
            color: #93c5fd;
        }

        html.dark-mode .page-item.active .page-link {
            background: var(--dm-accent);
            border-color: var(--dm-accent);
            color: var(--dm-bg-primary);
        }

        /* Breadcrumbs */
        html.dark-mode .breadcrumb {
            background: transparent;
            gap: 8px;
        }

        html.dark-mode .breadcrumb-item {
            color: var(--dm-text-secondary);
        }

        html.dark-mode .breadcrumb-item.active {
            color: var(--dm-text-primary);
            font-weight: 600;
        }

        html.dark-mode .breadcrumb-item a {
            color: var(--dm-accent);
        }

        /* Navbar styling in dark mode */
        html.dark-mode .navbar {
            background: var(--dm-bg-secondary);
            border-bottom: 1px solid var(--dm-border);
        }

        html.dark-mode .navbar-text {
            color: var(--dm-text-secondary);
        }

        /* Scrollbar styling */
        html.dark-mode ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        html.dark-mode ::-webkit-scrollbar-track {
            background: var(--dm-bg-primary);
        }

        html.dark-mode ::-webkit-scrollbar-thumb {
            background: var(--dm-border-light);
            border-radius: 4px;
        }

        html.dark-mode ::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }

        /* Code blocks */
        html.dark-mode code {
            background: var(--dm-bg-primary);
            color: var(--dm-accent);
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'Monaco', 'Courier New', monospace;
        }

        html.dark-mode pre {
            background: var(--dm-bg-primary);
            color: var(--dm-text-secondary);
            border: 1px solid var(--dm-border);
            border-radius: 8px;
            padding: 16px;
        }

        @media (max-width: 768px) {
            .admin-wrapper {
                grid-template-columns: 1fr;
            }

            .admin-sidebar {
                width: 100%;
                height: auto;
                position: relative;
                border-radius: 0;
            }

            .admin-content {
                grid-column: 1;
                padding: 16px;
            }

            .admin-sidebar-nav {
                display: flex;
                gap: 8px;
                padding: 12px;
            }

            .admin-sidebar-nav a {
                padding: 8px 12px;
                font-size: 12px;
            }
        }

        /* Task item styling for better contrast */
        div[style*="background: #fef3c7"],
        div[style*="background: #fee2e2"],
        div[style*="background: #dbeafe"] {
            transition: all 0.3s ease;
        }

        /* Dark mode task items */
        html.dark-mode div[style*="background: #fef3c7"],
        html.dark-mode div[style*="background: #fee2e2"],
        html.dark-mode div[style*="background: #dbeafe"] {
            background: var(--dm-bg-secondary) !important;
            border-color: var(--dm-border-light) !important;
        }

        html.dark-mode div[style*="color: #42526e"] {
            color: var(--dm-text-primary) !important;
        }

        html.dark-mode div[style*="color: #666d7d"] {
            color: var(--dm-text-secondary) !important;
        }

        /* Pulse Animation for Active Status */
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
                opacity: 1;
            }
            50% {
                opacity: 0.8;
            }
            100% {
                box-shadow: 0 0 0 8px rgba(16, 185, 129, 0);
                opacity: 0;
            }
        }

        @keyframes pulse-scale {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        .pulse-scale {
            animation: pulse-scale 2s infinite;
        }

        /* Global Admin Cards - Light Mode */
        div[style*="background: white"][style*="border-radius: 12px"],
        div[style*="background: white"][style*="border-radius: 14px"] {
            background: white !important;
            color: #1e293b !important;
        }

        /* Global Admin Cards - Dark Mode */
        html.dark-mode div[style*="background: white"][style*="border-radius: 12px"],
        html.dark-mode div[style*="background: white"][style*="border-radius: 14px"] {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3) !important;
        }

        /* Table Styling - Dark Mode */
        html.dark-mode .table {
            background: #1e293b !important;
            color: #f1f5f9 !important;
        }

        html.dark-mode .table thead th {
            background: #0f172a !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }

        html.dark-mode .table tbody td {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }

        html.dark-mode .table tbody tr:hover {
            background: #334155 !important;
        }

        /* Form Controls - Dark Mode */
        html.dark-mode .form-control,
        html.dark-mode .form-select {
            background: #0f172a !important;
            border-color: #334155 !important;
            color: #f1f5f9 !important;
        }

        html.dark-mode .form-control::placeholder {
            color: #94a3b8 !important;
        }

        html.dark-mode .form-control:focus,
        html.dark-mode .form-select:focus {
            background: #0f172a !important;
            border-color: #3b82f6 !important;
            color: #f1f5f9 !important;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25) !important;
        }

        /* Text Colors - Dark Mode */
        html.dark-mode div[style*="color: #94a3b8"] {
            color: #cbd5e1 !important;
        }

        html.dark-mode div[style*="color: #64748b"] {
            color: #cbd5e1 !important;
        }

        /* Badge Styling - Dark Mode Optimized */
        .badge {
            font-weight: 600 !important;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                <h2><i class="fas fa-shield-alt"></i> Admin Panel</h2>
            </div>
            <nav class="admin-sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    <span>User Management</span>
                </a>
                <a href="{{ route('admin.roles.index') }}" class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                    <i class="fas fa-lock"></i>
                    <span>Role & Akses</span>
                </a>
                <a href="{{ route('admin.prodi.index') }}" class="{{ request()->routeIs('admin.prodi.*') ? 'active' : '' }}">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Data Akademik</span>
                </a>
                <a href="{{ route('admin.jadwal.index') }}" class="{{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Jadwal</span>
                </a>
                <a href="{{ route('admin.khs.index') }}" class="{{ request()->routeIs('admin.khs.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i>
                    <span>KHS / Nilai</span>
                </a>
                <a href="{{ route('announcements.index') }}" class="{{ request()->routeIs('announcements.*') ? 'active' : '' }}">
                    <i class="fas fa-bullhorn"></i>
                    <span>Pengumuman</span>
                </a>
                <a href="{{ route('admin.monitoring.index') }}" class="{{ request()->routeIs('admin.monitoring.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Monitoring</span>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </nav>

            <div style="padding: 20px 0; border-top: 1px solid rgba(255, 255, 255, 0.2); margin-top: 20px;">
                <button data-toggle-theme onclick="window.toggleTheme && window.toggleTheme(event)" style="width: calc(100% - 48px); margin: 0 24px 12px 24px; padding: 12px 16px; background: rgba(255, 255, 255, 0.2); color: white; border: 2px solid rgba(255, 255, 255, 0.3); border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 14px;" onmouseover="this.style.background='rgba(255, 255, 255, 0.3)'; this.style.boxShadow='0 4px 12px rgba(0, 0, 0, 0.2)'" onmouseout="this.style.background='rgba(255, 255, 255, 0.2)'; this.style.boxShadow='none'">
                    <i class="fas fa-moon"></i>
                    <span data-theme-label>Dark Mode</span>
                </button>

                <form action="{{ route('logout') }}" method="POST" style="margin: 0 24px;">
                    @csrf
                    <button type="submit" style="width: 100%; margin-top: 12px; padding: 12px 16px; background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 14px;" onmouseover="this.style.background='linear-gradient(135deg, #dc2626, #b91c1c)'; this.style.boxShadow='0 4px 12px rgba(239, 68, 68, 0.3)'" onmouseout="this.style.background='linear-gradient(135deg, #ef4444, #dc2626)'; this.style.boxShadow='none'">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Content -->
        <main class="admin-content">
            @yield('content')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        // Enable transitions after page fully loads
        window.addEventListener('load', function() {
            document.documentElement.style.transition = '';
        });

        // Fallback/Direct implementation of theme toggle
        if (!window.toggleTheme) {
            window.toggleTheme = function(e) {
                if (e) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                
                const STORAGE_KEY = 'app_theme';
                const DARK_CLASS = 'dark-mode';
                const html = document.documentElement;
                const isDark = html.classList.contains(DARK_CLASS);
                const newTheme = isDark ? 'light' : 'dark';
                
                if (newTheme === 'dark') {
                    html.classList.add(DARK_CLASS);
                } else {
                    html.classList.remove(DARK_CLASS);
                }
                
                localStorage.setItem(STORAGE_KEY, newTheme);
                
                // Update all toggle buttons
                document.querySelectorAll('[data-toggle-theme]').forEach(btn => {
                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.className = newTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
                    }
                    const label = btn.querySelector('[data-theme-label]');
                    if (label) {
                        label.textContent = newTheme === 'dark' ? 'Light Mode' : 'Dark Mode';
                    }
                });
            };
        }

        // Ensure all theme toggle buttons work properly
        document.addEventListener('DOMContentLoaded', function() {
            // Setup any existing buttons
            document.querySelectorAll('[data-toggle-theme]').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    window.toggleTheme(e);
                });
            });

            // Watch for any dynamically added buttons
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.addedNodes.length) {
                        mutation.addedNodes.forEach(function(node) {
                            if (node.nodeType === 1) {
                                if (node.hasAttribute && node.hasAttribute('data-toggle-theme')) {
                                    node.addEventListener('click', function(e) {
                                        e.preventDefault();
                                        e.stopPropagation();
                                        window.toggleTheme(e);
                                    });
                                }
                                node.querySelectorAll && node.querySelectorAll('[data-toggle-theme]').forEach(btn => {
                                    btn.addEventListener('click', function(e) {
                                        e.preventDefault();
                                        e.stopPropagation();
                                        window.toggleTheme(e);
                                    });
                                });
                            }
                        });
                    }
                });
            });

            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        });
    </script>
</body>
</html>
