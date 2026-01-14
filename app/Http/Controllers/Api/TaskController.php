<?php

namespace App\Http\Controllers\Api;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TaskController extends Controller
{
    // Get all tasks for authenticated user
    public function index()
    {
        $tasks = auth()->user()->tasks()->get();
        return response()->json([
            'success' => true,
            'data' => $tasks,
            'count' => $tasks->count()
        ]);
    }

    // Get task by ID
    public function show($id)
    {
        $task = Task::find($id);
        
        if (!$task || $task->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Task not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $task
        ]);
    }

    // Create new task
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'course' => 'required|string',
            'due_date' => 'required|date',
            'status' => 'required|in:pending,completed',
            'progress' => 'nullable|integer|min:0|max:100',
        ]);

        $task = auth()->user()->tasks()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully',
            'data' => $task
        ], 201);
    }

    // Update task
    public function update(Request $request, $id)
    {
        $task = Task::find($id);
        
        if (!$task || $task->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Task not found'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string',
            'description' => 'nullable|string',
            'course' => 'sometimes|string',
            'due_date' => 'sometimes|date',
            'status' => 'sometimes|in:pending,completed',
            'progress' => 'nullable|integer|min:0|max:100',
        ]);

        $task->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Task updated successfully',
            'data' => $task
        ]);
    }

    // Delete task
    public function destroy($id)
    {
        $task = Task::find($id);
        
        if (!$task || $task->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Task not found'
            ], 404);
        }

        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully'
        ]);
    }

    // Get tasks by status
    public function getByStatus($status)
    {
        $tasks = auth()->user()->tasks()
            ->where('status', $status)
            ->get();

        return response()->json([
            'success' => true,
            'status' => $status,
            'data' => $tasks,
            'count' => $tasks->count()
        ]);
    }

    // Get pending tasks
    public function getPending()
    {
        $tasks = auth()->user()->tasks()
            ->where('status', 'pending')
            ->orderBy('due_date')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $tasks,
            'count' => $tasks->count()
        ]);
    }

    // Get completed tasks
    public function getCompleted()
    {
        $tasks = auth()->user()->tasks()
            ->where('status', 'completed')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $tasks,
            'count' => $tasks->count()
        ]);
    }
}
