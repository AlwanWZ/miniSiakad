<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Firebase VAPID Key for Web Push Notifications -->
    <meta name="firebase-vapid-key" content="{{ env('FIREBASE_VAPID_KEY', '') }}">
    <title>@yield('title', 'Dashboard') - Mini Siakad</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark-mode.css') }}">
    <!-- Firebase SDK (CDN) -->
    <script src="https://www.gstatic.com/firebasejs/12.7.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/12.7.0/firebase-messaging-compat.js"></script>
    <!-- FCM Initialization (after Firebase SDK) -->
    <script defer src="{{ asset('fcm-init.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script>
        const savedTheme = localStorage.getItem('app_theme') || 'light';
        if (savedTheme === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f0f4f8 25%, #e8f1f7 50%, #f0f4f8 75%, #f8fafc 100%);
            background-size: 400% 400%;
            background-attachment: fixed;
            color: #1e293b;
            line-height: 1.6;
            transition: background-color 0.3s ease, color 0.3s ease;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(59, 130, 246, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(99, 102, 241, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(34, 197, 234, 0.03) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        body > * {
            position: relative;
            z-index: 1;
        }

        html.dark-mode body {
            background: linear-gradient(135deg, #0f172a 0%, #1a1f3a 25%, #16213e 50%, #1a1f3a 75%, #0f172a 100%) !important;
            background-size: 400% 400%;
            background-attachment: fixed;
            color: #e2e8f0 !important;
        }

        html.dark-mode body::before {
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(102, 126, 234, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(14, 165, 233, 0.05) 0%, transparent 50%);
        }

        /* Layout Container */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* ========== SIDEBAR ========== */
        .sidebar {
            width: 280px;
            background: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: background-color 0.3s ease;
        }

        html.dark-mode .sidebar {
            background: #1e293b;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.3);
        }

        .sidebar-header {
            padding: 24px;
            border-bottom: 1px solid #e2e8f0;
            transition: border-color 0.3s ease;
        }

        html.dark-mode .sidebar-header {
            border-bottom: 1px solid #334155;
        }

        .sidebar-logo {
            font-size: 20px;
            font-weight: 700;
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .sidebar-logo i {
            color: #3b82f6;
            -webkit-text-fill-color: #3b82f6;
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 0;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu-item {
            margin: 4px 0;
        }

        .sidebar-menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
            position: relative;
        }

        html.dark-mode .sidebar-menu-link {
            color: #94a3b8;
        }

        .sidebar-menu-link:hover {
            background: #f8fafc;
            color: #3b82f6;
        }

        html.dark-mode .sidebar-menu-link:hover {
            background: #334155;
            color: #60a5fa;
        }

        .sidebar-menu-link.active {
            background: #f0f9ff;
            color: #3b82f6;
            font-weight: 600;
        }

        html.dark-mode .sidebar-menu-link.active {
            background: #1e40af;
            color: #93c5fd;
        }

        .sidebar-menu-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: #3b82f6;
        }

        .sidebar-menu-link i {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-footer {
            padding: 20px 24px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            transition: all 0.3s ease;
        }

        html.dark-mode .sidebar-footer {
            border-top: 1px solid #334155;
            background: #0f172a;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .sidebar-user-avatar {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
            flex-shrink: 0;
        }

        .sidebar-user-info h4 {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 2px;
            transition: color 0.3s ease;
        }

        html.dark-mode .sidebar-user-info h4 {
            color: #e2e8f0;
        }

        .sidebar-user-info p {
            font-size: 12px;
            color: #94a3b8;
            transition: color 0.3s ease;
        }

        html.dark-mode .sidebar-user-info p {
            color: #64748b;
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            margin-left: 280px;
            flex: 1;
            padding: 32px;
            width: calc(100% - 280px);
            background: #f8fafc;
            transition: background-color 0.3s ease;
        }

        html.dark-mode .main-content {
            background: #0f172a;
        }

        .page-header {
            margin-bottom: 32px;
        }

        .page-header h1 {
            font-size: 32px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
            transition: color 0.3s ease;
        }

        html.dark-mode .page-header h1 {
            color: #f1f5f9;
        }

        .page-header p {
            color: #64748b;
            font-size: 15px;
            transition: color 0.3s ease;
        }

        html.dark-mode .page-header p {
            color: #cbd5e1;
        }

        /* ========== CARDS ========== */
        .card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            margin-bottom: 24px;
            transition: all 0.2s ease;
        }

        html.dark-mode .card {
            background: #1e293b;
            border: 1px solid #334155;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }

        .card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        html.dark-mode .card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: color 0.3s ease;
        }

        html.dark-mode .card-title {
            color: #f1f5f9;
        }

        .card-title i {
            color: #3b82f6;
            font-size: 20px;
        }

        /* ========== STATS GRID ========== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border-left: 4px solid #3b82f6;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        html.dark-mode .stat-card {
            background: #1e293b;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }

        html.dark-mode .stat-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
        }

        .stat-card h4 {
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            transition: color 0.3s ease;
        }

        html.dark-mode .stat-card h4 {
            color: #94a3b8;
        }

        .stat-card .value {
            font-size: 36px;
            font-weight: 800;
            color: #3b82f6;
            line-height: 1;
        }

        .stat-card:nth-child(1) { 
            background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
            border-left-color: #3b82f6;
        }
        html.dark-mode .stat-card:nth-child(1) {
            background: linear-gradient(135deg, #1e3a8a, #1e40af) !important;
        }
        .stat-card:nth-child(1) .value { color: #3b82f6; }

        .stat-card:nth-child(2) { 
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border-left-color: #f59e0b; 
        }
        html.dark-mode .stat-card:nth-child(2) {
            background: linear-gradient(135deg, #78350f, #92400e) !important;
        }
        .stat-card:nth-child(2) .value { color: #f59e0b; }

        .stat-card:nth-child(3) { 
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
            border-left-color: #10b981; 
        }
        html.dark-mode .stat-card:nth-child(3) {
            background: linear-gradient(135deg, #064e3b, #047857) !important;
        }
        .stat-card:nth-child(3) .value { color: #10b981; }

        .stat-card:nth-child(4) { 
            background: linear-gradient(135deg, #f3e8ff, #e9d5ff);
            border-left-color: #8b5cf6; 
        }
        html.dark-mode .stat-card:nth-child(4) {
            background: linear-gradient(135deg, #581c87, #7c3aed) !important;
        }
        .stat-card:nth-child(4) .value { color: #8b5cf6; }

        /* ========== PROFILE SECTION ========== */
        .profile-grid {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 24px;
            align-items: center;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 42px;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .profile-info h2 {
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .profile-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-top: 16px;
        }

        .profile-detail-item label {
            display: block;
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .profile-detail-item p {
            font-size: 15px;
            font-weight: 600;
            color: #1e293b;
            transition: color 0.3s ease;
        }

        html.dark-mode .profile-detail-item p {
            color: #e2e8f0;
        }

        /* ========== BUTTONS ========== */
        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            justify-content: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #475569;
            transition: all 0.2s ease;
        }

        html.dark-mode .btn-secondary {
            background: #334155;
            color: #cbd5e1;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        html.dark-mode .btn-secondary:hover {
            background: #475569;
        }

        .btn-info {
            background: #06b6d4;
            color: white;
        }

        .btn-info:hover {
            background: #0891b2;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-warning:hover {
            background: #d97706;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        /* ========== ACTIONS GRID ========== */
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
        }

        /* ========== TABLE ========== */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead tr {
            border-bottom: 2px solid #e2e8f0;
            transition: border-color 0.3s ease;
        }

        html.dark-mode table thead tr {
            border-bottom: 2px solid #334155;
        }

        table th {
            padding: 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: color 0.3s ease;
        }

        html.dark-mode table th {
            color: #94a3b8;
        }

        table td {
            padding: 16px 12px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
            color: #475569;
            transition: all 0.3s ease;
        }

        html.dark-mode table td {
            border-bottom: 1px solid #334155;
            color: #cbd5e1;
        }

        table tbody tr:hover {
            background: #f8fafc;
        }

        html.dark-mode table tbody tr:hover {
            background: #334155;
        }

        /* ========== SCHEDULE & TASK ITEMS ========== */
        .item-box {
            padding: 20px;
            background: #f8fafc;
            border-radius: 12px;
            border-left: 4px solid #3b82f6;
            margin-bottom: 16px;
            transition: all 0.2s ease;
        }

        html.dark-mode .item-box {
            background: #1e293b;
            border-left: 4px solid #60a5fa;
        }

        .item-box:hover {
            background: #f1f5f9;
            transform: translateX(4px);
        }

        html.dark-mode .item-box:hover {
            background: #334155;
        }

        .item-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 12px;
        }

        .item-title {
            font-size: 16px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 4px;
            transition: color 0.3s ease;
        }

        html.dark-mode .item-title {
            color: #f1f5f9;
        }

        .item-subtitle {
            font-size: 13px;
            color: #64748b;
            transition: color 0.3s ease;
        }

        html.dark-mode .item-subtitle {
            color: #cbd5e1;
        }

        .item-meta {
            display: flex;
            gap: 20px;
            font-size: 13px;
            color: #64748b;
            margin-top: 8px;
            transition: color 0.3s ease;
        }

        html.dark-mode .item-meta {
            color: #cbd5e1;
        }

        .item-meta i {
            margin-right: 6px;
        }

        /* ========== BADGES ========== */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .badge-blue {
            background: #dbeafe;
            color: #1e40af;
        }

        html.dark-mode .badge-blue {
            background: #1e40af;
            color: #93c5fd;
        }

        .badge-yellow {
            background: #fef3c7;
            color: #92400e;
        }

        html.dark-mode .badge-yellow {
            background: #92400e;
            color: #fef3c7;
        }

        .badge-green {
            background: #d1fae5;
            color: #065f46;
        }

        html.dark-mode .badge-green {
            background: #065f46;
            color: #d1fae5;
        }

        .badge-red {
            background: #fee2e2;
            color: #991b1b;
        }

        html.dark-mode .badge-red {
            background: #991b1b;
            color: #fee2e2;
        }

        .badge-purple {
            background: #ede9fe;
            color: #5b21b6;
        }

        html.dark-mode .badge-purple {
            background: #5b21b6;
            color: #ede9fe;
        }

        /* ========== EMPTY STATE ========== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #cbd5e1;
        }

        html.dark-mode .empty-state {
            color: #64748b;
        }

        .empty-state i {
            font-size: 64px;
            opacity: 0.3;
            display: block;
            margin-bottom: 16px;
        }

        .empty-state p {
            font-size: 15px;
            margin-bottom: 20px;
        }

        /* ========== FORM CONTROLS & MODALS ========== */
        .form-control,
        .form-select,
        textarea {
            background: white;
            color: #1e293b;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        html.dark-mode .form-control,
        html.dark-mode .form-select,
        html.dark-mode textarea {
            background: #1e293b;
            color: #f1f5f9;
            border-color: #334155;
        }

        .form-control:focus,
        .form-select:focus,
        textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        html.dark-mode .form-control:focus,
        html.dark-mode .form-select:focus,
        html.dark-mode textarea:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.1);
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        html.dark-mode .form-control::placeholder {
            color: #64748b;
        }

        /* Modals */
        .modal-content {
            background: white;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        html.dark-mode .modal-content {
            background: #1e293b;
            border-color: #334155;
            color: #f1f5f9;
        }

        .modal-header {
            border-bottom: 1px solid #e2e8f0;
        }

        html.dark-mode .modal-header {
            border-bottom-color: #334155;
        }

        .modal-footer {
            border-top: 1px solid #e2e8f0;
        }

        html.dark-mode .modal-footer {
            border-top-color: #334155;
        }

        /* Alerts */
        .alert {
            transition: all 0.3s ease;
        }

        .alert-info {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }

        html.dark-mode .alert-info {
            background: #1e3a8a;
            color: #dbeafe;
            border-color: #1e40af;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        html.dark-mode .alert-success {
            background: #064e3b;
            color: #d1fae5;
            border-color: #065f46;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        html.dark-mode .alert-danger {
            background: #7f1d1d;
            color: #fee2e2;
            border-color: #991b1b;
        }

        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        html.dark-mode .alert-warning {
            background: #78350f;
            color: #fef3c7;
            border-color: #92400e;
        }

        /* Text elements */
        html.dark-mode h1,
        html.dark-mode h2,
        html.dark-mode h3,
        html.dark-mode h4,
        html.dark-mode h5,
        html.dark-mode h6 {
            color: #f1f5f9;
        }

        html.dark-mode a {
            color: #60a5fa;
        }

        html.dark-mode a:hover {
            color: #93c5fd;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 20px;
            }

            .dashboard-container {
                flex-direction: column;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .actions-grid {
                grid-template-columns: 1fr;
            }

            .profile-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .profile-avatar {
                margin: 0 auto;
            }

            .page-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar Component -->
        @include('components.sidebar')

        <!-- Main Content -->
        <main class="main-content">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        // Get auth token from response or session
        if (!localStorage.getItem('auth_token')) {
            fetch('/api/auth/me', {
                headers: {
                    'Accept': 'application/json'
                }
            }).then(r => {
                if (r.status === 401) {
                    console.warn('No auth token - redirecting to login');
                }
            }).catch(e => console.log('Auth check skipped'));
        }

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
