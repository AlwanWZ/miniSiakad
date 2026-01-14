<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Database;
use Exception;

class FirebaseKhsService
{
    private Database $database;

    public function __construct()
    {
        try {
            $factory = new Factory();
            $serviceAccount = $factory->withServiceAccount(storage_path('app/firebase-credentials.json'));
            $firebase = $serviceAccount->withDatabaseUri(config('firebase.database_url'));
            $this->database = $firebase->createDatabase();
        } catch (Exception $e) {
            \Log::error('Firebase initialization failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get KHS data for student (Kartu Hasil Studi)
     * KHS structure in Firebase:
     * khs/{nim}/semesters/{semester}/courses/{course_code}
     */
    public function getKhsBySemester(string $nim, int $semester = null): array
    {
        try {
            if ($semester === null) {
                // Get all semesters
                $reference = $this->database->getReference("khs/{$nim}");
            } else {
                // Get specific semester
                $reference = $this->database->getReference("khs/{$nim}/semesters/{$semester}");
            }

            $snapshot = $reference->getSnapshot();
            $data = $snapshot->getValue();

            return $data ?? [];
        } catch (Exception $e) {
            \Log::error('Firebase KHS retrieval failed: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get all semesters for student
     */
    public function getAllSemesters(string $nim): array
    {
        try {
            $reference = $this->database->getReference("khs/{$nim}/semesters");
            $snapshot = $reference->getSnapshot();
            $data = $snapshot->getValue();

            if (!$data) {
                return [];
            }

            $semesters = [];
            foreach ($data as $semesterNumber => $semesterData) {
                $semesters[] = [
                    'semester' => $semesterNumber,
                    'ip' => $semesterData['ip'] ?? 0,
                    'sks' => $semesterData['sks'] ?? 0,
                    'courses' => array_values($semesterData['courses'] ?? []),
                ];
            }

            return $semesters;
        } catch (Exception $e) {
            \Log::error('Firebase semesters retrieval failed: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get current semester KHS (latest)
     */
    public function getCurrentSemesterKhs(string $nim): array
    {
        try {
            $semesters = $this->getAllSemesters($nim);
            
            if (empty($semesters)) {
                return [];
            }

            // Get the latest (highest) semester
            usort($semesters, function ($a, $b) {
                return $b['semester'] <=> $a['semester'];
            });

            return $semesters[0] ?? [];
        } catch (Exception $e) {
            \Log::error('Firebase current semester retrieval failed: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get cumulative IP (all semesters)
     */
    public function getCumulativeIp(string $nim): float
    {
        try {
            $semesters = $this->getAllSemesters($nim);
            
            if (empty($semesters)) {
                return 0;
            }

            $totalSks = 0;
            $totalIpSks = 0;

            foreach ($semesters as $semester) {
                $sks = $semester['sks'] ?? 0;
                $ip = $semester['ip'] ?? 0;
                $totalSks += $sks;
                $totalIpSks += ($ip * $sks);
            }

            if ($totalSks === 0) {
                return 0;
            }

            return round($totalIpSks / $totalSks, 2);
        } catch (Exception $e) {
            \Log::error('Firebase cumulative IP calculation failed: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Store dummy KHS data for testing
     */
    public function setDummyKhs(string $nim): void
    {
        try {
            $dummyData = [
                'semesters' => [
                    1 => [
                        'ip' => 3.75,
                        'sks' => 20,
                        'courses' => [
                            'PAM101' => [
                                'code' => 'PAM101',
                                'name' => 'Dasar Pemrograman',
                                'credits' => 3,
                                'grade' => 'A',
                                'score' => 85,
                            ],
                            'MTH101' => [
                                'code' => 'MTH101',
                                'name' => 'Kalkulus I',
                                'credits' => 4,
                                'grade' => 'B+',
                                'score' => 80,
                            ],
                        ],
                    ],
                    2 => [
                        'ip' => 3.60,
                        'sks' => 22,
                        'courses' => [
                            'PAM102' => [
                                'code' => 'PAM102',
                                'name' => 'Struktur Data',
                                'credits' => 3,
                                'grade' => 'A',
                                'score' => 87,
                            ],
                            'WEB101' => [
                                'code' => 'WEB101',
                                'name' => 'Web Development',
                                'credits' => 3,
                                'grade' => 'B+',
                                'score' => 78,
                            ],
                        ],
                    ],
                ],
            ];

            $reference = $this->database->getReference("khs/{$nim}");
            $reference->set($dummyData);
        } catch (Exception $e) {
            \Log::error('Firebase dummy KHS storage failed: ' . $e->getMessage());
        }
    }
}
