<!-- DEBUG TEST PAGE: Test Axios and Form Submission -->
@extends('layouts.admin')

@section('title', 'Test Form Submission')

@section('content')
<div class="admin-topbar">
    <h1>🧪 Test Form Submission</h1>
</div>

<div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); max-width: 900px;">
    <h2>1. Quick System Check</h2>
    <div id="systemCheckDiv" style="background: #f8fafc; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
        <p><strong>Checking system status...</strong></p>
    </div>

    <h2 style="margin-top: 24px;">2. Create Test Announcement</h2>
    <form id="testForm">
        @csrf
        <div style="margin-bottom: 16px;">
            <label for="title" class="form-label"><strong>Judul *</strong></label>
            <input type="text" class="form-control" id="title" name="title" placeholder="Test Pengumuman" value="Test - {{ now()->format('H:i:s') }}" required>
        </div>

        <div style="margin-bottom: 16px;">
            <label for="category" class="form-label"><strong>Kategori *</strong></label>
            <input type="text" class="form-control" id="category" name="category" placeholder="Akademik" value="Test" required>
        </div>

        <div style="margin-bottom: 16px;">
            <label for="content" class="form-label"><strong>Isi *</strong></label>
            <textarea class="form-control" id="content" name="content" rows="4" required>Ini adalah test pengumuman - {{ now() }}</textarea>
        </div>

        <div class="row" style="margin-bottom: 16px;">
            <div class="col-md-6">
                <label for="target_role" class="form-label"><strong>Target *</strong></label>
                <select class="form-select" id="target_role" name="target_role" required>
                    <option value="all">Semua User</option>
                    <option value="mahasiswa">Mahasiswa</option>
                    <option value="dosen">Dosen</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="status" class="form-label"><strong>Status *</strong></label>
                <select class="form-select" id="status" name="status" required>
                    <option value="published">Dipublikasikan</option>
                    <option value="draft">Draf</option>
                </select>
            </div>
        </div>

        <div class="row" style="margin-bottom: 16px;">
            <div class="col-md-6">
                <label for="start_date" class="form-label"><strong>Tanggal Mulai *</strong></label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ now()->format('Y-m-d') }}" required>
            </div>
            <div class="col-md-6">
                <label for="end_date" class="form-label"><strong>Tanggal Selesai</strong></label>
                <input type="date" class="form-control" id="end_date" name="end_date">
            </div>
        </div>

        <button type="submit" class="btn btn-primary" id="submitBtn">
            <i class="fas fa-paper-plane"></i> Submit Test
        </button>
    </form>

    <div id="statusDiv" style="margin-top: 24px; display: none; padding: 16px; border-radius: 8px; font-weight: 500;"></div>

    <h2 style="margin-top: 24px;">3. Console Output</h2>
    <div id="logDiv" style="background: #1e293b; color: #e2e8f0; padding: 16px; border-radius: 8px; font-family: monospace; font-size: 12px; max-height: 400px; overflow-y: auto; white-space: pre-wrap; word-wrap: break-word;"></div>
</div>

<script>
    const logDiv = document.getElementById('logDiv');
    const systemCheckDiv = document.getElementById('systemCheckDiv');
    const statusDiv = document.getElementById('statusDiv');
    const form = document.getElementById('testForm');
    const submitBtn = document.getElementById('submitBtn');

    // Override console.log to show in page
    const originalLog = console.log;
    function log(...args) {
        originalLog(...args);
        const msg = args.map(a => typeof a === 'object' ? JSON.stringify(a, null, 2) : String(a)).join(' ');
        logDiv.textContent += (logDiv.textContent ? '\n' : '') + msg;
        logDiv.scrollTop = logDiv.scrollHeight;
    }
    window.console.log = log;
    window.console.error = (...args) => {
        log('ERROR:', ...args);
    };
    window.console.warn = (...args) => {
        log('WARN:', ...args);
    };

    // System Check
    function runSystemCheck() {
        let html = '';
        
        html += '<p><strong>✓ Page Loaded</strong> - Time: ' + new Date().toLocaleTimeString() + '</p>';
        
        // Check CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) {
            html += '<p><strong>✓ CSRF Token Found</strong></p>';
        } else {
            html += '<p><strong>✗ CSRF Token NOT Found!</strong></p>';
        }

        // Check Axios
        if (typeof window.axios !== 'undefined') {
            html += '<p><strong>✓ Axios Available</strong></p>';
            html += '<p style="margin-left: 20px; font-size: 12px; color: #666;">URL: ' + window.axios.defaults.baseURL || '(default)' + '</p>';
            
            // Check CSRF in axios headers
            if (window.axios.defaults.headers.common['X-CSRF-TOKEN']) {
                html += '<p><strong>✓ CSRF Token in Axios Headers</strong></p>';
            } else {
                html += '<p><strong>✗ CSRF Token NOT in Axios Headers!</strong></p>';
            }
        } else {
            html += '<p><strong>✗ Axios NOT Available!</strong></p>';
        }

        // Check jQuery
        if (typeof $ !== 'undefined') {
            html += '<p><strong>✓ jQuery Available</strong></p>';
        } else {
            html += '<p><strong>⚠ jQuery Not Available (OK - using Axios)</strong></p>';
        }

        systemCheckDiv.innerHTML = html;
        log('System check completed');
    }

    // Form Submission
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        log('Form submitted!');

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';

        const formData = new FormData(form);
        const data = Object.fromEntries(formData);
        
        log('Submitting data:', data);

        try {
            log('Making axios POST to /announcements...');
            const response = await window.axios.post('/announcements', data);
            
            log('✓ Success response:', response.data);
            statusDiv.style.background = '#d1fae5';
            statusDiv.style.color = '#065f46';
            statusDiv.innerHTML = '<i class="fas fa-check-circle"></i> ✓ Pengumuman berhasil dibuat!<br><small>' + JSON.stringify(response.data) + '</small>';
            statusDiv.style.display = 'block';

        } catch (error) {
            log('✗ Error:', error.message);
            if (error.response) {
                log('Response status:', error.response.status);
                log('Response data:', error.response.data);
            }
            statusDiv.style.background = '#fee2e2';
            statusDiv.style.color = '#7f1d1d';
            statusDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> ✗ Error: ' + (error.response?.data?.message || error.message);
            statusDiv.style.display = 'block';

        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Test';
        }
    });

    // Run checks on load
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runSystemCheck);
    } else {
        runSystemCheck();
    }
</script>
@endsection
