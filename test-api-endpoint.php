<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\StudentKhsController;

// Create a mock authenticated request
$request = Request::create('/khs/semester/5', 'GET');

// Set authenticated user
auth()->loginUsingId(13);

// Create controller and call method
$controller = new StudentKhsController();
$response = $controller->getSemesterSummary(5);

// Check response
echo "Response status: " . $response->getStatusCode() . "\n";
echo "Response headers: " . json_encode($response->headers->all()) . "\n";
echo "Response body:\n";
echo $response->getContent() . "\n";
