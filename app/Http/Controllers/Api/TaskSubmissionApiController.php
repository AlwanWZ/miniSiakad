<?php

namespace App\Http\Controllers\Api;

use App\Models\DosenTask;
use App\Models\TaskSubmission;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TaskSubmissionApiController extends Controller
{
    /**
     * Student submit tugas
     * POST /api/tasks/{id}/submit
     * 
     * Logika:
     * 1. Validasi authentication & role (student)
     * 2. Cek duplicate submission
     * 3. Upload file ke private storage
     * 4. Create submission record
     * 5. Detect late submission berdasarkan deadline
     * 6. Return response dengan detail submission
     */
    public function submit(Request $request, $id)
    {
        try {
            \Log::info('=== SUBMIT ENDPOINT HIT ===', [
                'method' => $request->method(),
                'path' => $request->path(),
                'auth_user' => Auth::user(),
                'session_id' => session()->getId(),
                'timestamp' => now()
            ]);
            
            // Get the DosenTask
            $dosenTask = DosenTask::find($id);
            
            if (!$dosenTask) {
                \Log::error('DosenTask not found', [
                    'task_id' => $id,
                    'timestamp' => now()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Tugas tidak ditemukan. ID: ' . $id
                ], 404);
            }
            
            $user = Auth::user();
            
            if (!$user) {
                \Log::error('User not authenticated', [
                    'headers' => $request->headers->all(),
                    'cookies' => $request->cookies->all(),
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated - debug info logged'
                ], 401);
            }
            
            // Debug logging
            \Log::info('Task submit attempt', [
                'user_id' => $user->id,
                'task_id' => $dosenTask->id,
                'timestamp' => now()
            ]);

            // Validasi input
            $validated = $request->validate([
                'file' => 'required|file|max:10240', // 10MB
                'notes' => 'nullable|string|max:2000',
            ]);

            // Cek apakah sudah submit sebelumnya
            $existingSubmission = TaskSubmission::where('dosen_task_id', $dosenTask->id)
                ->where('student_id', $user->id)
                ->first();

            if ($existingSubmission) {
                \Log::info('Duplicate submission attempt', [
                    'user_id' => $user->id,
                    'task_id' => $dosenTask->id
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah mengumpulkan tugas ini sebelumnya'
                ], 422);
            }

            // Verify task exists and is active
            if (!$dosenTask || !$dosenTask->exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tugas tidak ditemukan'
                ], 404);
            }

            // Check deadline
            $submittedAt = now();
            $isLate = $submittedAt > $dosenTask->deadline;
            
            \Log::info('Deadline check', [
                'deadline' => $dosenTask->deadline,
                'submitted_at' => $submittedAt,
                'is_late' => $isLate
            ]);

            // Upload file
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $uniqueFileName = auth()->id() . '_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Ensure directory exists BEFORE storing file
            $directory = "task-submissions/{$dosenTask->id}";
            try {
                Storage::disk('local')->makeDirectory($directory);
                \Log::info('Directory created/verified', ['directory' => $directory]);
            } catch (\Exception $e) {
                \Log::error('Failed to create directory', [
                    'directory' => $directory,
                    'error' => $e->getMessage()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membuat folder penyimpanan: ' . $e->getMessage()
                ], 500);
            }

            // Store file
            $filePath = $file->storeAs($directory, $uniqueFileName, 'local');

            if (!$filePath) {
                \Log::error('File storeAs returned null', [
                    'directory' => $directory,
                    'filename' => $uniqueFileName
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal upload file - disk error'
                ], 500);
            }

            // Verify file actually exists in storage
            if (!Storage::disk('local')->exists($filePath)) {
                \Log::error('File not found after storage', ['path' => $filePath]);
                return response()->json([
                    'success' => false,
                    'message' => 'File tersimpan tapi tidak terverifikasi - cek storage'
                ], 500);
            }

            \Log::info('File successfully stored', [
                'path' => $filePath,
                'size' => Storage::disk('local')->size($filePath),
                'exists' => Storage::disk('local')->exists($filePath)
            ]);

            // Create submission dengan transaction safety dan ERROR CHECKING
            try {
                $submission = TaskSubmission::create([
                    'dosen_task_id' => $dosenTask->id,
                    'student_id' => $user->id,
                    'file_path' => $filePath,
                    'file_name' => $fileName,
                    'submission_text' => $validated['notes'] ?? null,
                    'status' => $isLate ? 'late' : 'submitted',
                    'submitted_at' => $submittedAt,
                ]);
            } catch (\Exception $e) {
                \Log::error('Failed to create submission record', [
                    'error' => $e->getMessage(),
                    'user_id' => $user->id,
                    'task_id' => $dosenTask->id
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menyimpan data ke database: ' . $e->getMessage()
                ], 500);
            }

            // Verifikasi submission berhasil dibuat
            if (!$submission || !$submission->id) {
                \Log::error('Submission created but ID not found');
                return response()->json([
                    'success' => false,
                    'message' => 'Submission berhasil disimpan tapi ID tidak ditemukan'
                ], 500);
            }

            // Reload untuk memastikan data terbaru dari database
            $submission = $submission->fresh()->load('student');

            // Verifikasi submission di database
            $dbCheck = TaskSubmission::find($submission->id);
            if (!$dbCheck) {
                \Log::error('Submission not found in database after creation', [
                    'submission_id' => $submission->id
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak tersimpan di database - silakan coba lagi'
                ], 500);
            }

            \Log::info('Task submission success - VERIFIED IN DATABASE', [
                'submission_id' => $submission->id,
                'file_path' => $submission->file_path,
                'db_verified' => true,
                'user_id' => $user->id,
                'task_id' => $dosenTask->id,
                'status' => $submission->status,
                'file_name' => $submission->file_name
            ]);

            return response()->json([
                'success' => true,
                'message' => $isLate ? 'Tugas dikumpulkan (Terlambat)' : 'Tugas berhasil dikumpulkan',
                'data' => [
                    'id' => $submission->id,
                    'dosen_task_id' => $submission->dosen_task_id,
                    'student_id' => $submission->student_id,
                    'file_name' => $submission->file_name,
                    'status' => $submission->status,
                    'submitted_at' => $submission->submitted_at->format('Y-m-d H:i:s'),
                    'is_late' => $isLate,
                    'student_name' => $submission->student->name,
                ]
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::warning('Validation error on task submit', ['errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal: ' . implode(', ', collect($e->errors())->flatten()->toArray()),
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Task submission error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get submissions untuk dosen
     * GET /api/dosen/tasks/{dosenTask}/submissions
     */
    public function listForDosen(DosenTask $dosenTask)
    {
        try {
            $user = Auth::user();

            // Cek authorization - hanya dosen pembuat task
            if ($dosenTask->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }

            // Get all submissions
            $submissions = $dosenTask->submissions()
                ->with('student')
                ->orderBy('submitted_at', 'desc')
                ->get()
                ->map(function ($submission) use ($dosenTask) {
                    return [
                        'id' => $submission->id,
                        'student_id' => $submission->student_id,
                        'student_name' => $submission->student->name ?? 'Unknown',
                        'nim' => $submission->student->nim ?? 'N/A',
                        'file_name' => $submission->file_name,
                        'score' => $submission->score,
                        'feedback' => $submission->feedback,
                        'status' => $submission->status,
                        'submitted_at' => $submission->submitted_at?->format('Y-m-d H:i:s'),
                        'is_late' => $submission->submitted_at > $dosenTask->deadline,
                        'has_file' => !is_null($submission->file_path),
                    ];
                });

            // Calculate statistics
            $stats = [
                'total' => $submissions->count(),
                'graded' => $submissions->whereNotNull('score')->count(),
                'pending' => $submissions->where('score', null)->count(),
                'average_score' => $submissions->whereNotNull('score')->avg('score') ?? 0,
            ];

            return response()->json([
                'success' => true,
                'task' => [
                    'id' => $dosenTask->id,
                    'title' => $dosenTask->title,
                    'deadline' => $dosenTask->deadline->format('Y-m-d H:i:s'),
                ],
                'submissions' => $submissions,
                'stats' => $stats,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Dosen beri nilai
     * POST /api/submissions/{submission}/grade
     */
    public function grade(Request $request, TaskSubmission $submission)
    {
        try {
            $user = Auth::user();

            // Cek authorization
            if ($submission->task->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }

            // Validasi
            $validated = $request->validate([
                'score' => 'required|numeric|min:0|max:100',
                'feedback' => 'nullable|string|max:2000',
            ]);

            // Update submission
            $submission->update([
                'score' => $validated['score'],
                'feedback' => $validated['feedback'] ?? null,
                'status' => 'graded',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Nilai berhasil disimpan',
                'data' => $submission->fresh(),
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download file submission
     * GET /api/submissions/{submission}/download
     */
    public function downloadFile(TaskSubmission $submission)
    {
        try {
            $user = Auth::user();

            // Cek authorization - dosen atau student sendiri
            if ($submission->task->user_id !== $user->id && $submission->student_id !== $user->id) {
                \Log::warning('Unauthorized download attempt', [
                    'user_id' => $user->id,
                    'submission_id' => $submission->id,
                    'task_owner' => $submission->task->user_id,
                    'submission_owner' => $submission->student_id
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }

            // Verify file path is set
            if (!$submission->file_path) {
                \Log::warning('Download attempt but no file_path', ['submission_id' => $submission->id]);
                return response()->json([
                    'success' => false,
                    'message' => 'File tidak ada di record'
                ], 404);
            }

            // Verify file exists in storage
            if (!Storage::disk('local')->exists($submission->file_path)) {
                \Log::error('File not found in storage', [
                    'submission_id' => $submission->id,
                    'expected_path' => $submission->file_path
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'File tidak tersedia - file mungkin telah dihapus'
                ], 404);
            }

            // Get file
            $file = Storage::disk('local')->get($submission->file_path);
            
            \Log::info('File downloaded', [
                'submission_id' => $submission->id,
                'file_name' => $submission->file_name,
                'file_size' => strlen($file),
                'downloaded_by' => $user->id
            ]);

            return response($file, 200)
                ->header('Content-Type', 'application/octet-stream')
                ->header('Content-Disposition', 'attachment; filename="' . $submission->file_name . '"');

        } catch (\Exception $e) {
            \Log::error('Download file error', [
                'submission_id' => $submission->id,
                'error' => $e->getMessage()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete submission
     * DELETE /api/submissions/{submission}
     */
    public function delete(TaskSubmission $submission)
    {
        try {
            $user = Auth::user();

            // Cek authorization
            if ($submission->task->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }

            // Delete file jika ada
            if ($submission->file_path && Storage::disk('local')->exists($submission->file_path)) {
                Storage::disk('local')->delete($submission->file_path);
            }

            $submission->delete();

            return response()->json([
                'success' => true,
                'message' => 'Submission berhasil dihapus',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Public endpoint for task submission
     * Removed - functionality moved directly to submit() method
     */
}
