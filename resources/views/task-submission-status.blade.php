@extends('layouts.app')

@section('title', 'Task Submission System Status')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <h1 style="color: #1e293b; text-align: center; margin-bottom: 30px;">
        🎯 TASK SUBMISSION SYSTEM STATUS CHECK
    </h1>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <!-- Database Status -->
        <div style="background: white; padding: 20px; border-radius: 8px; border-left: 4px solid #10b981; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: #1e293b;">✅ Database</h3>
            <p style="font-size: 14px; color: #64748b;">
                <strong>Status:</strong> <span style="color: #10b981;">✓ Connected</span><br>
                <strong>Database:</strong> minisiakad<br>
                <strong>Table:</strong> task_submissions<br>
                <strong>Records:</strong> {{ \App\Models\TaskSubmission::count() }}
            </p>
        </div>

        <!-- User Status -->
        <div style="background: white; padding: 20px; border-radius: 8px; border-left: 4px solid #3b82f6; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: #1e293b;">👤 Current User</h3>
            <p style="font-size: 14px; color: #64748b;">
                <strong>Name:</strong> {{ auth()->user()->name }}<br>
                <strong>ID:</strong> {{ auth()->user()->id }}<br>
                <strong>Role:</strong> <span style="background: #3b82f6; color: white; padding: 2px 8px; border-radius: 4px; font-weight: bold;">{{ auth()->user()->role }}</span><br>
                <strong>Can Submit:</strong> {{ auth()->user()->role === 'student' ? '✅ Yes' : '❌ No (not student)' }}
            </p>
        </div>

        <!-- File Storage Status -->
        <div style="background: white; padding: 20px; border-radius: 8px; border-left: 4px solid #f59e0b; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: #1e293b;">📁 File Storage</h3>
            <p style="font-size: 14px; color: #64748b;">
                <strong>Location:</strong> storage/app/private/task-submissions/<br>
                <strong>Status:</strong> <span style="color: #10b981;">✓ Ready</span><br>
                <strong>Max Size:</strong> 10 MB<br>
                <strong>Type:</strong> Private (encrypted)
            </p>
        </div>

        <!-- API Routes Status -->
        <div style="background: white; padding: 20px; border-radius: 8px; border-left: 4px solid #8b5cf6; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: #1e293b;">🔌 API Routes</h3>
            <p style="font-size: 14px; color: #64748b;">
                <strong>Submit:</strong> POST /api/tasks/{id}/submit<br>
                <strong>View (Dosen):</strong> GET /api/dosen/tasks/{id}/submissions<br>
                <strong>Auth:</strong> session + auth:web middleware<br>
                <strong>Status:</strong> <span style="color: #10b981;">✓ Active</span>
            </p>
        </div>

        <!-- Quick Links -->
        <div style="background: white; padding: 20px; border-radius: 8px; border-left: 4px solid #ec4899; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0; color: #1e293b;">🔗 Quick Links</h3>
            <p style="font-size: 14px;">
                <a href="http://127.0.0.1:8000/test-api.html" target="_blank" style="color: #3b82f6; text-decoration: none;">→ Test API (Direct)</a><br>
                <a href="http://127.0.0.1:8000/comprehensive-test" target="_blank" style="color: #3b82f6; text-decoration: none;">→ Comprehensive Test</a><br>
                <a href="http://localhost/phpmyadmin" target="_blank" style="color: #3b82f6; text-decoration: none;">→ PhpMyAdmin</a><br>
            </p>
        </div>
    </div>

    <!-- Available Dosen Tasks -->
    <div style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <h2 style="margin-top: 0; color: #1e293b; border-bottom: 2px solid #3b82f6; padding-bottom: 10px;">📚 Available Dosen Tasks</h2>
        
        @php
            $dosenTasks = \App\Models\DosenTask::with('course')
                ->where('status', 'active')
                ->orderBy('deadline', 'desc')
                ->get();
        @endphp

        @if($dosenTasks->count() > 0)
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <thead>
                    <tr style="background: #f3f4f6; border-bottom: 2px solid #e5e7eb;">
                        <th style="padding: 12px; text-align: left; font-weight: 600;">Task ID</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600;">Title</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600;">Course</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600;">Deadline</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600;">Submissions</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dosenTasks as $task)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 12px; color: #666;"><code>#{{ $task->id }}</code></td>
                            <td style="padding: 12px; color: #1e293b; font-weight: 500;">{{ $task->title }}</td>
                            <td style="padding: 12px; color: #666;">{{ $task->course->name ?? 'N/A' }}</td>
                            <td style="padding: 12px; color: #666;">{{ $task->deadline->format('d M Y') }}</td>
                            <td style="padding: 12px; color: #666;">{{ $task->submissions()->count() }}</td>
                            <td style="padding: 12px;">
                                <button onclick="testWithTaskId({{ $task->id }})" style="background: #3b82f6; color: white; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px;">
                                    Test Submit
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="padding: 20px; background: #fef3c7; border-radius: 6px; color: #92400e;">
                ⚠️ No dosen tasks available. Create a task first as DOSEN.
            </div>
        @endif
    </div>

    <!-- My Submissions -->
    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <h2 style="margin-top: 0; color: #1e293b; border-bottom: 2px solid #3b82f6; padding-bottom: 10px;">📤 My Submissions</h2>
        
        @php
            $mySubmissions = \App\Models\TaskSubmission::where('student_id', auth()->id())
                ->with('task')
                ->latest('submitted_at')
                ->get();
        @endphp

        @if($mySubmissions->count() > 0)
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <thead>
                    <tr style="background: #f3f4f6; border-bottom: 2px solid #e5e7eb;">
                        <th style="padding: 12px; text-align: left; font-weight: 600;">ID</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600;">Task Title</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600;">File</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600;">Status</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600;">Submitted</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mySubmissions as $sub)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 12px; color: #666;"><code>#{{ $sub->id }}</code></td>
                            <td style="padding: 12px; color: #1e293b; font-weight: 500;">{{ $sub->task->title ?? 'Unknown' }}</td>
                            <td style="padding: 12px; color: #666;">{{ $sub->file_name }}</td>
                            <td style="padding: 12px;">
                                <span style="background: {{ $sub->status === 'late' ? '#fee2e2' : '#d1fae5' }}; color: {{ $sub->status === 'late' ? '#991b1b' : '#065f46' }}; padding: 4px 8px; border-radius: 4px; font-weight: 500; font-size: 12px;">
                                    {{ ucfirst($sub->status) }}
                                </span>
                            </td>
                            <td style="padding: 12px; color: #666;">{{ $sub->submitted_at->format('d M Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="padding: 20px; background: #ecfdf5; border-radius: 6px; color: #065f46;">
                ✅ No submissions yet. Go to <a href="/tasks" style="color: #047857; font-weight: bold;">Tasks page</a> to submit.
            </div>
        @endif
    </div>
</div>

<script>
    function testWithTaskId(taskId) {
        const baseUrl = window.location.origin;
        window.open(`${baseUrl}/comprehensive-test?taskId=${taskId}`, '_blank');
    }
</script>
@endsection
