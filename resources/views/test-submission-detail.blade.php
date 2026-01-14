@extends('layouts.app')

@section('title', 'Test Submission Navigation')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 30px; font-family: 'Inter', sans-serif;">
    <h1 style="color: #1e293b; margin-bottom: 30px;">🧪 Test Submission Navigation</h1>
    
    <div style="display: grid; gap: 20px;">
        <!-- Test 1: Check Latest Submissions -->
        <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <h2 style="color: #3b82f6; margin-bottom: 15px;">✅ Test 1: Latest Submissions</h2>
            <p style="color: #64748b; margin-bottom: 15px;">
                Menampilkan 5 submission terbaru dari database. Klik ID untuk navigate ke detail page.
            </p>
            
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f1f5f9;">
                        <th style="padding: 10px; text-align: left; border: 1px solid #e2e8f0;">ID</th>
                        <th style="padding: 10px; text-align: left; border: 1px solid #e2e8f0;">Student</th>
                        <th style="padding: 10px; text-align: left; border: 1px solid #e2e8f0;">Task</th>
                        <th style="padding: 10px; text-align: left; border: 1px solid #e2e8f0;">Status</th>
                        <th style="padding: 10px; text-align: left; border: 1px solid #e2e8f0;">Submitted</th>
                        <th style="padding: 10px; text-align: left; border: 1px solid #e2e8f0;">Action</th>
                    </tr>
                </thead>
                <tbody id="submissions-table">
                    <tr>
                        <td colspan="6" style="padding: 20px; text-align: center; color: #94a3b8;">
                            <i class="fas fa-spinner fa-spin"></i> Loading...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Test 2: My Submissions -->
        <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <h2 style="color: #10b981; margin-bottom: 15px;">✅ Test 2: My Submissions</h2>
            <p style="color: #64748b; margin-bottom: 15px;">
                Menampilkan submission Anda sendiri. Klik "View" untuk lihat detail.
            </p>
            
            <div id="my-submissions" style="background: #f8fafc; padding: 20px; border-radius: 6px;">
                <p style="text-align: center; color: #94a3b8;">
                    <i class="fas fa-spinner fa-spin"></i> Loading...
                </p>
            </div>
        </div>

        <!-- Test 3: Authorization Test -->
        <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <h2 style="color: #f59e0b; margin-bottom: 15px;">🔒 Test 3: Authorization Test</h2>
            <p style="color: #64748b; margin-bottom: 15px;">
                Coba akses submission student lain. Should redirect ke /tasks.
            </p>
            
            <div style="display: flex; gap: 10px;">
                <input type="number" id="testSubmissionId" placeholder="Masukan Submission ID" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; flex: 1;">
                <button onclick="testAuthAccess()" style="padding: 8px 16px; background: #f59e0b; color: white; border: none; border-radius: 6px; cursor: pointer;">
                    Test Access
                </button>
            </div>
            <p id="auth-result" style="margin-top: 10px; color: #94a3b8;"></p>
        </div>

        <!-- Test 4: API Response Check -->
        <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <h2 style="color: #8b5cf6; margin-bottom: 15px;">🔌 Test 4: API Response Check</h2>
            <p style="color: #64748b; margin-bottom: 15px;">
                Check API response dari GET /submissions/{id}
            </p>
            
            <textarea id="apiResponse" style="width: 100%; height: 200px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-family: monospace; font-size: 12px; background: #f8fafc;">
{ response akan ditampilkan di sini }
            </textarea>
        </div>
    </div>
</div>

