<?php

namespace App\Http\Controllers;

use App\Models\MarkedDate;
use Illuminate\Http\Request;

class MarkedDateController extends Controller
{
    // Store marked date via web form
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|regex:/^#[0-9A-F]{6}$/i',
            'type' => 'required|in:task_deadline,schedule_important,personal,announcement',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['color'] = $validated['color'] ?? '#3b82f6';

        $markedDate = MarkedDate::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Penanda berhasil disimpan',
            'data' => $markedDate
        ], 201);
    }

    // Get marked dates for current month
    public function getByMonth($year, $month)
    {
        $markedDates = auth()->user()->markedDates()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $markedDates
        ]);
    }

    // Get all marked dates
    public function index()
    {
        $markedDates = auth()->user()->markedDates()
            ->orderBy('date')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $markedDates
        ]);
    }

    // Delete marked date
    public function destroy($id)
    {
        $markedDate = MarkedDate::findOrFail($id);
        
        // Check if user owns this marked date
        if ($markedDate->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $markedDate->delete();

        return response()->json([
            'success' => true,
            'message' => 'Penanda berhasil dihapus'
        ]);
    }
}
