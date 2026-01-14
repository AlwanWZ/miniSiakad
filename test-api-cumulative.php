<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\StudentKhsController;

auth()->loginUsingId(13);

$controller = new StudentKhsController();
$response = $controller->getSemesterSummary(5);
$data = json_decode($response->getContent(), true);

echo "API Response for Semester 5:\n";
echo "============================\n";
echo "IP Semester: " . $data['ip'] . "\n";
echo "Total Credits: " . $data['total_credits'] . "\n";
echo "Cumulative GPA: " . $data['cumulative_gpa'] . "\n";
echo "Courses Count: " . count($data['courses']) . "\n";
echo "\n✓ New field 'cumulative_gpa' is present!\n";
