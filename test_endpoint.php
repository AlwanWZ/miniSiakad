<?php

// TEST API ENDPOINT LANGSUNG
// File ini untuk test apakah API endpoint bisa receive request

// Mimic Laravel auth untuk test
$_POST['file'] = 'test'; // dummy
$_POST['notes'] = 'test';

// Log request
$log = "=== API TEST REQUEST ===\n";
$log .= "Method: " . $_SERVER['REQUEST_METHOD'] . "\n";
$log .= "URL: " . $_SERVER['REQUEST_URI'] . "\n";
$log .= "Path: " . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) . "\n";
$log .= "POST: " . json_encode($_POST) . "\n";
$log .= "Headers: \n";
foreach ($_SERVER as $key => $value) {
    if (strpos($key, 'HTTP_') === 0) {
        $log .= "  $key: $value\n";
    }
}

file_put_contents('test_api.log', $log, FILE_APPEND);

echo "Test logged to test_api.log\n";
?>
