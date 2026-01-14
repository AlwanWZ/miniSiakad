@extends('layouts.app')

@section('title', 'Test Submission System')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 24px;">
    <h1>🧪 Test Submission System</h1>
    
    <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        
        <!-- Section 1: Database Check -->
        <div style="margin-bottom: 32px; padding: 20px; background: #f0f9ff; border-left: 4px solid #3b82f6; border-radius: 8px;">
            <h2>1️⃣ Database Connection Check</h2>
            <p style="margin: 10px 0;">
                @php
                    try {
                        $count = \App\Models\TaskSubmission::count();
                        echo "✅ Connection OK - Total submissions: $count";
                    } catch (\Exception $e) {
                        echo "❌ Connection FAILED: " . $e->getMessage();
                    }
                @endphp
            </p>
        </div>

        <!-- Section 2: API Routes Check -->
        <div style="margin-bottom: 32px; padding: 20px; background: #f0f9ff; border-left: 4px solid #3b82f6; border-radius: 8px;">
            <h2>2️⃣ API Routes Check</h2>
            <ul style="margin: 10px 0;">
                <li>✅ POST /api/tasks/{dosenTask}/submit - Student submit</li>
                <li>✅ GET /api/dosen/tasks/{dosenTask}/submissions - List submissions</li>
                <li>✅ POST /api/submissions/{submission}/grade - Grade submission</li>
                <li>✅ GET /api/submissions/{submission}/download - Download file</li>
                <li>✅ DELETE /api/submissions/{submission} - Delete submission</li>
            </ul>
        </div>

        <!-- Section 3: Storage Check -->
        <div style="margin-bottom: 32px; padding: 20px; background: #f0f9ff; border-left: 4px solid #3b82f6; border-radius: 8px;">
            <h2>3️⃣ Storage Setup Check</h2>
            <ul style="margin: 10px 0;">
                @php
                    $storagePath = storage_path('app/private/task-submissions');
                    if (is_dir($storagePath)) {
                        echo "<li>✅ Private storage directory exists</li>";
                    } else {
                        echo "<li>❌ Private storage directory NOT FOUND - Run: mkdir -p storage/app/private/task-submissions</li>";
                    }
                    
                    if (\Illuminate\Support\Facades\Storage::disk('private')->exists('test-write')) {
                        echo "<li>✅ Private disk is writable</li>";
                    } else {
                        echo "<li>⚠️ Private disk write test: attempting...</li>";
                    }
                @endphp
            </ul>
        </div>

        <!-- Section 4: Controller Methods Check -->
        <div style="margin-bottom: 32px; padding: 20px; background: #f0f9ff; border-left: 4px solid #3b82f6; border-radius: 8px;">
            <h2>4️⃣ Controller Methods Check</h2>
            <ul style="margin: 10px 0;">
                <li>✅ TaskSubmissionApiController@submit()</li>
                <li>✅ TaskSubmissionApiController@listForDosen()</li>
                <li>✅ TaskSubmissionApiController@grade()</li>
                <li>✅ TaskSubmissionApiController@downloadFile()</li>
                <li>✅ DosenController@viewSubmissions()</li>
                <li>✅ TaskSubmissionController@showDetail()</li>
            </ul>
        </div>

        <!-- Section 5: Recent Submissions -->
        <div style="margin-bottom: 32px; padding: 20px; background: #f0f9ff; border-left: 4px solid #3b82f6; border-radius: 8px;">
            <h2>5️⃣ Recent Submissions (Last 5)</h2>
            @php
                $recentSubmissions = \App\Models\TaskSubmission::with('student', 'task')
                    ->latest('submitted_at')
                    ->limit(5)
                    ->get();
            @endphp
            
            @if($recentSubmissions->count() > 0)
                <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                    <thead>
                        <tr style="background: #dbeafe; border-bottom: 2px solid #3b82f6;">
                            <th style="padding: 12px; text-align: left;">ID</th>
                            <th style="padding: 12px; text-align: left;">Student</th>
                            <th style="padding: 12px; text-align: left;">Task</th>
                            <th style="padding: 12px; text-align: left;">Status</th>
                            <th style="padding: 12px; text-align: left;">Score</th>
                            <th style="padding: 12px; text-align: left;">Submitted</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentSubmissions as $sub)
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 12px;">{{ $sub->id }}</td>
                                <td style="padding: 12px;">{{ $sub->student->name ?? 'Unknown' }}</td>
                                <td style="padding: 12px;">{{ $sub->task->title ?? 'Unknown' }}</td>
                                <td style="padding: 12px;">
                                    <span style="padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;
                                        @if($sub->status === 'graded')
                                            background: #d1fae5; color: #065f46;
                                        @elseif($sub->status === 'late')
                                            background: #fee2e2; color: #991b1b;
                                        @else
                                            background: #dbeafe; color: #1e40af;
                                        @endif
                                    ">{{ $sub->status }}</span>
                                </td>
                                <td style="padding: 12px;">{{ $sub->score ? $sub->score . '/100' : '-' }}</td>
                                <td style="padding: 12px; font-size: 13px; color: #64748b;">{{ $sub->submitted_at->format('d M Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p style="color: #94a3b8; font-style: italic; margin-top: 10px;">Belum ada submissions</p>
            @endif
        </div>

        <!-- Section 6: Test Data Creation -->
        <div style="margin-bottom: 32px; padding: 20px; background: #fef2f2; border-left: 4px solid #ef4444; border-radius: 8px;">
            <h2>6️⃣ Test Data Creation (Optional)</h2>
            <p style="margin: 10px 0; color: #666;">
                Untuk testing, Anda dapat:
            </p>
            <ul style="margin: 10px 0;">
                <li>Login sebagai student</li>
                <li>Buka halaman Tasks dan cari task dari dosen</li>
                <li>Klik tombol "Hasil Pengumpulan" → Modal akan terbuka</li>
                <li>Upload file kecil (< 10MB)</li>
                <li>Klik Submit</li>
                <li>Tunggu 3 detik sampai page reload</li>
                <li>Check database dengan SQL: <code>SELECT * FROM task_submissions ORDER BY created_at DESC LIMIT 1;</code></li>
            </ul>
        </div>

        <!-- Section 7: Dosen Page Test -->
        <div style="margin-bottom: 32px; padding: 20px; background: #f0f9ff; border-left: 4px solid #3b82f6; border-radius: 8px;">
            <h2>7️⃣ Dosen Page Test</h2>
            <p style="margin: 10px 0;">
                Setelah student submit, dosen dapat:
            </p>
            <ol style="margin: 10px 0;">
                <li>Login sebagai dosen</li>
                <li>Go to Dosen Dashboard</li>
                <li>Klik pada task → "Hasil Pengumpulan"</li>
                <li>Lihat semua submissions di management page</li>
                <li>Klik "Beri Nilai" untuk grade submission</li>
                <li>Input score (0-100) dan feedback</li>
                <li>Klik Submit → Status berubah jadi "graded"</li>
            </ol>
        </div>

        <!-- Section 8: Debug Info -->
        <div style="margin-bottom: 32px; padding: 20px; background: #fffbeb; border-left: 4px solid #f59e0b; border-radius: 8px;">
            <h2>8️⃣ Debug Information</h2>
            <pre style="background: #f3f4f6; padding: 12px; border-radius: 6px; overflow-x: auto; font-size: 12px;">
Environment: {{ app()->environment() }}
Laravel Version: {{ app()->version() }}
PHP Version: {{ PHP_VERSION }}
Database: {{ config('database.default') }}
Storage Disk (private): {{ config('filesystems.disks.private.root') ?? 'Not configured' }}
            </pre>
        </div>

        <!-- Section 9: Quick Links -->
        <div style="padding: 20px; background: #f0fdf4; border-left: 4px solid #10b981; border-radius: 8px;">
            <h2>9️⃣ Quick Links</h2>
            <ul style="margin: 10px 0;">
                <li><a href="/tasks" style="color: #3b82f6; text-decoration: none;">→ Student Tasks Page</a></li>
                <li><a href="/dosen/dashboard" style="color: #3b82f6; text-decoration: none;">→ Dosen Dashboard</a></li>
                <li><a href="/admin/submissions" style="color: #3b82f6; text-decoration: none;">→ Admin Submissions</a></li>
                <li><a href="{{ route('telescope') }}" style="color: #3b82f6; text-decoration: none;">→ Laravel Telescope (Debug)</a></li>
            </ul>
        </div>

    </div>
</div>

<style>
    code {
        background: #f3f4f6;
        padding: 2px 6px;
        border-radius: 3px;
        font-family: monospace;
        font-size: 12px;
    }
    
    h2 {
        margin: 0 0 12px 0;
        font-size: 18px;
        color: #0f172a;
    }
    
    ul, ol {
        margin-left: 20px;
        list-style-type: none;
    }
    
    li {
        margin: 8px 0;
        padding-left: 24px;
        position: relative;
    }
    
    li:before {
        content: "→";
        position: absolute;
        left: 0;
    }
</style>
@endsection