<script>
async function loadSubmissions() {
    try {
        // Fetch dari API - untuk dosen melihat semua submissions
        const response = await fetch('/api/dosen/tasks/1/submissions', {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        if (response.ok) {
            const data = await response.json();
            const tbody = document.getElementById('submissions-table');
            
            if (data.submissions && data.submissions.length > 0) {
                tbody.innerHTML = data.submissions.slice(0, 5).map(sub => `
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 10px; border: 1px solid #e2e8f0;">
                            <a href="/submissions/${sub.id}" style="color: #3b82f6; text-decoration: none;">
                                #${sub.id}
                            </a>
                        </td>
                        <td style="padding: 10px; border: 1px solid #e2e8f0;">${sub.student_name}</td>
                        <td style="padding: 10px; border: 1px solid #e2e8f0;">Task ID: ${sub.id}</td>
                        <td style="padding: 10px; border: 1px solid #e2e8f0;">
                            <span style="background: ${sub.status === 'graded' ? '#dbeafe' : '#d1fae5'}; color: ${sub.status === 'graded' ? '#1e40af' : '#065f46'}; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                                ${sub.status}
                            </span>
                        </td>
                        <td style="padding: 10px; border: 1px solid #e2e8f0;">${sub.submitted_at}</td>
                        <td style="padding: 10px; border: 1px solid #e2e8f0;">
                            <a href="/submissions/${sub.id}" style="color: #3b82f6; cursor: pointer; text-decoration: none;">
                                View →
                            </a>
                        </td>
                    </tr>
                `).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="6" style="padding: 20px; text-align: center; color: #94a3b8;">Tidak ada submissions</td></tr>';
            }
        }
    } catch (error) {
        console.error('Error loading submissions:', error);
        document.getElementById('submissions-table').innerHTML = `
            <tr>
                <td colspan="6" style="padding: 20px; text-align: center; color: #ef4444;">
                    Error: ${error.message}
                </td>
            </tr>
        `;
    }
}

async function loadMySubmissions() {
    try {
        // Fetch dari API tasks untuk student
        const response = await fetch('/api/tasks?status=submitted', {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        if (response.ok) {
            const data = await response.json();
            const container = document.getElementById('my-submissions');
            
            // Since this might vary, create a simple display
            container.innerHTML = `
                <p style="color: #64748b; margin-bottom: 10px;">
                    📝 Submissions Anda akan ditampilkan di halaman /tasks
                </p>
                <p style="color: #94a3b8; font-size: 14px;">
                    Setiap tugas yang sudah Anda kumpulkan akan memiliki button "Lihat" untuk melihat detail.
                </p>
                <a href="/tasks" style="display: inline-block; margin-top: 10px; padding: 8px 16px; background: #3b82f6; color: white; text-decoration: none; border-radius: 6px;">
                    Go to Tasks Page →
                </a>
            `;
        }
    } catch (error) {
        document.getElementById('my-submissions').innerHTML = `
            <p style="color: #ef4444;">Error: ${error.message}</p>
        `;
    }
}

function testAuthAccess() {
    const submissionId = document.getElementById('testSubmissionId').value;
    if (!submissionId) {
        alert('Masukan Submission ID');
        return;
    }
    
    const result = document.getElementById('auth-result');
    result.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Testing access to submission #${submissionId}...`;
    
    // Try to access - if unauthorized, will redirect
    fetch(`/submissions/${submissionId}`, {
        method: 'GET',
        headers: {
            'Accept': 'text/html',
        }
    })
    .then(response => {
        if (response.ok) {
            result.innerHTML = `
                ✅ <strong>SUCCESS:</strong> You have access to submission #${submissionId}
                <a href="/submissions/${submissionId}" style="display: block; margin-top: 10px; color: #3b82f6;">
                    View Submission →
                </a>
            `;
        } else if (response.status === 403 || response.url.includes('/tasks')) {
            result.innerHTML = `⛔ <strong>DENIED:</strong> You don't have permission to view this submission (as expected)`;
        } else {
            result.innerHTML = `⚠️ <strong>ERROR:</strong> Response status ${response.status}`;
        }
    })
    .catch(error => {
        result.innerHTML = `❌ <strong>ERROR:</strong> ${error.message}`;
    });
}

// Load submissions on page load
document.addEventListener('DOMContentLoaded', function() {
    loadSubmissions();
    loadMySubmissions();
});
</script>
@endsection
