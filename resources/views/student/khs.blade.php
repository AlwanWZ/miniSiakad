@extends('layouts.app')

@section('title', 'Kartu Hasil Studi - Mini Siakad')

@section('styles')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        html.dark-mode body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Header Premium */
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: float 20s linear infinite;
        }

        @keyframes float {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .page-header > * {
            position: relative;
            z-index: 1;
        }

        .page-header h1 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 10px;
            letter-spacing: -0.5px;
        }

        .page-header p {
            font-size: 15px;
            opacity: 0.95;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .page-header-info {
            display: flex;
            gap: 15px;
            align-items: center;
            font-size: 14px;
        }

        .page-header-info i {
            font-size: 18px;
            opacity: 0.8;
        }

        /* Summary Cards Premium */
        .khs-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        html.dark-mode .summary-card {
            background: #1e293b;
            border-color: #334155;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        }

        .summary-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.2);
        }

        .summary-label {
            font-size: 13px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        html.dark-mode .summary-label {
            color: #94a3b8;
        }

        .summary-label i {
            font-size: 16px;
            color: #667eea;
        }

        .summary-value {
            font-size: 32px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
        }

        html.dark-mode .summary-value {
            color: #e2e8f0;
        }

        .summary-sublabel {
            font-size: 12px;
            color: #94a3b8;
            font-weight: 500;
        }

        /* Semester Section */
        .semester-section {
            background: white;
            border-radius: 16px;
            margin-bottom: 30px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        html.dark-mode .semester-section {
            background: #1e293b;
            border-color: #334155;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        }

        .semester-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .semester-header h3 {
            font-size: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .semester-header i {
            font-size: 24px;
            opacity: 0.9;
        }

        .semester-badge {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        .semester-stats {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .stat-label {
            opacity: 0.9;
        }

        .stat-value {
            font-size: 18px;
            font-weight: 700;
        }

        /* Semester Navigation */
        .semester-nav {
            padding: 20px 24px;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        html.dark-mode .semester-nav {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            border-bottom-color: #475569;
        }

        .semester-nav label {
            font-weight: 600;
            color: #0c4a6e;
            display: flex;
            gap: 8px;
            align-items: center;
            font-size: 14px;
        }

        html.dark-mode .semester-nav label {
            color: #e0f2fe;
        }

        .semester-nav select {
            padding: 10px 14px;
            border-radius: 8px;
            border: 2px solid #cbd5e1;
            background: white;
            color: #0c4a6e;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .semester-nav select:hover {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .semester-nav select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }

        html.dark-mode .semester-nav select {
            background: #1e293b;
            border-color: #475569;
            color: #e0f2fe;
        }

        /* Course Table Premium */
        .course-table {
            width: 100%;
            border-collapse: collapse;
        }

        .course-table thead {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border-bottom: 2px solid #e2e8f0;
        }

        html.dark-mode .course-table thead {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            border-bottom-color: #475569;
        }

        .course-table th {
            padding: 16px 20px;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            color: #0c4a6e;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        html.dark-mode .course-table th {
            color: #e0f2fe;
        }

        .course-table td {
            padding: 18px 20px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        html.dark-mode .course-table td {
            border-bottom-color: #334155;
        }

        .course-table tbody tr {
            transition: all 0.2s ease;
        }

        .course-table tbody tr:hover {
            background: #f8fafc;
        }

        html.dark-mode .course-table tbody tr:hover {
            background: #0f172a;
        }

        .course-code {
            font-weight: 700;
            color: #0c4a6e;
            font-family: 'Courier New', monospace;
        }

        html.dark-mode .course-code {
            color: #bfdbfe;
        }

        .course-name {
            color: #1e293b;
        }

        html.dark-mode .course-name {
            color: #e2e8f0;
        }

        /* Grade Badges with Animation */
        .grade-badge {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
            text-align: center;
            min-width: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .grade-a {
            background: linear-gradient(135deg, #86efac 0%, #4ade80 100%);
            color: #166534;
            border: 1px solid #22c55e;
        }

        .grade-a:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
        }

        .grade-b {
            background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
            color: white;
            border: 1px solid #2563eb;
        }

        .grade-b:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .grade-c {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #78350f;
            border: 1px solid #f59e0b;
        }

        .grade-c:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        .grade-d {
            background: linear-gradient(135deg, #f87171 0%, #ef4444 100%);
            color: white;
            border: 1px solid #dc2626;
        }

        .grade-d:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #94a3b8;
            font-size: 15px;
        }

        /* Score Display */
        .score-display {
            font-weight: 700;
            color: #0c4a6e;
            font-size: 15px;
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            padding: 6px 10px;
            border-radius: 6px;
            display: inline-block;
            min-width: 40px;
            text-align: center;
        }

        html.dark-mode .score-display {
            background: rgba(37, 99, 235, 0.2);
            color: #bfdbfe;
        }

        /* Print Button */
        .print-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            display: flex;
            gap: 8px;
            align-items: center;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .print-btn:active {
            transform: translateY(0);
        }

        /* Performance Indicator */
        .performance-bar {
            width: 100%;
            height: 6px;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
            margin-top: 10px;
        }

        html.dark-mode .performance-bar {
            background: #334155;
        }

        .performance-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transition: width 0.5s ease;
            border-radius: 3px;
        }

        @media (max-width: 768px) {
            .page-header {
                padding: 24px;
            }

            .page-header h1 {
                font-size: 24px;
            }

            .khs-summary {
                grid-template-columns: 1fr;
            }

            .semester-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .semester-stats {
                width: 100%;
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .course-table th,
            .course-table td {
                padding: 12px 10px;
                font-size: 12px;
            }
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .print-btn,
            .semester-nav {
                display: none;
            }

            .page-header {
                box-shadow: none;
                border: 1px solid #e2e8f0;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap; gap: 20px;">
                <div>
                    <h1><i class="fas fa-graduation-cap" style="margin-right: 12px;"></i>Kartu Hasil Studi (KHS)</h1>
                    <p>
                        <span class="page-header-info">
                            <i class="fas fa-user-circle"></i>
                            {{ auth()->user()->name }}
                        </span>
                        <span class="page-header-info">
                            <i class="fas fa-id-card"></i>
                            NIM: {{ auth()->user()->nim }}
                        </span>
                        <span class="page-header-info">
                            <i class="fas fa-book"></i>
                            Teknik Informatika
                        </span>
                    </p>
                </div>
                <button class="print-btn" onclick="window.print()">
                    <i class="fas fa-print"></i> Cetak KHS
                </button>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="khs-summary">
            <div class="summary-card">
                <div class="summary-label"><i class="fas fa-graduation-cap"></i> IPK Kumulatif</div>
                <div class="summary-value" id="cumulativeGPA">{{ number_format(auth()->user()->calculateCumulativeGPA(), 2) }}</div>
                <div style="font-size: 11px; color: #94a3b8; margin-top: 4px;">Semua Semester</div>
            </div>
            <div class="summary-card">
                <div class="summary-label"><i class="fas fa-books"></i> IP Semester</div>
                <div class="summary-value" id="semesterGPA">-</div>
                <div style="font-size: 11px; color: #94a3b8; margin-top: 4px;" id="semesterLabel">-</div>
            </div>
            <div class="summary-card">
                <div class="summary-label"><i class="fas fa-check-circle"></i> SKS Semester</div>
                <div class="summary-value" id="semesterCredits">-</div>
                <div style="font-size: 11px; color: #94a3b8; margin-top: 4px;">SKS Lulus</div>
            </div>
            <div class="summary-card">
                <div class="summary-label"><i class="fas fa-book-open"></i> Total SKS</div>
                <div class="summary-value">{{ auth()->user()->getTotalCreditsCompleted() }}</div>
                <div style="font-size: 11px; color: #94a3b8; margin-top: 4px;">Keseluruhan</div>
            </div>
        </div>

        <!-- Semester Navigation -->
        <div class="semester-nav">
            <label>
                <i class="fas fa-calendar-check"></i> Pilih Semester:
            </label>
            <select id="semesterSelect" onchange="loadSemesterData()">
                <option value="">Loading...</option>
            </select>
        </div>

        <!-- Semester Section -->
        <div class="semester-section">
            <!-- Semester Header -->
            <div class="semester-header">
                <div>
                    <h3>
                        <i class="fas fa-book-open"></i>
                        Semester <span id="semesterNum">-</span>
                        <span class="semester-badge" id="semesterBadge">-</span>
                    </h3>
                </div>
                <div class="semester-stats">
                    <div class="stat-item">
                        <span class="stat-label">IP:</span>
                        <span class="stat-value" id="semesterIPHeader">-</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">SKS:</span>
                        <span class="stat-value" id="semesterSKSHeader">-</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">IPK:</span>
                        <span class="stat-value" id="cumulativeIPHeader">-</span>
                    </div>
                </div>
            </div>

            <!-- Course Table -->
            <table class="course-table">
                <thead>
                    <tr>
                        <th style="width: 11%;">Kode Matkul</th>
                        <th style="width: 30%;">Nama Mata Kuliah</th>
                        <th style="width: 7%;">SKS</th>
                        <th style="width: 11%;">Nilai Angka</th>
                        <th style="width: 9%;">Nilai Huruf</th>
                        <th style="width: 11%;">Bobot Nilai</th>
                        <th style="width: 21%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody id="khsTableBody">
                    <tr>
                        <td colspan="7" class="no-data">
                            <i class="fas fa-spinner fa-spin"></i> Loading...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        let currentSemester = {{ $selectedSemester }};
        const availableSemesters = @json($availableSemesters ?? []);
        const currentSemesterNum = {{ $currentSemester }};

        function initSemesterSelector() {
            console.log('initSemesterSelector called');
            console.log('availableSemesters:', availableSemesters);
            console.log('currentSemester:', currentSemester);
            console.log('currentSemesterNum:', currentSemesterNum);
            
            const select = document.getElementById('semesterSelect');
            select.innerHTML = '';

            // Sort semesters in descending order
            const sorted = [...availableSemesters].sort((a, b) => b - a);
            
            sorted.forEach(sem => {
                const option = document.createElement('option');
                option.value = sem;
                option.textContent = `Semester ${sem}` + (sem === currentSemesterNum ? ' (AKTIF)' : '');
                option.selected = (sem === currentSemester);
                select.appendChild(option);
            });

            console.log('Initialized selector with options:', sorted);
            loadSemesterData();
        }

        async function loadSemesterData() {
            const semester = document.getElementById('semesterSelect').value;
            console.log('loadSemesterData called with semester:', semester);
            if (!semester) {
                console.log('No semester selected');
                return;
            }

            currentSemester = semester;
            const tableBody = document.getElementById('khsTableBody');
            
            // Show loading
            tableBody.innerHTML = '<tr><td colspan="7" class="no-data"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>';

            try {
                const url = `/khs/semester/${semester}`;
                console.log('Fetching from:', url);
                
                const response = await fetch(url);
                console.log('Response status:', response.status);
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const data = await response.json();
                console.log('Response data:', data);

                if (!data || !data.courses || data.courses.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="7" class="no-data"><i class="fas fa-inbox"></i> Belum ada data KHS untuk semester ini</td></tr>';
                    return;
                }

                // Build table rows
                let html = '';
                let totalCredits = 0;
                
                data.courses.forEach(course => {
                    console.log('Processing course:', course);
                    const gradeClass = 'grade-' + (course.grade?.toLowerCase?.()[0] || 'e');
                    const gradePoint = parseFloat(course.grade_point) || 0;
                    const credit = parseInt(course.credit) || 0;
                    totalCredits += credit;
                    
                    html += `
                        <tr>
                            <td class="course-code">${course.course_code || course.code || 'N/A'}</td>
                            <td class="course-name">${course.course_name || course.name || 'N/A'}</td>
                            <td style="text-align: center; font-weight: 600;">${credit}</td>
                            <td style="text-align: center;">
                                <span class="score-display">${parseInt(course.score) || '-'}</span>
                            </td>
                            <td style="text-align: center;">
                                <span class="grade-badge ${gradeClass}">
                                    ${course.grade || 'N/A'}
                                </span>
                            </td>
                            <td style="text-align: center; font-weight: 700;">${gradePoint.toFixed(2)}</td>
                            <td style="color: #64748b; font-size: 13px;">
                                <i class="fas fa-check-circle" style="color: #22c55e;"></i> Lulus
                            </td>
                        </tr>
                    `;
                });

                console.log('Built HTML:', html);
                tableBody.innerHTML = html;
                console.log('Updated table successfully');
                
                // Update summary cards
                updateSummaryCards(data, totalCredits, semester);
                
            } catch (error) {
                console.error('Error loading semester data:', error);
                tableBody.innerHTML = `<tr><td colspan="7" class="no-data" style="color: #ef4444;"><i class="fas fa-exclamation-circle"></i> ${error.message}</td></tr>`;
            }
        }
        
        function updateSummaryCards(data, totalCredits, semester) {
            // Update semester GPA
            const semesterIP = parseFloat(data.ip).toFixed(2);
            const cumulativeIP = parseFloat(data.cumulative_gpa).toFixed(2);
            
            // Update in summary cards
            document.getElementById('semesterGPA').textContent = semesterIP;
            document.getElementById('semesterLabel').textContent = `Semester ${semester}`;
            document.getElementById('semesterCredits').textContent = totalCredits;
            document.getElementById('cumulativeGPA').textContent = cumulativeIP;
            
            // Update in semester header
            document.getElementById('semesterNum').textContent = semester;
            document.getElementById('semesterIPHeader').textContent = semesterIP;
            document.getElementById('semesterSKSHeader').textContent = totalCredits;
            document.getElementById('cumulativeIPHeader').textContent = cumulativeIP;
            
            // Update badge status
            const badgeEl = document.getElementById('semesterBadge');
            const isActive = semester == currentSemesterNum;
            if (isActive) {
                badgeEl.textContent = 'AKTIF';
                badgeEl.style.background = 'rgba(34, 197, 94, 0.3)';
                badgeEl.style.borderColor = '#22c55e';
            } else {
                badgeEl.textContent = 'SELESAI';
                badgeEl.style.background = 'rgba(107, 114, 128, 0.2)';
                badgeEl.style.borderColor = '#6b7280';
            }
        }

        document.addEventListener('DOMContentLoaded', initSemesterSelector);
    </script>
@endsection

```
