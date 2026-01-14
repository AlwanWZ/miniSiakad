<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personalTasks = auth()->user()->tasks()->latest()->get() ?? collect();
        $dosenTasks = auth()->user()->assignedDosenTasks() ?? collect();

        return view('tasks', [
            'personalTasks' => $personalTasks,
            'dosenTasks' => $dosenTasks,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'course' => 'required|string|max:255',
                'level' => 'required|in:easy,medium,hard',
                'due_date' => 'required|date',
                'progress' => 'nullable|integer|between:0,100',
                'status' => 'nullable|in:pending,completed,submitted',
                'task_type' => 'nullable|string',
            ]);

            $task = auth()->user()->tasks()->create([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'course' => $validated['course'],
                'level' => $validated['level'],
                'due_date' => $validated['due_date'],
                'progress' => $validated['progress'] ?? 0,
                'status' => $validated['status'] ?? 'pending',
                'created_by' => auth()->id(),
                'task_type' => $validated['task_type'] ?? 'user_created',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tugas berhasil dibuat',
                'data' => $task,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        $this->authorize('view', $task);

        return response()->json($task);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            // Find the task
            $task = Task::find($id);
            
            // Check if task exists
            if (!$task) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tugas tidak ditemukan',
                ], 404);
            }
            
            // Check authorization
            if ($task->user_id != auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk mengubah tugas ini',
                ], 403);
            }

            $validated = $request->validate([
                'title' => 'sometimes|string|max:255',
                'description' => 'sometimes|string',
                'course' => 'sometimes|string|max:255',
                'level' => 'sometimes|in:easy,medium,hard',
                'due_date' => 'sometimes|date',
                'progress' => 'sometimes|integer|between:0,100',
                'status' => 'sometimes|in:pending,completed,submitted',
            ]);

            $task->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Tugas berhasil diupdate',
                'data' => $task,
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Tugas tidak ditemukan',
            ], 404);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk mengubah tugas ini',
            ], 403);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Find the task
            $task = Task::find($id);
            
            // Check if task exists
            if (!$task) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tugas tidak ditemukan',
                ], 404);
            }
            
            // Check authorization
            if ($task->user_id != auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk menghapus tugas ini',
                ], 403);
            }

            $task->delete();

            return response()->json([
                'success' => true,
                'message' => 'Tugas berhasil dihapus',
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Tugas tidak ditemukan',
            ], 404);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk menghapus tugas ini',
            ], 403);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Submit task to lecturer (file upload)
     */
    public function submitTask(Request $request)
    {
        try {
            $validated = $request->validate([
                'task_id' => 'nullable|integer',
                'dosen_task_id' => 'required|integer|exists:dosen_tasks,id',
                'student_id' => 'required|integer|exists:users,id',
                'file' => 'required|file|max:10240',
                'notes' => 'nullable|string|max:1000',
            ]);

            // Verify student is authenticated
            if ($validated['student_id'] != auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            $dosenTask = \App\Models\DosenTask::findOrFail($validated['dosen_task_id']);

            // Check if already submitted
            $existingSubmission = \App\Models\TaskSubmission::where('dosen_task_id', $dosenTask->id)
                ->where('student_id', auth()->id())
                ->first();

            // Store file
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $filename = auth()->id() . '_task_' . $dosenTask->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('task-submissions', $filename, 'private');

                // Create or update submission record
                $submission = $existingSubmission ?? new \App\Models\TaskSubmission();
                $submission->fill([
                    'dosen_task_id' => $dosenTask->id,
                    'student_id' => auth()->id(),
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'submission_text' => $validated['notes'] ?? null,
                    'notes' => $validated['notes'] ?? null,
                    'submitted_at' => now(),
                    'status' => 'submitted',
                ]);
                $submission->save();

                return response()->json([
                    'success' => true,
                    'message' => 'Tugas berhasil disubmit ke dosen',
                    'data' => $submission,
                ], 201);
            }

            return response()->json([
                'success' => false,
                'message' => 'File tidak ditemukan',
            ], 400);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }
}
