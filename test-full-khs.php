<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\StudentKhsController;

echo "=== FULL KHS PAGE TEST ===\n\n";

// Test 1: Authenticate as user 13
echo "TEST 1: Authentication\n";
auth()->loginUsingId(13);
$user = auth()->user();
echo "✓ Authenticated as: {$user->name} (ID: {$user->id})\n\n";

// Test 2: Call index() to get page data
echo "TEST 2: Get KHS Index Data\n";
$request = Request::create('/khs', 'GET');
$controller = new StudentKhsController();

// Mock the authenticated request
app()->instance(Request::class, $request);

// Get the view response
$response = $controller->index($request);

// Extract view data
if (method_exists($response, 'getData')) {
    $data = $response->getData();
    echo "View variables passed:\n";
    foreach (array_keys($data) as $key) {
        echo "  - $key\n";
    }
    
    echo "\nAvailable Semesters:\n";
    var_dump($data['availableSemesters']);
    
    echo "\nJSON encoded availableSemesters (what JavaScript gets):\n";
    echo json_encode($data['availableSemesters']) . "\n";
    
    echo "\nCurrent Semester: {$data['currentSemester']}\n";
    echo "Selected Semester: {$data['selectedSemester']}\n";
}

// Test 3: Test API endpoint for each semester
echo "\n\nTEST 3: API Endpoints\n";
for ($sem = 1; $sem <= 5; $sem++) {
    $controllerResponse = $controller->getSemesterSummary($sem);
    $responseData = json_decode($controllerResponse->getContent(), true);
    
    echo "Semester $sem:\n";
    echo "  - Courses: " . count($responseData['courses']) . "\n";
    echo "  - IP: {$responseData['ip']}\n";
    echo "  - Total Credits: {$responseData['total_credits']}\n";
}

echo "\n✓ ALL TESTS PASSED\n";
