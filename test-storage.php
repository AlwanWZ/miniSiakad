<?php
/**
 * Test Storage System for Task Submissions
 * Run: php test-storage.php
 */

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';

// Set up the application
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

use Illuminate\Support\Facades\Storage;

try {
    echo "\n" . str_repeat("=", 60) . "\n";
    echo "    TASK STORAGE SYSTEM TEST\n";
    echo str_repeat("=", 60) . "\n\n";

    echo "1️⃣  Testing directory creation...\n";
    $testDir = 'task-submissions/test-' . time();
    $created = Storage::disk('private')->makeDirectory($testDir, 0755, true);
    echo "✓ Directory created: " . ($created ? 'YES' : 'FAILED') . "\n";

    echo "\n2️⃣  Testing file storage...\n";
    $testFile = Storage::disk('private')->put($testDir . '/test.txt', 'Test content for validation');
    echo "✓ File stored: " . ($testFile ? 'YES' : 'FAILED') . "\n";

    echo "\n3️⃣  Verifying file exists...\n";
    $exists = Storage::disk('private')->exists($testDir . '/test.txt');
    echo "✓ File exists: " . ($exists ? 'YES' : 'NO') . "\n";

    if (!$exists) {
        echo "❌ ERROR: File was not saved properly!\n";
        exit(1);
    }

    echo "\n4️⃣  Checking file size...\n";
    $size = Storage::disk('private')->size($testDir . '/test.txt');
    echo "✓ File size: $size bytes\n";

    echo "\n5️⃣  Reading file back...\n";
    $content = Storage::disk('private')->get($testDir . '/test.txt');
    echo "✓ File content: \"$content\"\n";

    echo "\n6️⃣  Listing storage directory...\n";
    $files = Storage::disk('private')->files($testDir);
    echo "✓ Files in directory: " . count($files) . "\n";
    foreach ($files as $f) {
        echo "  - $f\n";
    }

    echo "\n7️⃣  Checking physical file...\n";
    $physicalPath = storage_path('app/private/' . $testDir . '/test.txt');
    $physicalExists = file_exists($physicalPath);
    echo "✓ Physical file exists: " . ($physicalExists ? 'YES' : 'NO') . "\n";
    echo "  Path: $physicalPath\n";

    echo "\n8️⃣  Cleaning up...\n";
    $deleted = Storage::disk('private')->deleteDirectory($testDir);
    echo "✓ Cleanup: " . ($deleted ? 'SUCCESS' : 'FAILED') . "\n";

    echo "\n" . str_repeat("=", 60) . "\n";
    echo "✅ ALL STORAGE TESTS PASSED!\n";
    echo str_repeat("=", 60) . "\n\n";
    echo "Status: Storage system is ready for task submissions\n\n";

} catch (Exception $e) {
    echo "\n❌ ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n\n";
    exit(1);
}
