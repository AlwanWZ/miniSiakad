<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Services\FirebaseCalendarService;
use App\Services\FirebaseKhsService;
use Kreait\Firebase\Factory;
use Exception;

class FirebaseConnectivityController extends Controller
{
    /**
     * Test Firebase connection - Server side check
     * GET /api/firebase/check
     */
    public function check(Request $request)
    {
        try {
            $results = [
                'timestamp' => now()->toIso8601String(),
                'status' => 'CHECKING',
                'checks' => []
            ];

            // 1. Check credentials file
            $credentialsPath = storage_path('app/firebase-credentials.json');
            $results['checks']['credentials_file'] = [
                'path' => $credentialsPath,
                'exists' => file_exists($credentialsPath),
                'readable' => is_readable($credentialsPath),
                'size_bytes' => file_exists($credentialsPath) ? filesize($credentialsPath) : 0
            ];

            if (!$results['checks']['credentials_file']['exists']) {
                return response()->json([
                    'status' => 'ERROR',
                    'message' => 'Firebase credentials file not found',
                    'checks' => $results['checks']
                ], 404);
            }

            // 2. Check credentials JSON valid
            $credentialsJson = file_get_contents($credentialsPath);
            $credentials = json_decode($credentialsJson, true);
            $results['checks']['credentials_json'] = [
                'valid_json' => $credentials !== null,
                'has_project_id' => isset($credentials['project_id']),
                'has_private_key' => isset($credentials['private_key']),
                'has_client_email' => isset($credentials['client_email']),
                'project_id' => $credentials['project_id'] ?? null
            ];

            if (!$results['checks']['credentials_json']['valid_json']) {
                return response()->json([
                    'status' => 'ERROR',
                    'message' => 'Firebase credentials is not valid JSON',
                    'checks' => $results['checks']
                ], 400);
            }

            // 3. Test environment variables
            $results['checks']['env_variables'] = [
                'FIREBASE_PROJECT_ID' => env('FIREBASE_PROJECT_ID'),
                'FIREBASE_DATABASE_URL' => env('FIREBASE_DATABASE_URL'),
                'FIREBASE_CREDENTIALS_PATH' => env('FIREBASE_CREDENTIALS_PATH')
            ];

            // 4. Try to initialize Firebase
            try {
                $factory = new Factory();
                $firebase = $factory->withServiceAccount($credentialsPath)
                    ->withDatabaseUri(env('FIREBASE_DATABASE_URL'));

                $database = $firebase->createDatabase();
                $results['checks']['firebase_init'] = [
                    'initialized' => true,
                    'message' => 'Firebase initialized successfully'
                ];

                // 5. Try to read data from database
                try {
                    $snapshot = $database->getReference('calendar')->getSnapshot();
                    $calendarData = $snapshot->getValue();

                    $results['checks']['database_read'] = [
                        'success' => true,
                        'path' => 'calendar',
                        'has_data' => $calendarData !== null,
                        'data_count' => is_array($calendarData) ? count($calendarData) : 0
                    ];
                } catch (Exception $e) {
                    $results['checks']['database_read'] = [
                        'success' => false,
                        'error' => $e->getMessage()
                    ];
                }

                // 6. Try to test write (optional - write timestamp)
                try {
                    $testRef = $database->getReference('_connection_test');
                    $testRef->set([
                        'timestamp' => now()->toIso8601String(),
                        'status' => 'connected',
                        'test_from' => 'laravel'
                    ]);

                    $results['checks']['database_write'] = [
                        'success' => true,
                        'path' => '_connection_test',
                        'message' => 'Successfully wrote test data'
                    ];
                } catch (Exception $e) {
                    $results['checks']['database_write'] = [
                        'success' => false,
                        'error' => $e->getMessage()
                    ];
                }

                $results['status'] = 'CONNECTED';
                return response()->json($results, 200);

            } catch (Exception $e) {
                $results['checks']['firebase_init'] = [
                    'initialized' => false,
                    'error' => $e->getMessage()
                ];

                return response()->json([
                    'status' => 'ERROR',
                    'message' => 'Firebase initialization failed',
                    'checks' => $results['checks']
                ], 500);
            }

        } catch (Exception $e) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'Unexpected error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Health check - Simple status
     * GET /api/firebase/health
     */
    public function health()
    {
        try {
            $credentialsPath = storage_path('app/firebase-credentials.json');

            if (!file_exists($credentialsPath)) {
                return response()->json([
                    'status' => 'offline',
                    'message' => 'Credentials not found'
                ], 503);
            }

            $factory = new Factory();
            $firebase = $factory->withServiceAccount($credentialsPath)
                ->withDatabaseUri(env('FIREBASE_DATABASE_URL'));

            $database = $firebase->createDatabase();
            $database->getReference('.info/connected')->getSnapshot();

            return response()->json([
                'status' => 'online',
                'message' => 'Connected to Firebase',
                'timestamp' => now()->toIso8601String()
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'offline',
                'message' => $e->getMessage()
            ], 503);
        }
    }

    /**
     * Test user-specific data
     * GET /api/firebase/user-data
     */
    public function userDataTest(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User not authenticated'
                ], 401);
            }

            $userIdentifier = $user->nim ?? $user->nidn ?? null;

            if (!$userIdentifier) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User has no NIM or NIDN'
                ], 400);
            }

            $credentialsPath = storage_path('app/firebase-credentials.json');
            $factory = new Factory();
            $firebase = $factory->withServiceAccount($credentialsPath)
                ->withDatabaseUri(env('FIREBASE_DATABASE_URL'));

            $database = $firebase->createDatabase();

            // Check calendar data
            $calendarRef = $database->getReference("calendar/{$userIdentifier}");
            $calendarSnapshot = $calendarRef->getSnapshot();
            $calendarData = $calendarSnapshot->getValue();

            // Check KHS data
            $khsRef = $database->getReference("khs/{$userIdentifier}");
            $khsSnapshot = $khsRef->getSnapshot();
            $khsData = $khsSnapshot->getValue();

            return response()->json([
                'status' => 'success',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'identifier' => $userIdentifier,
                    'role' => $user->role
                ],
                'firebase_data' => [
                    'calendar' => [
                        'exists' => $calendarData !== null,
                        'count' => is_array($calendarData) ? count($calendarData) : 0,
                        'path' => "calendar/{$userIdentifier}"
                    ],
                    'khs' => [
                        'exists' => $khsData !== null,
                        'count' => is_array($khsData) ? count($khsData) : 0,
                        'path' => "khs/{$userIdentifier}"
                    ]
                ]
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
