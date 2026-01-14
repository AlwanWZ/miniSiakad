<?php

namespace App\Http\Controllers;

use App\Models\DosenTask;
use App\Models\TaskSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TaskSubmissionController extends Controller
{
    /**
     * Submit task dari student
     */
    public function store(Request $request, DosenTask $dosenTask)
    {
        $user = Auth::user();
        
        // Validasi
        $request->validate([
            'submission_text' => 'required_without:file|string|max:5000',
            'file' => 'nullable|file|max:10240', // 10MB max
        ]);

        // Cek apakah student sudah submit sebelumnya
        $existingSubmission = $dosenTask->getStudentSubmission($user->id);
        if ($existingSubmission) {
            return response()->json(['error' => 'Anda sudah mengumpulkan tugas ini'], 422);
        }

        // Cek deadline
        $isLate = now() > $dosenTask->deadline;

        $filePath = null;
        $fileName = null;

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $filePath = $file->store('submissions/' . $dosenTask->id, 'private');
        }

        // Create submission
        $submission = TaskSubmission::create([
            'dosen_task_id' => $dosenTask->id,
            'student_id' => $user->id,
            'submission_text' => $request->input('submission_text'),
            'file_path' => $filePath,
            'file_name' => $fileName,
            'status' => $isLate ? 'late' : 'submitted',
            'submitted_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => $isLate ? 'Tugas dikumpulkan (TERLAMBAT)' : 'Tugas berhasil dikumpulkan',
            'submission' => $submission,
        ]);
    }

    /**
     * Get submission detail untuk student
     */
    public function show(DosenTask $dosenTask)
    {
        $submission = $dosenTask->getStudentSubmission(Auth::id());

        if (!$submission) {
            return response()->json(['error' => 'Submission tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'submission' => $submission,
            'has_feedback' => !is_null($submission->feedback),
        ]);
    }

    /**
     * Get submission untuk dosen - list semua pengumpul
     */
    public function listForDosen(DosenTask $dosenTask)
    {
        // Cek apakah user adalah dosen yang buat task
        if ($dosenTask->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $submissions = $dosenTask->submissions()
            ->with('student')
            ->orderBy('submitted_at', 'desc')
            ->get()
            ->map(function ($submission) {
                return [
                    'id' => $submission->id,
                    'student_id' => $submission->student_id,
                    'student_name' => $submission->student->name,
                    'nim' => $submission->student->nim ?? 'N/A',
                    'submission_text' => $submission->submission_text,
                    'file_name' => $submission->file_name,
                    'score' => $submission->score,
                    'feedback' => $submission->feedback,
                    'status' => $submission->status,
                    'submitted_at' => $submission->submitted_at->format('d M Y H:i'),
                    'is_late' => $submission->isLate(),
                    'has_file' => !is_null($submission->file_path),
                ];
            });

        return response()->json([
            'success' => true,
            'task' => $dosenTask->only(['id', 'title', 'deadline']),
            'submissions' => $submissions,
            'stats' => [
                'total' => $dosenTask->getTotalSubmissions(),
                'graded' => $dosenTask->getGradedCount(),
                'pending' => $dosenTask->getPendingCount(),
                'average_score' => $dosenTask->getAverageScore(),
            ],
        ]);
    }

    /**
     * Dosen beri nilai dan feedback
     */
    public function grade(Request $request, TaskSubmission $submission)
    {
        // Cek authorization
        if ($submission->task->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Validasi
        $request->validate([
            'score' => 'required|numeric|min:0|max:100',
            'feedback' => 'nullable|string|max:2000',
        ]);

        // Update submission
        $submission->update([
            'score' => $request->input('score'),
            'feedback' => $request->input('feedback'),
            'status' => 'graded',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Nilai dan feedback berhasil disimpan',
            'submission' => $submission,
        ]);
    }

    /**
     * Show submission detail page untuk student
     */
    public function showDetail(TaskSubmission $submission)
    {
        // Cek authorization - student sendiri
        if ($submission->student_id !== Auth::id()) {
            return redirect('/tasks')->with('error', 'Unauthorized');
        }

        // Load relationship data - ensure task dan relationsnya loaded
        $submission->load(['task' => function ($query) {
            $query->with('course', 'dosen');
        }, 'student']);

        return view('submission-detail', ['submission' => $submission]);
    }

    /**
     * Download file submission
     */
    public function downloadFile(TaskSubmission $submission)
    {
        // Cek authorization - dosen atau student sendiri
        if ($submission->task->user_id !== Auth::id() && $submission->student_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if (!$submission->file_path) {
            return response()->json(['error' => 'File tidak tersedia'], 404);
        }

        return Storage::disk('private')->download($submission->file_path, $submission->file_name);
    }

    /**
     * Dosen delete submission (soft delete via update)
     */
    public function delete(TaskSubmission $submission)
    {
        // Cek authorization
        if ($submission->task->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $submission->delete();

        return response()->json([
            'success' => true,
            'message' => 'Submission berhasil dihapus',
        ]);
    }
}
