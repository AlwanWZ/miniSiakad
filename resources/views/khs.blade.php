@extends('layouts.app')

@section('title', 'KHS - Kartu Hasil Studi')

@section('styles')
<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #1e293b;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        html.dark-mode body {
            background: #0f172a !important;
            color: #e2e8f0 !important;
        }

        .khs-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 24px;
        }

        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 30px;
            transition: color 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        html.dark-mode .page-title {
            color: #f1f5f9;
        }

        /* Card Styling */
        .card {
            background: white;
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }

        html.dark-mode .card {
            background: #1e293b !important;
            border: 1px solid #334155 !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
        }

        .card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        html.dark-mode .card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4) !important;
        }

        .card-title {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 14px;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: color 0.3s ease;
        }

        html.dark-mode .card-title {
            color: #f1f5f9 !important;
        }

        /* Table Styling */
        .table-wrapper {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-top: 30px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        html.dark-mode .table-wrapper {
            background: #1e293b !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        html.dark-mode thead {
            background: #0f172a !important;
            border-bottom: 2px solid #334155 !important;
        }

        th {
            padding: 16px;
            text-align: left;
            font-weight: 700;
            color: #1e293b;
            font-size: 13px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            transition: color 0.3s ease;
        }

        html.dark-mode th {
            color: #f1f5f9 !important;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
            color: #475569;
            transition: all 0.3s ease;
        }

        html.dark-mode td {
            border-bottom: 1px solid #334155 !important;
            color: #cbd5e1 !important;
        }

        tbody tr:hover {
            background: #f0f9ff;
        }

        html.dark-mode tbody tr:hover {
            background: #334155 !important;
        }

        .grade-badge {
            background: linear-gradient(135deg, #dbeafe, #e0f2fe);
            color: #1e40af;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        html.dark-mode .grade-badge {
            background: linear-gradient(135deg, #1e3a8a, #1e40af) !important;
            color: #93c5fd !important;
        }

        .semester-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-card {
            background: linear-gradient(135deg, #dbeafe, #e0f2fe);
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            transition: all 0.3s ease;
        }

        html.dark-mode .info-card {
            background: linear-gradient(135deg, #1e3a8a, #1e40af) !important;
        }

        .info-value {
            font-size: 28px;
            font-weight: 800;
            color: #1e40af;
            transition: color 0.3s ease;
        }

        html.dark-mode .info-value {
            color: #93c5fd !important;
        }

        .info-label {
            font-size: 12px;
            color: #0c4a6e;
            margin-top: 8px;
            text-transform: uppercase;
            transition: color 0.3s ease;
        }

        html.dark-mode .info-label {
            color: #bfdbfe !important;
        }

        /* ========== CALENDAR MODAL STYLES ========== */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            animation: fadeIn 0.3s ease;
        }
        .modal-overlay.active { display: flex; align-items: center; justify-content: center; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .modal-content { background: white; border-radius: 16px; width: 90%; max-width: 500px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); animation: slideUp 0.3s ease; max-height: 90vh; overflow-y: auto; }
        html.dark-mode .modal-content { background: #1e293b !important; }
        .modal-close { background: none; border: none; font-size: 24px; color: #64748b; cursor: pointer; padding: 8px; transition: all 0.3s ease; }
        html.dark-mode .modal-close { color: #cbd5e1 !important; }
        .modal-close:hover { color: #1e293b; transform: rotate(90deg); }
        html.dark-mode .modal-close:hover { color: #f1f5f9 !important; }
        .calendar-navigation { display: flex; justify-content: space-between; align-items: center; padding: 16px 24px; border-bottom: 1px solid #e2e8f0; }
        html.dark-mode .calendar-navigation { background: #0f172a !important; border-bottom-color: #334155 !important; }
        .calendar-navigation h3 { font-size: 18px; font-weight: 700; color: #1e293b; margin: 0; }
        html.dark-mode .calendar-navigation h3 { color: #f1f5f9 !important; }
        .calendar-nav-btn { background: none; border: none; font-size: 18px; color: #3b82f6; cursor: pointer; padding: 8px 12px; border-radius: 6px; transition: all 0.3s ease; }
        html.dark-mode .calendar-nav-btn { color: #60a5fa !important; }
        .calendar-nav-btn:hover { background: #f1f5f9; }
        html.dark-mode .calendar-nav-btn:hover { background: #334155 !important; }
        .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; padding: 16px; }
        .calendar-day-header { text-align: center; font-weight: 700; color: #64748b; padding: 12px 8px; font-size: 12px; text-transform: uppercase; }
        .calendar-day { aspect-ratio: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; border: 1px solid #e2e8f0; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.2s ease; font-size: 14px; position: relative; padding: 4px; text-align: center; overflow: hidden; }
        html.dark-mode .calendar-day:not(.marked) { background: #334155 !important; border-color: #475569 !important; color: #cbd5e1 !important; }
        .calendar-day:hover { background: #f1f5f9; border-color: #3b82f6; transform: translateY(-2px); box-shadow: 0 4px 8px rgba(59, 130, 246, 0.15); }
        html.dark-mode .calendar-day:hover:not(.marked) { background: #475569 !important; border-color: #60a5fa !important; }
        .calendar-day.today { background: linear-gradient(135deg, #3b82f6, #60a5fa); color: white; border-color: #3b82f6; }
        .calendar-day.marked { color: #1e293b; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); }
        html.dark-mode .calendar-day.marked { color: white !important; }
        .calendar-day.marked::after { content: ''; position: absolute; width: 6px; height: 6px; background: white; border-radius: 50%; bottom: 2px; left: 50%; transform: translateX(-50%); }
        .calendar-day.other-month { color: #cbd5e1; pointer-events: none; }
        html.dark-mode .calendar-day.other-month { color: #475569 !important; }
        html.dark-mode .calendar-day-header { color: #94a3b8 !important; }
        .marked-dates-section { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 16px; max-height: 200px; overflow-y: auto; }
        html.dark-mode .marked-dates-section { background: #0f172a !important; border-top-color: #334155 !important; }
        .marked-date-item { background: white; border-left: 4px solid #3b82f6; padding: 12px; margin-bottom: 8px; border-radius: 6px; transition: all 0.3s ease; }
        html.dark-mode .marked-date-item { background: #334155 !important; border-left-color: #60a5fa !important; }
        .marked-date-item-title { font-weight: 600; color: #1e293b; font-size: 13px; margin-bottom: 4px; }
        html.dark-mode .marked-date-item-title { color: #f1f5f9 !important; }
        .marked-date-item-date { font-size: 12px; color: #64748b; }
        html.dark-mode .marked-date-item-date { color: #94a3b8 !important; }
    </style>
@endsection

@section('content')
<div class="khs-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
            <h1 class="page-title" style="margin-bottom: 0;">
                <i class="fas fa-book"></i> Kartu Hasil Studi (KHS)
            </h1>
            
            <div style="display: flex; align-items: center; gap: 12px;">
                <label for="semesterSelect" style="font-weight: 600; color: #1e293b; transition: color 0.3s ease;">
                    <i class="fas fa-calendar"></i> Pilih Semester:
                </label>
                <select id="semesterSelect" style="
                    padding: 10px 14px;
                    border: 1px solid #cbd5e1;
                    border-radius: 8px;
                    font-size: 14px;
                    font-weight: 500;
                    background: white;
                    color: #1e293b;
                    cursor: pointer;
                    transition: all 0.3s ease;
                    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                ">
                    <option value="">-- Loading --</option>
                </select>
            </div>
        </div>

        <div class="semester-info">
            @php
                $academicRecord = auth()->user()->academicRecord;
                $semester = $academicRecord->semester ?? 5;
                $gpa = $academicRecord->gpa ?? 3.50;
                $credits = $academicRecord->total_credits ?? 120;
            @endphp
            
            <div class="info-card">
                <div class="info-value" id="semesterValue">{{ $semester }}</div>
                <div class="info-label">Semester</div>
            </div>
            <div class="info-card">
                <div class="info-value" id="ipaValue">{{ number_format($gpa, 2) }}</div>
                <div class="info-label">IP</div>
            </div>
            <div class="info-card">
                <div class="info-value" id="creditsValue">{{ $credits }}</div>
                <div class="info-label">SKS</div>
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 120px;">Kode MK</th>
                        <th>Mata Kuliah</th>
                        <th style="width: 100px;">SKS</th>
                        <th style="width: 100px;">Nilai</th>
                        <th style="width: 100px;">Grade</th>
                    </tr>
                </thead>
                <tbody id="khsTableBody">
                    <tr>
                        <td colspan="5" style="padding: 30px; text-align: center;">
                            <i class="fas fa-spinner fa-spin" style="font-size: 24px; opacity: 0.5;"></i>
                            Loading...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        let currentSemester = {{ $semester }};
        const availableSemesters = @json(isset($availableSemesters) ? $availableSemesters : []);

        function initSemesterSelector() {
            const select = document.getElementById('semesterSelect');
            select.innerHTML = '';

            // Sort semesters in descending order
            const sorted = [...availableSemesters].sort((a, b) => b - a);
            
            sorted.forEach(sem => {
                const option = document.createElement('option');
                option.value = sem;
                option.textContent = `Semester ${sem}`;
                option.selected = (sem === currentSemester);
                select.appendChild(option);
            });

            select.addEventListener('change', loadSemesterData);
            
            // Load initial data
            loadSemesterData();
        }

        async function loadSemesterData() {
            const semester = document.getElementById('semesterSelect').value;
            if (!semester) return;

            currentSemester = semester;
            const tableBody = document.getElementById('khsTableBody');
            
            // Show loading
            tableBody.innerHTML = '<tr><td colspan="5" style="padding: 30px; text-align: center;"><i class="fas fa-spinner fa-spin" style="font-size: 24px; opacity: 0.5;"></i> Loading...</td></tr>';

            try {
                const response = await fetch(`/khs/semester/${semester}`);
                const data = await response.json();

                if (!data || !data.courses || data.courses.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="5" style="padding: 30px; text-align: center;"><i class="fas fa-inbox" style="font-size: 32px; opacity: 0.5; margin-bottom: 8px; display: block;"></i> Belum ada data untuk semester ini</td></tr>';
                    document.getElementById('semesterValue').textContent = semester;
                    document.getElementById('ipaValue').textContent = '0.00';
                    document.getElementById('creditsValue').textContent = '0';
                    return;
                }

                // Update semester info
                document.getElementById('semesterValue').textContent = semester;
                document.getElementById('ipaValue').textContent = (data.ip || 0).toFixed(2);
                document.getElementById('creditsValue').textContent = data.total_credits || 0;

                // Build table rows
                let html = '';
                data.courses.forEach(course => {
                    const gradeColor = getGradeColor(course.grade);
                    html += `
                        <tr>
                            <td><strong>${course.code || course.course_code || 'N/A'}</strong></td>
                            <td>${course.name || course.course_name || 'N/A'}</td>
                            <td>${course.credits || course.credit || 0}</td>
                            <td>${course.score || course.grade_point || 'N/A'}</td>
                            <td><span class="grade-badge" style="background-color: ${gradeColor}; color: white;">${course.grade || 'N/A'}</span></td>
                        </tr>
                    `;
                });

                tableBody.innerHTML = html;
            } catch (error) {
                console.error('Error loading semester data:', error);
                tableBody.innerHTML = '<tr><td colspan="5" style="padding: 30px; text-align: center; color: #ef4444;"><i class="fas fa-exclamation-circle"></i> Gagal memuat data</td></tr>';
            }
        }

        function getGradeColor(grade) {
            const colors = {
                'A': '#10b981',
                'B': '#3b82f6',
                'C': '#f59e0b',
                'D': '#ef4444',
                'E': '#6b7280',
            };
            return colors[grade?.charAt(0)] || '#6b7280';
        }

        document.addEventListener('DOMContentLoaded', initSemesterSelector);
    </script>

    <style>
        html.dark-mode #semesterSelect {
            background: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }

        html.dark-mode label {
            color: #f1f5f9 !important;
        }
    </style>
