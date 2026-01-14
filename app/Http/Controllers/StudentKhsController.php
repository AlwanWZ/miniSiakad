<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\KhsService;

class StudentKhsController extends Controller
{
    protected $khsService;

    public function __construct()
    {
        $this->khsService = new KhsService();
    }
    /**
     * Display the KHS page for the authenticated student
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $currentSemester = $user->getCurrentSemester();
        $selectedSemester = $request->get('semester', $currentSemester);

        // Get all KHS records grouped by semester for navigation
        $allKhs = $user->studentKhs()
            ->with(['lecturer'])
            ->orderBy('semester')
            ->orderBy('course_code')
            ->get()
            ->groupBy('semester');

        // Get KHS for selected semester
        $khsList = $user->getKhsBySemester($selectedSemester);

        // Calculate statistics
        $statistics = [
            'cumulative_gpa' => $user->calculateCumulativeGPA(),
            'total_credits_completed' => $user->getTotalCreditsCompleted(),
            'current_semester' => $currentSemester,
        ];

        // Get available semesters - convert to numeric array for JavaScript
        $availableSemesters = array_values($allKhs->keys()->sort()->reverse()->toArray());

        return view('student.khs', compact('khsList', 'statistics', 'availableSemesters', 'selectedSemester', 'currentSemester'));
    }

    /**
     * Get KHS summary for a specific semester
     */
    public function getSemesterSummary($semester)
    {
        $user = auth()->user();
        $data = $this->khsService->getKhsBySemester($user->id, $semester);
        
        // Add cumulative GPA to response
        $data['cumulative_gpa'] = $user->calculateCumulativeGPA();
        
        return response()->json($data);
    }

    /**
     * Export KHS to PDF (future implementation)
     */
    public function exportPdf()
    {
        // TODO: Implement PDF export using Laravel PDF
        return redirect()->back()->with('info', 'PDF export coming soon');
    }
}
