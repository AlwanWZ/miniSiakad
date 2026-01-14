@extends('layouts.app')

@section('title', 'Dashboard - Mini Siakad')

@section('styles')
    <style>
        * {
            margin: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8fafc;
            color: #1e293b;
            transition: background-color 0.3s ease, color 0.3s ease;
            font-weight: 400;
            line-height: 1.5;
            letter-spacing: -0.01em;
        }

        html.dark-mode body {
            background: #0f172a !important;
            color: #e2e8f0 !important;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 24px;
        }

        /* Card Base */
        .card {
            background: white;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        html.dark-mode .card {
            background: #1e293b;
            border: 1px solid #334155;
        }

        .card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-color: #cbd5e1;
            transform: translateY(-1px);
        }

        html.dark-mode .card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            border-color: #475569;
        }

        .card-title {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 16px;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: color 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        html.dark-mode .card-title {
            color: #f1f5f9;
        }

        .card-title i {
            color: #3b82f6;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .card:hover .card-title i {
            color: #1d4ed8;
            transform: scale(1.1);
        }

        /* Dashboard Layout */
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            margin-bottom: 28px;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .dashboard-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        html.dark-mode .dashboard-header {
            background: linear-gradient(135deg, #1e40af 0%, #6d28d9 100%);
            box-shadow: 0 8px 24px rgba(30, 64, 175, 0.3);
        }

        .dashboard-header h2 {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
            letter-spacing: -0.02em;
        }

        .dashboard-header p {
            font-size: 15px;
            opacity: 0.95;
            position: relative;
            z-index: 1;
            font-weight: 500;
        }

        /* Profile Bar */
        .profile-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            margin-bottom: 24px;
            padding: 20px 24px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        html.dark-mode .profile-bar {
            background: #1e293b;
            border: 1px solid #334155;
        }
        
        .profile-bar:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-color: #cbd5e1;
        }
        
        html.dark-mode .profile-bar:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            border-color: #475569;
        }

        .profile-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .profile-avatar {
            height: 50px;
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 20px;
        }

        .profile-details h4 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .profile-details p {
            font-size: 12px;
            color: #64748b;
        }

        /* Charts Section */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .chart-card {
            background: white;
            border: 1px solid #e2e8f0;
            padding: 20px;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .chart-card:hover {
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.12);
            border-color: #bfdbfe;
            transform: translateY(-2px);
        }
        
        html.dark-mode .chart-card:hover {
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.2);
            border-color: #475569;
        }

        .chart-card-title {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .chart-card-title i {
            color: #3b82f6;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        
        .chart-card:hover .chart-card-title i {
            color: #1d4ed8;
            transform: scale(1.15);
        }

        .chart-container {
            position: relative;
            height: 200px;
        }

        /* Main Grid */
        .main-grid {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 20px;
        }

        /* Schedule/Calendar Section */
        .schedule-section {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Today Schedule */
        .today-section {
            background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
            border-left: 4px solid #3b82f6;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(59, 130, 246, 0.12);
        }

        html.dark-mode .today-section {
            background: linear-gradient(135deg, #1e3a8a, #1e40af);
            border-left-color: #60a5fa;
            box-shadow: 0 2px 6px rgba(96, 165, 250, 0.2);
        }

        .today-section .card-title {
            color: #0c4a6e;
            margin-bottom: 18px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        html.dark-mode .today-section .card-title {
            color: #e0f2fe;
        }

        .schedule-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .schedule-item {
            display: grid;
            grid-template-columns: 85px 1fr auto;
            gap: 14px;
            background: white;
            border-left: 4px solid #3b82f6;
            border-radius: 10px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            align-items: center;
            cursor: pointer;
            padding: 14px;
            box-shadow: 0 2px 6px rgba(59, 130, 246, 0.1);
        }

        html.dark-mode .schedule-item {
            background: #1e293b;
            border-left-color: #60a5fa;
            box-shadow: 0 2px 6px rgba(96, 165, 250, 0.15);
        }

        .schedule-item:hover {
            transform: translateY(-4px);
            background: #f0f9ff;
            box-shadow: 0 12px 24px rgba(59, 130, 246, 0.15);
            border-left-color: #0284c7;
        }

        html.dark-mode .schedule-item:hover {
            background: #334155;
            box-shadow: 0 12px 24px rgba(59, 130, 246, 0.25);
            border-left-color: #3b82f6;
        }

        .schedule-item.ended {
            opacity: 0.65;
            background: #f8f9fa;
            border-left-color: #cbd5e1;
        }

        html.dark-mode .schedule-item.ended {
            background: #0f172a;
            border-left-color: #475569;
        }

        .schedule-item.ended:hover {
            background: #f8f9fa;
            transform: translateY(0);
        }

        .schedule-item.ongoing {
            border-left-color: #ef4444;
            background: #fef2f2;
        }

        html.dark-mode .schedule-item.ongoing {
            background: #7f1d1d;
            border-left-color: #f87171;
        }

        .schedule-item.ongoing:hover {
        }

        .schedule-item.upcoming {
            border-left-color: #10b981;
        }

        html.dark-mode .schedule-item.upcoming {
            border-left-color: #4ade80;
        }

        .schedule-item.upcoming:hover {
        }

        html.dark-mode .schedule-item.upcoming:hover {
        }

        .schedule-time {
            font-size: 13px;
            font-weight: 800;
            color: #0c4a6e;
            text-align: center;
            transition: color 0.3s ease;
            line-height: 1.3;
        }

        html.dark-mode .schedule-time {
            color: #bfdbfe;
        }

        .schedule-time-end {
            font-size: 11px;
            color: #0ea5e9;
            text-align: center;
            margin-top: 3px;
            transition: color 0.3s ease;
            font-weight: 600;
        }

        html.dark-mode .schedule-time-end {
            color: #7dd3fc;
        }

        .schedule-details h4 {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
            transition: color 0.3s ease;
            letter-spacing: -0.01em;
        }

        html.dark-mode .schedule-details h4 {
            color: #f1f5f9;
        }

        .schedule-details-row {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            font-size: 12px;
            color: #475569;
            transition: color 0.3s ease;
        }

        html.dark-mode .schedule-details-row {
            color: #cbd5e1;
        }

        .schedule-detail {
            display: flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }

        .schedule-detail i {
            color: #3b82f6;
            font-size: 12px;
        }

        .status-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 4px 8px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .status-ended {
            background: #f3f4f6;
            color: #4b5563;
            border: 1px solid #d1d5db;
        }

        .status-ongoing {
            background: #fecaca;
            color: #7f1d1d;
            border: 1px solid #fca5a5;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.2);
        }

        .status-upcoming {
            background: #d1fae5;
            color: #064e3b;
            border: 1px solid #a7f3d0;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2);
        }

        html.dark-mode .status-badge {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        html.dark-mode .status-ended {
            background: #374151;
            color: #d1d5db;
            border: 1px solid #4b5563;
        }

        html.dark-mode .status-ongoing {
            background: #7f1d1d;
            color: #fca5a5;
            border: 1px solid #991b1b;
        }

        html.dark-mode .status-upcoming {
            background: #064e3b;
            color: #d1fae5;
            border: 1px solid #047857;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            color: #64748b;
        }

        .empty-state i {
            font-size: 48px;
            opacity: 0.3;
            margin-bottom: 12px;
        }

        .empty-state p {
            font-size: 14px;
        }

        /* Weekly View */
        .weekly-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 0;
            margin-bottom: 0;
            background: white;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        html.dark-mode .weekly-grid {
            background: #1e293b;
            border-color: #334155;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }

        .day-column {
            background: white;
            overflow: hidden;
            border: none;
            border-right: 1px solid #e2e8f0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
        }

        .day-column:hover {
            background: #f8fafc;
        }

        .day-column:last-child {
            border-right: none;
        }

        html.dark-mode .day-column {
            background: #1e293b;
            border-right-color: #334155;
        }
        
        html.dark-mode .day-column:hover {
            background: #334155;
        }

        .day-column:hover {
            background: #f8fafc;
        }

        html.dark-mode .day-column:hover {
            background: #334155;
        }

        .day-header {
            background: linear-gradient(135deg, #e0f2fe, #f0f9ff);
            text-align: center;
            border-bottom: 2px solid #e2e8f0;
            font-weight: 700;
            font-size: 12px;
            color: #0c4a6e;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 12px 8px;
        }

        html.dark-mode .day-header {
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
            border-bottom-color: #475569;
            color: #bfdbfe;
        }

        .day-header.today {
            background: linear-gradient(135deg, #0284c7, #0ea5e9);
            color: white;
            border-bottom-color: #0264c4;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(2, 132, 199, 0.2);
        }

        .day-header-date {
            font-size: 14px;
            font-weight: 800;
            display: block;
            margin-top: 4px;
            letter-spacing: 0.2px;
        }

        .day-classes {
            min-height: 120px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            background: white;
            flex: 1;
            padding: 8px;
        }

        html.dark-mode .day-classes {
            background: #1e293b;
        }

        .class-badge {
            font-size: 10px;
            font-weight: 700;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-left: 3px solid;
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            color: #0c4a6e;
            border-left-color: #3b82f6;
            border-radius: 5px;
            overflow: hidden;
            text-overflow: ellipsis;
            padding: 6px 4px;
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.08);
        }

        .class-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
            background: linear-gradient(135deg, #bfdbfe, #93c5fd);
        }

        html.dark-mode .class-badge {
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
            color: #93c5fd;
            border-left-color: #60a5fa;
        }

        .class-badge:hover {
            transform: scale(1.05);
        }

        html.dark-mode .class-badge:hover {
        }

        .class-badge.today {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            color: #1e40af;
            border-left-color: #3b82f6;
        }

        /* Sidebar */
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .sidebar-card {
            background: white;
            border: 1px solid #e2e8f0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            padding: 16px;
        }

        html.dark-mode .sidebar-card {
            background: #1e293b;
            border-color: #334155;
        }
        
        .sidebar-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-color: #cbd5e1;
        }
        
        html.dark-mode .sidebar-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            border-color: #475569;
        }

        .sidebar-top-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 4px;
        }

        .sidebar-bottom-section {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .sidebar-title {
            font-size: 11px;
            font-weight: 700;
            color: #1e293b;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: color 0.3s ease;
        }

        html.dark-mode .sidebar-title {
            color: #f1f5f9;
        }

        .sidebar-title i {
            color: #3b82f6;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        html.dark-mode .sidebar-title i {
            color: #60a5fa;
        }
        
        .sidebar-card:hover .sidebar-title i {
            color: #1d4ed8;
            transform: translateX(2px);
        }

        /* KHS Card Styling */
        .khs-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .khs-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-color: #cbd5e1;
        }

        html.dark-mode .khs-card {
            background: #1e293b;
            border-color: #334155;
        }
        
        html.dark-mode .khs-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            border-color: #475569;
        }

        .khs-grid-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 12px;
        }

        .khs-grid-section:last-child {
            margin-bottom: 0;
        }

        .khs-item {
            text-align: center;
            border-left: 4px solid;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 4px;
            padding: 8px;
        }
        
        .khs-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        }
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .khs-item:hover {
            transform: translateY(-2px);
        }

        html.dark-mode .khs-item:hover {
        }

        /* IPK Light */
        .ipk-light {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            border-left-color: #3b82f6;
            color: #1e40af;
        }

        html.dark-mode .ipk-light {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            border-left-color: #60a5fa;
            color: #93c5fd;
        }

        /* IPS Light */
        .ips-light {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-left-color: #f59e0b;
            color: #92400e;
        }

        html.dark-mode .ips-light {
            background: linear-gradient(135deg, #92400e 0%, #78350f 100%);
            border-left-color: #fbbf24;
            color: #fcd34d;
        }

        /* SKS Light */
        .sks-light {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            border-left-color: #10b981;
            color: #166534;
        }

        html.dark-mode .sks-light {
            background: linear-gradient(135deg, #166534 0%, #15803d 100%);
            border-left-color: #4ade80;
            color: #bbf7d0;
        }

        /* Semester Light */
        .semester-light {
            background: linear-gradient(135deg, #e9d5ff 0%, #d8b4fe 100%);
            border-left-color: #8b5cf6;
            color: #5b21b6;
        }

        html.dark-mode .semester-light {
            background: linear-gradient(135deg, #5b21b6 0%, #4c1d95 100%);
            border-left-color: #c084fc;
            color: #d8b4fe;
        }

        .khs-label {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
            opacity: 0.9;
        }

        .khs-value {
            font-size: 22px;
            font-weight: 800;
            line-height: 1;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }

        .summary-item:last-child {
            border-bottom: none;
        }

        .summary-label {
            color: #64748b;
            font-weight: 500;
        }

        .summary-value {
            font-weight: 700;
            color: #1e293b;
        }

        .menu-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .menu-btn {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            color: white;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .menu-btn:hover {
            transform: translateY(-2px);
        }

        .menu-btn i {
            font-size: 16px;
        }

        .menu-btn.secondary {
            background: #e2e8f0;
            color: #1e293b;
        }

        .menu-btn.secondary:hover {
            background: #cbd5e1;
        }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        .modal-overlay.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background: white;
            max-height: 85vh;
            overflow-y: auto;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            font-size: 24px;
            font-weight: 800;
            color: #1e293b;
            margin: 0;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            color: #64748b;
            cursor: pointer;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: #f1f5f9;
            color: #1e293b;
        }

        .modal-body {
        }

        .schedule-detail-section {
            display: grid;
            gap: 16px;
        }

        .detail-item {
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 16px;
            background: #f8fafc;
            border-left: 4px solid #3b82f6;
            transition: all 0.3s ease;
        }

        html.dark-mode .detail-item {
            background: #1e293b;
            border-left-color: #60a5fa;
        }

        .detail-label {
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
            transition: color 0.3s ease;
        }

        html.dark-mode .detail-label {
            color: #94a3b8;
        }

        .detail-value {
            font-size: 16px;
            font-weight: 600;
            color: #1e293b;
            transition: color 0.3s ease;
        }

        html.dark-mode .detail-value {
            color: #e2e8f0;
        }

        .time-info {
            background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
            border-left-color: #3b82f6;
        }

        .room-info {
            background: linear-gradient(135deg, #f0fdf4, #dbeafe);
            border-left-color: #10b981;
        }

        .lecturer-info {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border-left-color: #f59e0b;
        }

        .course-info {
            background: linear-gradient(135deg, #f3e8ff, #e9d5ff);
            border-left-color: #8b5cf6;
        }

        .status-section {
            margin-top: 16px;
            display: grid;
            gap: 12px;
        }

        .status-indicator {
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .status-indicator i {
            font-size: 18px;
        }

        .status-ended {
            background: #f3f4f6;
            color: #6b7280;
        }

        .status-ended i {
            color: #9ca3af;
        }

        .status-ongoing {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-ongoing i {
            color: #ef4444;
        }

        .status-upcoming {
            background: #dcfce7;
            color: #166534;
        }

        .status-upcoming i {
            color: #10b981;
        }

        .modal-footer {
            border-top: 1px solid #e2e8f0;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .modal-btn {
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .modal-btn-primary {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            color: white;
        }

        .modal-btn-primary:hover {
            transform: translateY(-2px);
        }

        .modal-btn-secondary:hover {
            background: #cbd5e1;
        }

        /* ========== NEW FEATURES STYLING ========== */

        .event-detail-modal-content {
            background: white;
        }

        html.dark-mode .event-detail-modal-content {
            background: #1e293b;
            color: #e2e8f0;
        }

        html.dark-mode .event-detail-modal-content h3 {
            color: #f1f5f9 !important;
        }

        html.dark-mode .event-detail-modal-content p {
            color: #cbd5e1 !important;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
        }

        .calendar-day-header {
            text-align: center;
            font-weight: 700;
            color: #64748b;
            font-size: 12px;
            text-transform: uppercase;
        }

        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s ease;
            font-size: 14px;
            position: relative;
            text-align: center;
            overflow: hidden;
        }

        .calendar-day:hover {
            background: #f1f5f9;
            border-color: #3b82f6;
            transform: translateY(-2px);
        }

        .calendar-day.today {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            color: white;
            border-color: #3b82f6;
        }

        .calendar-day.marked {
            color: #1e293b;
        }

        .calendar-day.marked::after {
            content: '';
            position: absolute;
            height: 6px;
            background: white;
            bottom: 2px;
            left: 50%;
            transform: translateX(-50%);
        }

        .calendar-day.other-month {
            color: #cbd5e1;
            pointer-events: none;
        }

        .calendar-navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
        }

        .calendar-navigation h3 {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .calendar-nav-btn {
            background: none;
            border: none;
            color: #3b82f6;
            cursor: pointer;
            font-size: 18px;
            transition: all 0.2s ease;
        }

        .calendar-nav-btn:hover {
            background: #f1f5f9;
        }

        .marked-dates-section {
            border-top: 1px solid #e2e8f0;
            max-height: 200px;
            overflow-y: auto;
        }

        .marked-date-item {
            background: #f8fafc;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 4px solid #3b82f6;
        }

        .marked-date-item-text {
            flex: 1;
        }

        .marked-date-item-title {
            font-weight: 600;
            font-size: 13px;
            color: #1e293b;
        }

        .marked-date-item-date {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }

        .marked-date-item-delete {
            background: none;
            border: none;
            color: #ef4444;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .marked-date-item-delete:hover {
            background: #fee2e2;
        }

        .add-mark-form {
            border-top: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group label {
            font-weight: 600;
            font-size: 13px;
            color: #475569;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            border: 1px solid #e2e8f0;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3b82f6;
            background: #f0f9ff;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 60px;
        }

        .color-picker {
            display: flex;
            gap: 8px;
        }

        .color-option {
            height: 32px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.2s ease;
        }

        .color-option:hover {
            transform: scale(1.1);
        }

        .color-option.selected {
            border-color: #1e293b;
        }

        .submit-mark-btn {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            color: white;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .submit-mark-btn:hover {
            transform: translateY(-2px);
        }

        html.dark-mode .chart-card {
            background: #1e293b !important;
            border: 1px solid #334155 !important;
        }

        html.dark-mode .chart-card:hover {
        }

        html.dark-mode .chart-card-title {
            color: #f1f5f9 !important;
        }

        html.dark-mode .card {
            background: #1e293b !important;
            border: 1px solid #334155 !important;
        }

        html.dark-mode .card:hover {
        }

        html.dark-mode .card-title {
            color: #f1f5f9 !important;
        }

        html.dark-mode .profile-bar {
            background: #1e293b !important;
            border: 1px solid #334155 !important;
        }

        html.dark-mode .profile-bar p {
            color: #94a3b8 !important;
        }

        html.dark-mode .profile-details h4 {
            color: #f1f5f9 !important;
        }

        html.dark-mode .profile-details p {
            color: #94a3b8 !important;
        }

        html.dark-mode .today-section {
            background: linear-gradient(135deg, #1e3a8a, #1e40af) !important;
            border-left-color: #60a5fa !important;
        }

        html.dark-mode .today-section .card-title {
            color: #93c5fd !important;
        }

        html.dark-mode .schedule-item {
            background: #334155 !important;
            border-left-color: #60a5fa !important;
        }

        html.dark-mode .schedule-item:hover {
        }

        html.dark-mode .schedule-item.ended {
            background: #1e293b !important;
            border-left-color: #475569 !important;
            opacity: 0.6;
        }

        html.dark-mode .schedule-item.ongoing {
            border-left-color: #ef4444 !important;
            background: #7f1d1d !important;
        }

        html.dark-mode .schedule-item.upcoming {
            border-left-color: #10b981 !important;
        }

        html.dark-mode .schedule-details h4 {
            color: #f1f5f9 !important;
        }

        html.dark-mode .schedule-details-row {
            color: #cbd5e1 !important;
        }

        html.dark-mode .day-column {
            background: #1e293b !important;
            border: 1px solid #334155 !important;
        }

        html.dark-mode .day-header {
            background: #0f172a !important;
            border-bottom-color: #334155 !important;
            color: #cbd5e1 !important;
        }

        html.dark-mode .day-header.today {
            background: linear-gradient(135deg, #3b82f6, #0ea5e9) !important;
            border-bottom-color: #0c63e4 !important;
        }

        html.dark-mode .class-badge {
            background: linear-gradient(135deg, #1e3a8a, #1e40af) !important;
            color: #93c5fd !important;
        }

        html.dark-mode .sidebar-card {
            background: #1e293b !important;
            border: 1px solid #334155 !important;
        }

        html.dark-mode .sidebar-title {
            color: #f1f5f9 !important;
        }

        html.dark-mode .sidebar-title i {
            color: #60a5fa !important;
        }

        html.dark-mode .summary-item {
            border-bottom-color: #334155 !important;
        }

        /* Dark Mode - KHS Improvements */
        html.dark-mode .sidebar-card > div[style*="background: linear-gradient"] {
            background: linear-gradient(135deg, #1e40af, #1e3a8a) !important;
        }

        html.dark-mode .sidebar-card > div > div:nth-child(1)[style*="background: linear-gradient"] {
            background: linear-gradient(135deg, #1e40af, #1e3a8a) !important;
            border-left-color: #60a5fa !important;
        }

        html.dark-mode .sidebar-card > div > div:nth-child(2)[style*="background: linear-gradient"] {
            background: linear-gradient(135deg, #78350f, #f59e0b) !important;
            border-left-color: #f59e0b !important;
        }

        html.dark-mode .sidebar-card > div > div:nth-child(1) > span:first-child {
            color: #cbd5e1 !important;
        }

        html.dark-mode .sidebar-card > div > div:nth-child(1) > span:last-child {
            color: #60a5fa !important;
        }

        html.dark-mode .schedule-item {
            background: #334155 !important;
            border-left-color: #60a5fa !important;
        }

        html.dark-mode .schedule-item:hover {
            background: #475569 !important;
        }

        html.dark-mode .schedule-item.ended {
            background: #1e293b !important;
            border-left-color: #475569 !important;
            opacity: 0.65;
        }

        html.dark-mode .schedule-item.ongoing {
            border-left-color: #ef4444 !important;
            background: #7f1d1d !important;
        }

        html.dark-mode .schedule-item.ongoing:hover {
        }

        html.dark-mode .schedule-item.upcoming {
            border-left-color: #10b981 !important;
        }

        html.dark-mode .schedule-item.upcoming:hover {
        }

        html.dark-mode .summary-label {
            color: #94a3b8 !important;
        }

        html.dark-mode .summary-value {
            color: #f1f5f9 !important;
        }

        html.dark-mode .menu-btn.secondary {
            background: #334155 !important;
            color: #f1f5f9 !important;
        }

        html.dark-mode .menu-btn.secondary:hover {
            background: #475569 !important;
        }

        html.dark-mode .modal-content {
            background: #1e293b !important;
            border-color: #334155 !important;
        }

        html.dark-mode .modal-content h2,
        html.dark-mode .modal-header {
            color: #f1f5f9 !important;
            border-bottom-color: #334155 !important;
        }

        html.dark-mode .modal-close {
            color: #94a3b8 !important;
        }

        html.dark-mode .modal-close:hover {
            background: #334155 !important;
            color: #f1f5f9 !important;
        }

        html.dark-mode .detail-item {
            background: #334155 !important;
            border-left-color: #60a5fa !important;
        }

        html.dark-mode .detail-label {
            color: #94a3b8 !important;
        }

        html.dark-mode .detail-value {
            color: #f1f5f9 !important;
        }

        html.dark-mode .time-info {
            background: linear-gradient(135deg, #1e3a8a, #1e40af) !important;
            border-left-color: #60a5fa !important;
        }

        html.dark-mode .room-info {
            background: linear-gradient(135deg, #064e3b, #10b981) !important;
            border-left-color: #10b981 !important;
        }

        html.dark-mode .lecturer-info {
            background: linear-gradient(135deg, #78350f, #f59e0b) !important;
            border-left-color: #f59e0b !important;
        }

        html.dark-mode .course-info {
            background: linear-gradient(135deg, #4c1d95, #8b5cf6) !important;
            border-left-color: #8b5cf6 !important;
        }

        html.dark-mode .modal-footer {
            border-top-color: #334155 !important;
        }

        html.dark-mode .modal-btn-secondary {
            background: #334155 !important;
            color: #f1f5f9 !important;
        }

        html.dark-mode .modal-btn-secondary:hover {
            background: #475569 !important;
        }

        html.dark-mode .calendar-modal-content {
            background: #1e293b !important;
        }

        html.dark-mode .calendar-navigation {
            background: #0f172a !important;
            border-bottom-color: #334155 !important;
        }

        html.dark-mode .calendar-navigation h3 {
            color: #f1f5f9 !important;
        }

        html.dark-mode .calendar-nav-btn {
            color: #60a5fa !important;
        }

        html.dark-mode .calendar-nav-btn:hover {
            background: #334155 !important;
        }

        html.dark-mode .calendar-day-header {
            color: #94a3b8 !important;
        }

        html.dark-mode .calendar-day:not(.marked) {
            background: #334155 !important;
            border-color: #475569 !important;
            color: #cbd5e1 !important;
        }

        html.dark-mode .calendar-day:hover:not(.marked) {
            background: #475569 !important;
            border-color: #60a5fa !important;
        }

        html.dark-mode .calendar-day.marked {
            color: white !important;
        }

        html.dark-mode .calendar-day.other-month {
            color: #475569 !important;
        }

        html.dark-mode .marked-dates-section {
            background: #0f172a !important;
            border-top-color: #334155 !important;
        }

        html.dark-mode .marked-date-item {
            background: #334155 !important;
            border-left-color: #60a5fa !important;
        }

        html.dark-mode .marked-date-item-title {
            color: #f1f5f9 !important;
        }

        html.dark-mode .marked-date-item-date {
            color: #94a3b8 !important;
        }

        html.dark-mode .add-mark-form {
            background: #0f172a !important;
            border-top-color: #334155 !important;
        }

        html.dark-mode .add-mark-form h4 {
            color: #f1f5f9 !important;
        }

        html.dark-mode .form-group label {
            color: #cbd5e1 !important;
        }

        html.dark-mode .form-group input,
        html.dark-mode .form-group textarea,
        html.dark-mode .form-group select {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }

        html.dark-mode .form-group input:focus,
        html.dark-mode .form-group textarea:focus,
        html.dark-mode .form-group select:focus {
            border-color: #60a5fa !important;
            background: #0f172a !important;
        }

        html.dark-mode .color-option {
            border-color: #475569 !important;
        }

        html.dark-mode .color-option.selected {
            border-color: #f1f5f9 !important;
        }

        /* ========== NEW FEATURES STYLING ========== */
        .achievement-badge {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: white;
            text-align: center;
            margin-bottom: 10px;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(245, 158, 11, 0.2);
            padding: 8px;
        }

        .achievement-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        .achievement-badge:last-child {
            margin-bottom: 0;
        }

        html.dark-mode .achievement-badge {
            background: linear-gradient(135deg, #78350f, #f59e0b) !important;
            box-shadow: 0 2px 4px rgba(245, 158, 11, 0.3);
        }
        
        html.dark-mode .achievement-badge:hover {
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
        }

        .achievement-badge i {
            font-size: 14px;
            transition: transform 0.3s ease;
        }
        
        .achievement-badge:hover i {
            transform: scale(1.2) rotate(10deg);
        }

        .progress-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #f1f5f9;
            padding: 8px 0;
            transition: all 0.3s ease;
        }
        
        .progress-item:hover {
            background: #f8fafc;
            border-radius: 4px;
            padding: 8px 4px;
        }

        html.dark-mode .progress-item {
            border-bottom-color: #334155 !important;
        }
        
        html.dark-mode .progress-item:hover {
            background: #1e293b;
        }

        .progress-label {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            transition: color 0.3s ease;
        }

        html.dark-mode .progress-label {
            color: #cbd5e1 !important;
        }

        .progress-bar-container {
            height: 6px;
            background: #e2e8f0;
            overflow: hidden;
            transition: background 0.3s ease;
            border-radius: 3px;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.04);
        }

        html.dark-mode .progress-bar-container {
            background: #334155 !important;
        }

        .progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
            transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 3px;
            box-shadow: 0 0 8px rgba(59, 130, 246, 0.4);
        }

        .deadline-item {
            background: #f8fafc;
            border-left: 3px solid #3b82f6;
            border-radius: 6px;
            margin-bottom: 10px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 10px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        }

        .deadline-item:hover {
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.12);
            transform: translateX(4px);
        }

        .deadline-item:last-child {
            margin-bottom: 0;
        }

        html.dark-mode .deadline-item {
            background: #334155 !important;
            border-left-color: #60a5fa !important;
        }
        
        html.dark-mode .deadline-item:hover {
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
        }

        .deadline-item-title {
            font-size: 12px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 3px;
            transition: color 0.3s ease;
        }

        html.dark-mode .deadline-item-title {
            color: #f1f5f9 !important;
        }

        .deadline-item-date {
            font-size: 10px;
            color: #64748b;
            transition: color 0.3s ease;
        }

        html.dark-mode .deadline-item-date {
            color: #94a3b8 !important;
        }

        .stat-box {
            background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
            border-left: 4px solid #3b82f6;
            margin-bottom: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
            border-radius: 8px;
            padding: 12px;
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.08);
        }
        
        .stat-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(59, 130, 246, 0.15);
            border-left-color: #0284c7;
        }

        html.dark-mode .stat-box {
            background: linear-gradient(135deg, #1e3a8a, #1e40af) !important;
            border-left-color: #60a5fa !important;
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.15);
        }
        
        html.dark-mode .stat-box:hover {
            box-shadow: 0 8px 16px rgba(59, 130, 246, 0.25);
            border-left-color: #3b82f6;
        }

        .stat-box-value {
            font-size: 16px;
            font-weight: 800;
            color: #1e40af;
            transition: color 0.3s ease;
        }

        html.dark-mode .stat-box-value {
            color: #93c5fd !important;
        }

        .stat-box-label {
            font-size: 10px;
            color: #64748b;
            margin-top: 2px;
            transition: color 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        html.dark-mode .stat-box-label {
            color: #cbd5e1 !important;
        }

        .upcoming-event {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin-bottom: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
            padding: 12px;
        }
        
        .upcoming-event:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-color: #cbd5e1;
            transform: translateY(-2px);
        }

        html.dark-mode .upcoming-event {
            background: #334155 !important;
            border-color: #475569 !important;
        }
        
        html.dark-mode .upcoming-event:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            border-color: #60a5fa;
        }

        html.dark-mode .upcoming-event {
            background: #334155 !important;
            border-color: #475569 !important;
        }

        .upcoming-event-time {
            font-size: 12px;
            color: #3b82f6;
            font-weight: 700;
            transition: color 0.3s ease;
        }

        html.dark-mode .upcoming-event-time {
            color: #60a5fa !important;
        }

        .upcoming-event-title {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            margin-top: 4px;
            transition: color 0.3s ease;
        }

        html.dark-mode .upcoming-event-title {
            color: #f1f5f9 !important;
        }

        /* Make schedule items clickable */
        .schedule-item {
            cursor: pointer;
        }

        .schedule-item:active {
            opacity: 0.95;
        }

        /* ========== FORM CONTROLS & MODALS ========== */
        .form-control,
        .form-select {
            background: white;
            color: #1e293b;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        html.dark-mode .form-control,
        html.dark-mode .form-select {
            background: #1e293b;
            color: #f1f5f9;
            border-color: #334155;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3b82f6;
        }

        html.dark-mode .form-control:focus,
        html.dark-mode .form-select:focus {
            border-color: #60a5fa;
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

        /* Text elements */
        .dark-mode h1,
        .dark-mode h2,
        .dark-mode h3,
        .dark-mode h4,
        .dark-mode h5,
        .dark-mode h6 {
            color: #f1f5f9;
        }

        .dark-mode a {
            color: #60a5fa;
        }

        .dark-mode a:hover {
            color: #93c5fd;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .main-grid {
                grid-template-columns: 1fr;
            }

            .weekly-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .charts-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .sidebar-top-section {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .dashboard-header h2 {
                font-size: 22px;
            }

            .profile-bar {
                flex-direction: column;
                align-items: flex-start;
            }

            .quick-stats {
                justify-content: flex-start;
            }

            .schedule-item {
                grid-template-columns: 1fr;
            }

            .schedule-time {
                display: inline;
                margin-right: 8px;
            }

            .weekly-grid {
                grid-template-columns: 1fr;
            }

            .charts-grid {
                grid-template-columns: 1fr;
            }

            .menu-buttons {
                grid-template-columns: repeat(3, 1fr);
            }
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <!-- Header -->
        <div class="dashboard-header">
            <h2>Selamat Datang, {{ auth()->user()->name }}! </h2>
            <p>Kelola jadwal dan akademik Anda dengan mudah</p>
        </div>

        <!-- Profile Bar -->
        <div class="profile-bar">
            <div class="profile-info">
                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" style="width: 48px; height: 48px; border-radius: 8px; object-fit: cover; border: 2px solid #e2e8f0;">
                @else
                    <div class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                @endif
                <div class="profile-details">
                    <h4>{{ auth()->user()->name }}</h4>
                    <p>{{ auth()->user()->nim }}</p>
                </div>
            </div>

            @php
                $academicRecord = auth()->user()->academicRecord;
            @endphp

            <p style="color: #64748b; font-size: 14px; margin: 0;">
                Semester {{ $academicRecord->semester ?? '5' }} • 
                <strong style="color: #1e293b;">{{ \Carbon\Carbon::now()->format('l, d F Y') }}</strong>
            </p>
        </div>

        <!-- ANNOUNCEMENTS SECTION - PADAT & RAPIH -->
        <div style="margin-top: 0; margin-bottom: 20px; background: white; border-radius: 12px; padding: 12px 16px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0;">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; flex-wrap: wrap;">
                <h4 style="margin: 0; font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: flex; align-items: center; gap: 6px;">
                    <i class="fas fa-bullhorn" style="color: #f59e0b; font-size: 13px;"></i>
                    Pengumuman
                </h4>
                <a href="/notifications" style="font-size: 11px; color: #3b82f6; text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 4px; transition: all 0.2s ease;" onmouseover="this.style.color='#2563eb'" onmouseout="this.style.color='#3b82f6'">
                    Lihat Semua <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
                </a>
            </div>

            @if(count($announcements) > 0)
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 8px;">
                    @foreach($announcements as $announcement)
                        <div onclick="showAnnouncementModal({{ $announcement->id }}, '{{ addslashes($announcement->title) }}', '{{ addslashes($announcement->content) }}', '{{ $announcement->start_date->format('d M Y') }}', '{{ optional($announcement->end_date)->format('d M Y') ?? 'Berlaku terus' }}', '{{ $announcement->category }}', '{{ $announcement->target_role }}', {{ $announcement->is_important ? 'true' : 'false' }})" style="background: white; border: 1px solid #e2e8f0; border-left: 3px solid {{ $announcement->is_important ? '#ef4444' : '#f59e0b' }}; border-radius: 8px; padding: 10px; cursor: pointer; transition: all 0.2s ease; min-height: 90px; display: flex; flex-direction: column; justify-content: space-between;" onmouseover="this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'; this.style.transform='translateY(-2px)';" onmouseout="this.style.boxShadow='0 1px 3px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)';">
                            <div>
                                <h5 style="margin: 0; font-size: 11px; font-weight: 700; color: #1e293b; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    @if($announcement->is_important)
                                        <span style="color: #ef4444; margin-right: 2px;">★</span>
                                    @endif
                                    {{ $announcement->title }}
                                </h5>
                                <span style="font-size: 9px; color: white; background: #f59e0b; padding: 2px 6px; border-radius: 3px; display: inline-block; margin-top: 4px;">
                                    {{ substr($announcement->category, 0, 8) }}
                                </span>
                            </div>
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 4px;">
                                <span style="font-size: 8px; color: #64748b;">
                                    {{ $announcement->start_date->format('d M') }}
                                </span>
                                <span style="background: {{ $announcement->target_role === 'all' ? '#dbeafe' : ($announcement->target_role === 'mahasiswa' ? '#dcfce7' : '#fce7f3') }}; padding: 1px 4px; border-radius: 3px; font-size: 8px; font-weight: 600; color: {{ $announcement->target_role === 'all' ? '#1e40af' : ($announcement->target_role === 'mahasiswa' ? '#166534' : '#831843') }};">
                                    {{ $announcement->target_role === 'all' ? 'Semua' : ($announcement->target_role === 'mahasiswa' ? 'Mhs' : 'Dosen') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="margin: 0; font-size: 11px; color: #94a3b8; text-align: center; padding: 8px;">
                    <i class="fas fa-bell-slash" style="margin-right: 4px;"></i> Belum ada pengumuman
                </p>
            @endif
        </div>

        <!-- QUICK STATS SECTION - HITUNG OTOMATIS -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; margin-bottom: 20px;">
            <!-- Tugas Belum Dikerjakan -->
            <div class="stat-card stat-card-red" style="background: linear-gradient(135deg, #fee2e2, #fecaca); border-left: 4px solid #ef4444; padding: 14px; border-radius: 10px; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(239, 68, 68, 0.2)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'" onclick="window.location.href='/tasks'">
                <div style="font-size: 24px; font-weight: 800; color: #991b1b; margin-bottom: 4px;">{{ auth()->user()->tasks()->whereNotIn('status', ['completed', 'submitted'])->count() }}</div>
                <div style="font-size: 11px; color: #7f1d1d; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Tugas Belum Dikerjakan</div>
            </div>

            <!-- Presensi Baru Masuk -->
            <div class="stat-card stat-card-blue" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); border-left: 4px solid #3b82f6; padding: 14px; border-radius: 10px; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(59, 130, 246, 0.2)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                <div style="font-size: 24px; font-weight: 800; color: #1e40af; margin-bottom: 4px;">{{ auth()->user()->schedules()->distinct('course_code')->count() }}</div>
                <div style="font-size: 11px; color: #1e3a8a; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Jadwal Aktif</div>
            </div>

            <!-- Pesan Dosen -->
            <div class="stat-card stat-card-purple" style="background: linear-gradient(135deg, #ede9fe, #ddd6fe); border-left: 4px solid #8b5cf6; padding: 14px; border-radius: 10px; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(139, 92, 246, 0.2)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                <div style="font-size: 24px; font-weight: 800; color: #6d28d9; margin-bottom: 4px;">{{ auth()->user()->notifications()->whereIn('type', ['message', 'message_new'])->where('read', false)->count() }}</div>
                <div style="font-size: 11px; color: #4c1d95; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Pesan Dosen Belum Dibaca</div>
            </div>

            <!-- Pesan Akademik -->
            <div class="stat-card stat-card-yellow" style="background: linear-gradient(135deg, #fef3c7, #fde68a); border-left: 4px solid #f59e0b; padding: 14px; border-radius: 10px; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(245, 158, 11, 0.2)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                <div style="font-size: 24px; font-weight: 800; color: #92400e; margin-bottom: 4px;">{{ auth()->user()->notifications()->whereIn('type', ['announcement', 'schedule'])->where('read', false)->count() }}</div>
                <div style="font-size: 11px; color: #78350f; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Pemberitahuan Akademik</div>
            </div>
        </div>
        <div id="announcementModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); z-index: 999; align-items: center; justify-content: center;" onclick="if(event.target === this) closeAnnouncementModal();">
            <div style="background: white; border-radius: 12px; width: 90%; max-width: 450px; max-height: 80vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);">
                <!-- Modal Header -->
                <div style="padding: 16px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: start; gap: 12px;">
                    <div style="flex: 1;">
                        <h3 id="modalTitle" style="margin: 0; font-size: 16px; font-weight: 700; color: #1e293b;"></h3>
                        <span id="modalCategory" style="font-size: 10px; color: white; background: #f59e0b; padding: 2px 6px; border-radius: 3px; display: inline-block; margin-top: 6px;"></span>
                    </div>
                    <button onclick="closeAnnouncementModal()" style="background: none; border: none; font-size: 20px; color: #64748b; cursor: pointer; padding: 0; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center;" onmouseover="this.style.background='#f1f5f9'; this.style.borderRadius='6px';" onmouseout="this.style.background='none';">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <!-- Modal Content -->
                <div style="padding: 16px;">
                    <div style="display: grid; gap: 12px;">
                        <!-- Date Info -->
                        <div style="display: flex; align-items: center; gap: 10px; font-size: 12px; color: #64748b;">
                            <i class="fas fa-calendar" style="color: #f59e0b; width: 16px;"></i>
                            <span id="modalDates"></span>
                        </div>

                        <!-- Target Role -->
                        <div style="display: flex; align-items: center; gap: 10px; font-size: 12px;">
                            <i class="fas fa-users" style="color: #3b82f6; width: 16px;"></i>
                            <span id="modalRole" style="background: #dbeafe; color: #1e40af; padding: 4px 8px; border-radius: 4px; font-weight: 600; font-size: 11px;"></span>
                        </div>

                        <!-- Content -->
                        <div style="padding: 12px; background: #f8fafc; border-radius: 8px; border-left: 3px solid #3b82f6;">
                            <p id="modalContent" style="margin: 0; font-size: 13px; color: #475569; line-height: 1.6;"></p>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div style="padding: 12px 16px; border-top: 1px solid #e2e8f0; display: flex; gap: 8px;">
                    <button onclick="closeAnnouncementModal()" style="flex: 1; padding: 8px; background: #e2e8f0; color: #1e293b; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; transition: all 0.2s ease;" onmouseover="this.style.background='#cbd5e1'" onmouseout="this.style.background='#e2e8f0';">
                        Tutup
                    </button>
                </div>
            </div>
        </div>

        <style>
            html.dark-mode #announcementModal > div {
                background: #1e293b !important;
            }

            html.dark-mode #announcementModal h3,
            html.dark-mode #announcementModal #modalTitle {
                color: #f1f5f9 !important;
            }

            html.dark-mode #announcementModal div[style*="background: #f8fafc"] {
                background: #0f172a !important;
            }

            html.dark-mode #announcementModal p {
                color: #cbd5e1 !important;
            }

            html.dark-mode #announcementModal span[style*="color: #64748b"] {
                color: #94a3b8 !important;
            }

            html.dark-mode div[style*="background: white"][style*="border: 1px solid #e2e8f0"][style*="margin-bottom: 20px"] {
                background: #1e293b !important;
                border-color: #334155 !important;
            }

            html.dark-mode div[style*="background: white"][style*="border-left: 3px solid"] {
                background: #334155 !important;
                border-color: #475569 !important;
            }

            html.dark-mode div[style*="border-bottom: 1px solid #e2e8f0"],
            html.dark-mode div[style*="border-top: 1px solid #e2e8f0"] {
                border-color: #334155 !important;
            }

            html.dark-mode h5[style*="color: #1e293b"] {
                color: #f1f5f9 !important;
            }

            /* Dark Mode - Quick Stats Cards */
            html.dark-mode .stat-card {
            }

            html.dark-mode .stat-card-red {
                background: linear-gradient(135deg, #7f1d1d, #991b1b) !important;
                border-left-color: #ef4444 !important;
            }

            html.dark-mode .stat-card-red > div:first-child {
                color: #fca5a5 !important;
            }

            html.dark-mode .stat-card-red > div:last-child {
                color: #fecaca !important;
            }

            html.dark-mode .stat-card-blue {
                background: linear-gradient(135deg, #1e3a8a, #1e40af) !important;
                border-left-color: #60a5fa !important;
            }

            html.dark-mode .stat-card-blue > div:first-child {
                color: #60a5fa !important;
            }

            html.dark-mode .stat-card-blue > div:last-child {
                color: #93c5fd !important;
            }

            html.dark-mode .stat-card-purple {
                background: linear-gradient(135deg, #5b21b6, #6d28d9) !important;
                border-left-color: #a78bfa !important;
            }

            html.dark-mode .stat-card-purple > div:first-child {
                color: #a78bfa !important;
            }

            html.dark-mode .stat-card-purple > div:last-child {
                color: #d8b4fe !important;
            }

            html.dark-mode .stat-card-yellow {
                background: linear-gradient(135deg, #78350f, #92400e) !important;
                border-left-color: #fbbf24 !important;
            }

            html.dark-mode .stat-card-yellow > div:first-child {
                color: #fbbf24 !important;
            }

            html.dark-mode .stat-card-yellow > div:last-child {
                color: #fcd34d !important;
            }
        </style>

        <script>
            function showAnnouncementModal(id, title, content, startDate, endDate, category, role, isImportant) {
                document.getElementById('modalTitle').textContent = (isImportant ? '★ ' : '') + title;
                document.getElementById('modalCategory').textContent = category;
                document.getElementById('modalContent').textContent = content;
                document.getElementById('modalDates').textContent = startDate + ' sampai ' + endDate;
                document.getElementById('modalRole').textContent = role === 'all' ? '👥 Untuk Semua' : (role === 'mahasiswa' ? '👨‍🎓 Mahasiswa' : '👨‍🏫 Dosen');
                document.getElementById('announcementModal').style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }

            function closeAnnouncementModal() {
                document.getElementById('announcementModal').style.display = 'none';
                document.body.style.overflow = 'auto';
            }

            // Close modal when pressing ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeAnnouncementModal();
            });
        </script>

        <div class="charts-grid">
            <!-- Task Completion Chart -->
            <div class="chart-card">
                <div class="chart-card-title">
                    <i class="fas fa-tasks"></i>
                    Status Tugas
                </div>
                <div class="chart-container">
                    <canvas id="taskChart"></canvas>
                </div>
            </div>

            <!-- Academic Performance Chart -->
            <div class="chart-card">
                <div class="chart-card-title">
                    <i class="fas fa-graduation-cap"></i>
                    Performa Akademik
                </div>
                <div class="chart-container">
                    <canvas id="performanceChart"></canvas>
                </div>
            </div>

            <!-- Credits Progress Chart -->
            <div class="chart-card">
                <div class="chart-card-title">
                    <i class="fas fa-book"></i>
                    Progress SKS
                </div>
                <div class="chart-container">
                    <canvas id="creditsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Calendar Button -->
        <div style="margin-bottom: 20px;">
            <button onclick="openCalendarModal()" style="
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                border: none;
                font-weight: 600;
                font-size: 14px;
                cursor: pointer;
                display: flex;
                align-items: center;
                gap: 8px;
                transition: all 0.3s ease;
            " onmouseover="this.style.boxShadow='0 4px 12px rgba(102, 126, 234, 0.4)'" onmouseout="this.style.boxShadow='0 2px 8px rgba(102, 126, 234, 0.3)'">
                <i class="fas fa-calendar"></i>
                Buka Kalender
            </button>
        </div>

        <!-- Main Grid -->
        @php
            $academicRecord = auth()->user()->academicRecord;
            $totalTasks = auth()->user()->tasks()->count();
            $completedTasks = auth()->user()->tasks()->where('status', 'completed')->count();
        @endphp
        <div class="main-grid">
            <!-- Schedule Section -->
            <div class="schedule-section">
                <!-- Today Schedule -->
                <div class="card today-section">
                    <div class="card-title">
                        <i class="fas fa-calendar-day"></i>
                        Jadwal Hari Ini - {{ \Carbon\Carbon::now()->format('l, d F Y') }}
                    </div>

                    @php
                        $now = \Carbon\Carbon::now();
                        $today = $now->toDateString();
                        $todaySchedules = auth()->user()->schedules()
                            ->where('day', $now->format('l'))
                            ->orderBy('start_time')
                            ->get();
                    @endphp

                    <div class="schedule-list">
                        @if($todaySchedules->count() > 0)
                            @foreach($todaySchedules as $schedule)
                                @php
                                    $startTime = \Carbon\Carbon::createFromFormat('H:i:s', $schedule->start_time);
                                    $endTime = \Carbon\Carbon::createFromFormat('H:i:s', $schedule->end_time);
                                    $currentTime = \Carbon\Carbon::now();

                                    // Determine status
                                    if ($endTime < $currentTime) {
                                        $status = 'ended';
                                        $statusLabel = 'Selesai';
                                    } elseif ($startTime <= $currentTime && $currentTime < $endTime) {
                                        $status = 'ongoing';
                                        $statusLabel = 'Berlangsung';
                                    } else {
                                        $status = 'upcoming';
                                        $statusLabel = 'Akan Datang';
                                    }
                                @endphp
                                <div class="schedule-item {{ $status }}"
                                     data-schedule-id="{{ $schedule->id }}"
                                     data-course-name="{{ $schedule->course_name }}"
                                     data-course-code="{{ $schedule->course_code }}"
                                     data-start-time="{{ $schedule->start_time }}"
                                     data-end-time="{{ $schedule->end_time }}"
                                     data-room="{{ $schedule->room }}"
                                     data-lecturer="{{ $schedule->lecturer }}"
                                     data-credits="{{ $schedule->credits }}"
                                     data-status="{{ $status }}"
                                     onclick="openScheduleModal({{ $schedule->id }})">
                                    <div class="schedule-time">
                                        {{ $startTime->format('H:i') }}
                                        <div class="schedule-time-end">s.d {{ $endTime->format('H:i') }}</div>
                                    </div>
                                    <div class="schedule-details">
                                        <h4>{{ $schedule->course_name }}</h4>
                                        <div class="schedule-details-row">
                                            <div class="schedule-detail">
                                                <i class="fas fa-code"></i>
                                                <span>{{ $schedule->course_code }}</span>
                                            </div>
                                            <div class="schedule-detail">
                                                <i class="fas fa-door-open"></i>
                                                <span>{{ $schedule->room }}</span>
                                            </div>
                                            <div class="schedule-detail">
                                                <i class="fas fa-chalkboard-user"></i>
                                                <span>{{ $schedule->lecturer }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="status-badge status-{{ $status }}">{{ $statusLabel }}</span>
                                </div>
                            @endforeach
                        @else
                            <div class="empty-state">
                                <i class="fas fa-calendar-check"></i>
                                <p>Tidak ada jadwal hari ini</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Weekly Schedule -->
                <div class="card">
                    <div class="card-title">
                        <i class="fas fa-calendar-week"></i>
                        Jadwal Minggu Ini
                    </div>

                    @php
                        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
                        $currentDay = $now->format('l');
                    @endphp

                    <div class="weekly-grid">
                        @foreach($daysOfWeek as $day)
                            @php
                                $daySchedules = auth()->user()->schedules()
                                    ->where('day', $day)
                                    ->orderBy('start_time')
                                    ->get();
                                $isToday = ($day === $currentDay);
                            @endphp
                            <div class="day-column">
                                <div class="day-header @if($isToday) today @endif">
                                    <div>{{ substr($day, 0, 3) }}</div>
                                    <div class="day-header-date">
                                        {{ \Carbon\Carbon::parse("2025-01-01")->parse($day)->format('d') }}
                                    </div>
                                </div>
                                <div class="day-classes">
                                    @forelse($daySchedules as $schedule)
                                        @php
                                            $startTime = \Carbon\Carbon::createFromFormat('H:i:s', $schedule->start_time);
                                            $endTime = \Carbon\Carbon::createFromFormat('H:i:s', $schedule->end_time);
                                            $currentTime = \Carbon\Carbon::now();

                                            if ($endTime < $currentTime) {
                                                $dayStatus = 'ended';
                                            } elseif ($startTime <= $currentTime && $currentTime < $endTime) {
                                                $dayStatus = 'ongoing';
                                            } else {
                                                $dayStatus = 'upcoming';
                                            }
                                        @endphp
                                        <div class="class-badge @if($isToday) today @endif"
                                             data-schedule-id="{{ $schedule->id }}"
                                             data-course-name="{{ $schedule->course_name }}"
                                             data-course-code="{{ $schedule->course_code }}"
                                             data-start-time="{{ $schedule->start_time }}"
                                             data-end-time="{{ $schedule->end_time }}"
                                             data-room="{{ $schedule->room }}"
                                             data-lecturer="{{ $schedule->lecturer }}"
                                             data-credits="{{ $schedule->credits }}"
                                             data-status="{{ $dayStatus }}"
                                             onclick="openScheduleModal({{ $schedule->id }})"
                                             title="{{ $schedule->course_name }} ({{ $schedule->start_time }} - {{ $schedule->end_time }})"
                                             style="cursor: pointer;">
                                            {{ substr($schedule->course_code, 0, 6) }}
                                        </div>
                                    @empty
                                        <div style="text-align: center; padding: 20px 0; color: #cbd5e1; font-size: 12px;">
                                            -
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Academic Summary - Full Width - IMPROVED KHS DISPLAY -->
                <div class="sidebar-card khs-card">
                    <div class="sidebar-title">
                        <i class="fas fa-graduation-cap"></i>
                        Kartu Hasil Studi (KHS)
                    </div>
                    @php
                        $cumulativeGPA = auth()->user()->calculateCumulativeGPA();
                        $totalCredits = auth()->user()->getTotalCreditsCompleted();
                        $currentSemester = auth()->user()->getCurrentSemester();
                        $semesterGPA = auth()->user()->calculateSemesterGPA($currentSemester);
                    @endphp
                    <!-- IPK Section -->
                    <div class="khs-grid-section">
                        <div class="khs-item ipk-light">
                            <div class="khs-label">IPK</div>
                            <div class="khs-value">{{ number_format($cumulativeGPA, 2) }}</div>
                        </div>
                        <div class="khs-item ips-light">
                            <div class="khs-label">IP Semester</div>
                            <div class="khs-value">{{ number_format($semesterGPA, 2) }}</div>
                        </div>
                    </div>
                    <!-- SKS & Semester Section -->
                    <div class="khs-grid-section">
                        <div class="khs-item sks-light">
                            <div class="khs-label">SKS Lulus</div>
                            <div class="khs-value">{{ $totalCredits }}</div>
                        </div>
                        <div class="khs-item semester-light">
                            <div class="khs-label">Semester</div>
                            <div class="khs-value">{{ $currentSemester }}</div>
                        </div>
                    </div>
                    <!-- View Full KHS Button -->
                    <a href="{{ route('khs') }}" style="display: block; text-align: center; padding: 10px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 12px; margin-top: 12px; transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 4px 12px rgba(102, 126, 234, 0.3)'; this.style.transform='translateY(-2px)';" onmouseout="this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                        <i class="fas fa-file-pdf" style="margin-right: 6px;"></i> Lihat KHS Lengkap
                    </a>
                </div>

                <!-- Top Section: Deadlines & Achievements (2 columns) -->
                <div class="sidebar-top-section">
                    <!-- Upcoming Deadlines -->
                    <div class="sidebar-card">
                        <div class="sidebar-title">
                            <i class="fas fa-hourglass-end"></i>
                            Deadline
                        </div>
                        @php
                            $upcomingTasks = auth()->user()->tasks()
                                ->where('status', 'pending')
                                ->orderBy('due_date')
                                ->limit(3)
                                ->get();
                        @endphp
                        @forelse($upcomingTasks as $task)
                            <div class="deadline-item">
                                <div class="deadline-item-title">{{ Str::limit($task->title, 15) }}</div>
                                <div class="deadline-item-date">
                                    <i class="fas fa-calendar"></i> {{ $task->due_date->format('d M') }}
                                </div>
                            </div>
                        @empty
                            <div style="text-align: center; color: #cbd5e1; padding: 12px 0; font-size: 12px;">
                                <i class="fas fa-check-circle" style="display: block; margin-bottom: 6px; font-size: 20px; opacity: 0.5;"></i>
                                <span>Semuanya on track!</span>
                            </div>
                        @endforelse
                    </div>

                    <!-- Achievement & Progress -->
                    <div class="sidebar-card">
                        <div class="sidebar-title">
                            <i class="fas fa-star"></i>
                            Pencapaian
                        </div>
                        @if(($academicRecord->ipk ?? 0) >= 3.5)
                            <div class="achievement-badge">
                                <i class="fas fa-trophy"></i>
                                <span style="font-size: 11px;">Cum Laude Track</span>
                            </div>
                        @endif
                        @if($completedTasks >= 5)
                            <div class="achievement-badge" style="background: linear-gradient(135deg, #3b82f6, #60a5fa);">
                                <i class="fas fa-tasks"></i>
                                <span style="font-size: 11px;">{{ $completedTasks }} Tugas</span>
                            </div>
                        @endif
                        @if($completedTasks == 0)
                            <div style="text-align: center; color: #cbd5e1; padding: 12px 0; font-size: 12px;">
                                <i class="fas fa-medal" style="display: block; margin-bottom: 6px; font-size: 20px; opacity: 0.5;"></i>
                                <span>Raih pencapaian!</span>
                            </div>
                        @endif
                        <div class="stat-box">
                            <div class="stat-box-value">{{ round(($completedTasks / max(1, $totalTasks)) * 100) }}%</div>
                            <div class="stat-box-label">Progres</div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Section: Tasks Summary - Full Width -->
                <div class="sidebar-card">
                    <div class="sidebar-title">
                        <i class="fas fa-list-check"></i>
                        Tugas
                    </div>
                    @php
                        $pendingTasks = $totalTasks - $completedTasks;
                    @endphp
                    <div class="progress-item">
                        <span class="progress-label">Selesai</span>
                        <span class="summary-value" style="color: #10b981;">{{ $completedTasks }}</span>
                    </div>
                    <div class="progress-item">
                        <span class="progress-label">Pending</span>
                        <span class="summary-value" style="color: #f59e0b;">{{ $pendingTasks }}</span>
                    </div>
                    <div class="progress-item" style="border-bottom: none;">
                        <span class="progress-label">Total</span>
                        <span class="summary-value">{{ $totalTasks }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Schedule Detail Modal -->
    <div class="modal-overlay" id="scheduleModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalCourseName"></h2>
                <button class="modal-close" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="schedule-detail-section">
                    <!-- Course Code -->
                    <div class="detail-item course-info">
                        <div class="detail-label"><i class="fas fa-code" style="margin-right: 6px;"></i>Kode MK</div>
                        <div class="detail-value" id="modalCourseCode"></div>
                    </div>

                    <!-- Time -->
                    <div class="detail-item time-info">
                        <div class="detail-label"><i class="fas fa-clock" style="margin-right: 6px;"></i>Waktu</div>
                        <div class="detail-value" id="modalTime"></div>
                    </div>

                    <!-- Room -->
                    <div class="detail-item room-info">
                        <div class="detail-label"><i class="fas fa-door-open" style="margin-right: 6px;"></i>Ruangan</div>
                        <div class="detail-value" id="modalRoom"></div>
                    </div>

                    <!-- Lecturer -->
                    <div class="detail-item lecturer-info">
                        <div class="detail-label"><i class="fas fa-chalkboard-user" style="margin-right: 6px;"></i>Dosen</div>
                        <div class="detail-value" id="modalLecturer"></div>
                    </div>

                    <!-- Credits -->
                    <div class="detail-item" style="border-left-color: #a78bfa;">
                        <div class="detail-label"><i class="fas fa-book" style="margin-right: 6px; color: #8b5cf6;"></i>SKS</div>
                        <div class="detail-value" id="modalCredits"></div>
                    </div>

                    <!-- Status -->
                    <div class="status-section" id="statusSection"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="modal-btn modal-btn-secondary" onclick="closeModal()">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        function openScheduleModal(scheduleId) {
            // Get schedule data from data attribute
            const scheduleElement = document.querySelector(`[data-schedule-id="${scheduleId}"]`);
            
            if (!scheduleElement) return;

            const courseName = scheduleElement.getAttribute('data-course-name');
            const courseCode = scheduleElement.getAttribute('data-course-code');
            const startTime = scheduleElement.getAttribute('data-start-time');
            const endTime = scheduleElement.getAttribute('data-end-time');
            const room = scheduleElement.getAttribute('data-room');
            const lecturer = scheduleElement.getAttribute('data-lecturer');
            const credits = scheduleElement.getAttribute('data-credits');
            const status = scheduleElement.getAttribute('data-status');

            // Format time
            const timeStr = startTime.substring(0, 5) + ' - ' + endTime.substring(0, 5) + ' WIB';

            // Populate modal
            document.getElementById('modalCourseName').textContent = courseName;
            document.getElementById('modalCourseCode').textContent = courseCode;
            document.getElementById('modalTime').textContent = timeStr;
            document.getElementById('modalRoom').textContent = room;
            document.getElementById('modalLecturer').textContent = lecturer;
            document.getElementById('modalCredits').textContent = credits + ' SKS';

            // Set status indicator
            const statusSection = document.getElementById('statusSection');
            statusSection.innerHTML = '';

            let statusText = '';
            let statusClass = '';
            let statusIcon = '';

            if (status === 'ended') {
                statusText = 'Kuliah Telah Selesai';
                statusClass = 'status-ended';
                statusIcon = '<i class="fas fa-check-circle"></i>';
            } else if (status === 'ongoing') {
                statusText = 'Sedang Berlangsung Sekarang';
                statusClass = 'status-ongoing';
                statusIcon = '<i class="fas fa-play-circle"></i>';
            } else if (status === 'upcoming') {
                statusText = 'Akan Berlangsung Nanti Hari Ini';
                statusClass = 'status-upcoming';
                statusIcon = '<i class="fas fa-clock"></i>';
            }

            if (statusText) {
                const statusHtml = `
                    <div class="status-indicator ${statusClass}">
                        ${statusIcon}
                        <span>${statusText}</span>
                    </div>
                `;
                statusSection.innerHTML = statusHtml;
            }

            // Show modal
            document.getElementById('scheduleModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('scheduleModal').classList.remove('active');
        }

        // Close modal when clicking outside
        document.getElementById('scheduleModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Keyboard shortcut to close modal
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        // Initialize Charts
        document.addEventListener('DOMContentLoaded', function() {
            initializeCharts();
        });

        function initializeCharts() {
            @php
                $pendingTasks = $totalTasks - $completedTasks;
                $remainingSks = max(0, 144 - ($academicRecord->total_sks_completed ?? 83));
            @endphp

            // Task Completion Chart (Doughnut)
            const taskCtx = document.getElementById('taskChart');
            if (taskCtx) {
                new Chart(taskCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Selesai', 'Pending'],
                        datasets: [{
                            data: [{{ $completedTasks }}, {{ $pendingTasks }}],
                            backgroundColor: [
                                '#10b981',
                                '#f59e0b'
                            ],
                            borderColor: '#ffffff',
                            borderWidth: 2,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    font: { size: 12, family: "'Inter', sans-serif" },
                                    color: '#64748b',
                                    padding: 12,
                                    usePointStyle: true
                                }
                            }
                        }
                    }
                });
            }

            // Academic Performance Chart (Radar)
            const performanceCtx = document.getElementById('performanceChart');
            if (performanceCtx) {
                new Chart(performanceCtx, {
                    type: 'radar',
                    data: {
                        labels: ['IPK', 'IP', 'Kehadiran', 'Tugas', 'Partisipasi'],
                        datasets: [{
                            label: 'Anda',
                            data: [
                                {{ (($academicRecord->ipk ?? 3.58) * 100 / 4) }},
                                {{ (($academicRecord->ip_semester ?? 3.65) * 100 / 4) }},
                                85,
                                {{ $totalTasks > 0 ? ($completedTasks / $totalTasks * 100) : 0 }},
                                80
                            ],
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 2,
                            pointBackgroundColor: '#3b82f6',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            r: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    font: { size: 10 },
                                    color: '#94a3b8'
                                },
                                grid: {
                                    color: 'rgba(226, 232, 240, 0.5)'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            // Credits Progress Chart (Bar)
            const creditsCtx = document.getElementById('creditsChart');
            if (creditsCtx) {
                const totalSks = {{ $academicRecord->total_sks_completed ?? 83 }};
                
                new Chart(creditsCtx, {
                    type: 'bar',
                    data: {
                        labels: ['Progress SKS'],
                        datasets: [
                            {
                                label: 'SKS Lulus',
                                data: [totalSks],
                                backgroundColor: '#3b82f6',
                                borderRadius: 6,
                                borderSkipped: false
                            },
                            {
                                label: 'SKS Sisa',
                                data: [{{ $remainingSks }}],
                                backgroundColor: '#e2e8f0',
                                borderRadius: 6,
                                borderSkipped: false
                            }
                        ]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: {
                                stacked: true,
                                ticks: {
                                    font: { size: 11 },
                                    color: '#64748b'
                                },
                                grid: {
                                    color: 'rgba(226, 232, 240, 0.5)'
                                },
                                max: 144
                            },
                            y: {
                                stacked: true,
                                ticks: {
                                    font: { size: 11 },
                                    color: '#64748b'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    font: { size: 11, family: "'Inter', sans-serif" },
                                    color: '#64748b',
                                    padding: 12,
                                    usePointStyle: true
                                }
                            }
                        }
                    }
                });
            }
        }
    </script>

    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        // Smooth theme toggle for mahasiswa dashboard
        (function() {
            const STORAGE_KEY = 'app_theme';
            const DARK_CLASS = 'dark-mode';
            
            function attachListeners() {
                document.querySelectorAll('[data-toggle-theme]').forEach(btn => {
                    btn.onclick = function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        
                        const html = document.documentElement;
                        const isDark = html.classList.contains(DARK_CLASS);
                        const newTheme = isDark ? 'light' : 'dark';
                        
                        // Apply smooth transition
                        html.style.transition = 'background-color 0.3s ease, color 0.3s ease';
                        
                        if (newTheme === 'dark') {
                            html.classList.add(DARK_CLASS);
                        } else {
                            html.classList.remove(DARK_CLASS);
                        }
                        
                        localStorage.setItem(STORAGE_KEY, newTheme);
                        
                        // Update all toggle buttons with smooth animation
                        document.querySelectorAll('[data-toggle-theme]').forEach(b => {
                            const icon = b.querySelector('i');
                            if (icon) {
                                icon.className = newTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
                                icon.style.transition = 'transform 0.3s ease';
                                icon.style.transform = 'rotate(180deg)';
                                setTimeout(() => icon.style.transform = 'rotate(0deg)', 300);
                            }
                        });
                    };
                });
            }
            
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', attachListeners);
            } else {
                attachListeners();
            }
        })();
    </script>
@endsection


