<?php

namespace App\Http\Controllers\Api;

use App\Models\MarkedDate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MarkedDateController extends Controller
{
    // Get all marked dates for authenticated user
    public function index()
    {
        $markedDates = auth()->user()->markedDates()
            ->orderBy('date')
            ->get();
        return response()->json([
            'success' => true,
            'data' => $markedDates,
            'count' => $markedDates->count()
        ]);
    }

    // Get marked dates by month
    public function getByMonth($year, $month)
    {
        $markedDates = auth()->user()->markedDates()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date')
            ->get();

        return response()->json([
            'success' => true,
            'year' => $year,
            'month' => $month,
            'data' => $markedDates,
            'count' => $markedDates->count()
        ]);
    }

    // Get marked date by ID
    public function show($id)
    {
        $markedDate = MarkedDate::find($id);
        
        if (!$markedDate || $markedDate->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Marked date not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $markedDate
        ]);
    }

    // Create new marked date
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|regex:/^#[0-9A-F]{6}$/i',
            'type' => 'required|in:task_deadline,schedule_important,personal,announcement',
            'related_model_type' => 'nullable|string',
            'related_model_id' => 'nullable|integer',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['color'] = $validated['color'] ?? '#3b82f6';

        $markedDate = MarkedDate::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Marked date created successfully',
            'data' => $markedDate
        ], 201);
    }

    // Update marked date
    public function update(Request $request, $id)
    {
        $markedDate = MarkedDate::find($id);
        
        if (!$markedDate || $markedDate->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Marked date not found'
            ], 404);
        }

        $validated = $request->validate([
            'date' => 'sometimes|date',
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|regex:/^#[0-9A-F]{6}$/i',
            'type' => 'sometimes|in:task_deadline,schedule_important,personal,announcement',
        ]);

        $markedDate->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Marked date updated successfully',
            'data' => $markedDate
        ]);
    }

    // Delete marked date
    public function destroy($id)
    {
        $markedDate = MarkedDate::find($id);
        
        if (!$markedDate || $markedDate->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Marked date not found'
            ], 404);
        }

        $markedDate->delete();

        return response()->json([
            'success' => true,
            'message' => 'Marked date deleted successfully'
        ]);
    }

    // Get marked dates by type
    public function getByType($type)
    {
        $markedDates = auth()->user()->markedDates()
            ->where('type', $type)
            ->orderBy('date')
            ->get();

        return response()->json([
            'success' => true,
            'type' => $type,
            'data' => $markedDates,
            'count' => $markedDates->count()
        ]);
    }

    // Get upcoming marked dates (next 7 days)
    public function getUpcoming()
    {
        $markedDates = auth()->user()->markedDates()
            ->whereBetween('date', [now()->toDateString(), now()->addDays(7)->toDateString()])
            ->orderBy('date')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $markedDates,
            'count' => $markedDates->count()
        ]);
    }

    // Get marked dates between dates
    public function getBetween(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $markedDates = auth()->user()->markedDates()
            ->whereBetween('date', [$validated['start_date'], $validated['end_date']])
            ->orderBy('date')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $markedDates,
            'count' => $markedDates->count()
        ]);
    }
}
