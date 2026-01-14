<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FirebaseFirestoreService;
use Kreait\Firebase\Factory;
use Exception;

class TestFirebaseConnection extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'firebase:test {--details : Show detailed output}';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Test Firebase connectivity and credentials';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Testing Firebase Connection...\n');

        $details = $this->option('details');

        // Test 1: Credentials file
        $this->testCredentialsFile($details);

        // Test 2: Environment variables
        $this->testEnvironmentVariables($details);

        // Test 3: Firebase initialization
        $this->testFirebaseInit($details);

        // Test 4: Database operations
        $this->testDatabaseOperations($details);

        $this->newLine();
        $this->info('✅ Firebase connectivity test completed!');
    }

    /**
     * Test credentials file
     */
    protected function testCredentialsFile($details = false)
    {
        $this->line('📋 Checking Credentials File...');

        $credentialsPath = storage_path('app/firebase-credentials.json');

        // Check existence
        if (!file_exists($credentialsPath)) {
            $this->error("   ❌ Credentials file not found at: {$credentialsPath}");
            return false;
        }

        $this->line("   ✅ File exists at: {$credentialsPath}");

        // Check readability
        if (!is_readable($credentialsPath)) {
            $this->error("   ❌ Credentials file is not readable");
            return false;
        }

        $this->line("   ✅ File is readable");

        // Check file size
        $size = filesize($credentialsPath);
        $this->line("   ✅ File size: {$size} bytes");

        // Check JSON validity
        try {
            $contents = file_get_contents($credentialsPath);
            $json = json_decode($contents, true);

            if ($json === null) {
                $this->error("   ❌ Credentials file is not valid JSON");
                return false;
            }

            $this->line("   ✅ JSON is valid");

            // Check required fields
            $required = ['project_id', 'private_key', 'client_email'];
            foreach ($required as $field) {
                if (!isset($json[$field])) {
                    $this->error("   ❌ Missing required field: {$field}");
                    return false;
                }
            }

            $this->line("   ✅ All required fields present");

            if ($details) {
                $this->comment("   Project ID: {$json['project_id']}");
                $this->comment("   Client Email: {$json['client_email']}");
            }

            return true;

        } catch (Exception $e) {
            $this->error("   ❌ Error reading credentials: {$e->getMessage()}");
            return false;
        }
    }

    /**
     * Test environment variables
     */
    protected function testEnvironmentVariables($details = false)
    {
        $this->newLine();
        $this->line('🔧 Checking Environment Variables...');

        $projectId = env('FIREBASE_PROJECT_ID');
        $databaseUrl = env('FIREBASE_DATABASE_URL');
        $credPath = env('FIREBASE_CREDENTIALS_PATH');

        if (!$projectId) {
            $this->error("   ❌ FIREBASE_PROJECT_ID not set");
        } else {
            $this->line("   ✅ FIREBASE_PROJECT_ID: {$projectId}");
        }

        if (!$databaseUrl) {
            $this->error("   ❌ FIREBASE_DATABASE_URL not set");
        } else {
            $this->line("   ✅ FIREBASE_DATABASE_URL: {$databaseUrl}");
        }

        if (!$credPath) {
            $this->error("   ❌ FIREBASE_CREDENTIALS_PATH not set");
        } else {
            $this->line("   ✅ FIREBASE_CREDENTIALS_PATH: {$credPath}");
        }

        return $projectId && $databaseUrl && $credPath;
    }

    /**
     * Test Firebase initialization
     */
    protected function testFirebaseInit($details = false)
    {
        $this->newLine();
        $this->line('🔌 Initializing Firebase...');

        try {
            $credentialsPath = storage_path('app/firebase-credentials.json');
            $databaseType = env('FIREBASE_DATABASE_TYPE', 'firestore');

            $factory = new Factory();
            $firebase = $factory->withServiceAccount($credentialsPath);

            $this->line("   ✅ Firebase factory created");

            if ($databaseType === 'firestore') {
                try {
                    $firestore = $firebase->createFirestore();
                    $this->line("   ✅ Firestore instance created");
                } catch (Exception $e) {
                    $this->warn("   ⚠️  Firestore not available (ext-grpc may not be installed)");
                    if ($details) {
                        $this->comment("   Info: Install grpc extension or use Realtime Database");
                    }
                }
            } else {
                $databaseUrl = env('FIREBASE_DATABASE_URL');
                if ($databaseUrl) {
                    $firebase = $firebase->withDatabaseUri($databaseUrl);
                    $database = $firebase->createDatabase();
                    $this->line("   ✅ Realtime Database instance created");
                }
            }

            return true;

        } catch (Exception $e) {
            $this->error("   ❌ Firebase initialization failed: {$e->getMessage()}");
            return false;
        }
    }

    /**
     * Test database operations
     */
    protected function testDatabaseOperations($details = false)
    {
        $this->newLine();
        $this->line('💾 Testing Database Operations...');

        try {
            $databaseType = env('FIREBASE_DATABASE_TYPE', 'firestore');

            if ($databaseType === 'firestore') {
                return $this->testFirestoreServiceOperations($details);
            } else {
                return $this->testRealtimeDatabaseOperations(null, $details);
            }

        } catch (Exception $e) {
            $this->error("   ❌ Database operations test failed: {$e->getMessage()}");
            return false;
        }
    }

    /**
     * Test Firestore Service operations
     */
    protected function testFirestoreServiceOperations($details = false)
    {
        try {
            $service = new FirebaseFirestoreService();
            
            $this->line("   🔥 Testing Firestore Service...");

            // Test connection
            $result = $service->testConnection();

            if ($result['status'] === 'online') {
                $this->line("   ✅ Firestore connection successful");
                
                if (!empty($result['collections'])) {
                    $this->line("   ✅ Found " . count($result['collections']) . " collections");
                    if ($details) {
                        $this->comment("   Collections: " . implode(', ', $result['collections']));
                    }
                } else {
                    $this->line("   ⚠️  No collections found (empty database)");
                }
            } else if ($result['status'] === 'offline') {
                $this->line("   ⚠️  Firestore SDK not fully available");
                if ($details) {
                    $this->comment("   Info: Some features may not work without ext-grpc");
                }
            } else {
                $this->warn("   ⚠️  Connection error: " . $result['message']);
            }

            // Test read operations
            try {
                $events = $service->getCalendarEvents();
                if (!empty($events)) {
                    $this->line("   ✅ Calendar events found: " . count($events));
                } else {
                    $this->line("   ⚠️  Calendar collection is empty");
                }
            } catch (Exception $e) {
                $this->line("   ⚠️  Cannot read calendar events");
            }

            // Test read KHS
            try {
                $khs = $service->getKhs('test_nim');
                if ($khs) {
                    $this->line("   ✅ KHS data found");
                } else {
                    $this->line("   ⚠️  KHS collection is empty");
                }
            } catch (Exception $e) {
                $this->line("   ⚠️  Cannot read KHS data");
            }

            return true;

        } catch (Exception $e) {
            $this->error("   ❌ Firestore test failed: {$e->getMessage()}");
            return false;
        }
    }

    /**
     * Test Realtime Database operations
     */
    protected function testRealtimeDatabaseOperations($firebase, $details = false)
    {
        try {
            $databaseUrl = env('FIREBASE_DATABASE_URL');
            $firebase = $firebase->withDatabaseUri($databaseUrl);
            $database = $firebase->createDatabase();

            // Test 1: Connection check
            try {
                $database->getReference('.info/connected')->getSnapshot();
                $this->line("   ✅ Connection to Realtime Database successful");
            } catch (Exception $e) {
                $this->warn("   ⚠️  Connection test skipped (database may not exist yet)");
                if ($details) {
                    $this->comment("   Info: Realtime Database may not be created. Create one at Firebase Console.");
                }
            }

            // Test 2: Read test
            try {
                $snapshot = $database->getReference('calendar')->getSnapshot();
                $calendarData = $snapshot->getValue();

                if ($calendarData === null) {
                    $this->line("   ⚠️  Calendar data is empty (no events yet)");
                } else {
                    $count = is_array($calendarData) ? count($calendarData) : 1;
                    $this->line("   ✅ Calendar data exists ({$count} items)");
                }
            } catch (Exception $e) {
                $this->line("   ⚠️  Calendar read skipped (database path not accessible)");
                if ($details) {
                    $this->comment("   Info: This is normal if no events created yet");
                }
            }

            // Test 3: Write test
            try {
                $testRef = $database->getReference('_connection_test');
                $testRef->set([
                    'timestamp' => now()->toIso8601String(),
                    'status' => 'connected',
                    'test_from' => 'laravel_artisan'
                ]);

                $this->line("   ✅ Write test successful");

                // Clean up
                $testRef->remove();
                $this->line("   ✅ Cleanup successful");

            } catch (Exception $e) {
                $this->warn("   ⚠️  Write test skipped (may need Realtime Database rules)");
                if ($details) {
                    $this->comment("   Error: " . $e->getMessage());
                }
            }

            return true;

        } catch (Exception $e) {
            $this->error("   ❌ Realtime Database test failed: {$e->getMessage()}");
            return false;
        }
    }
}
