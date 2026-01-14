<?php

namespace App\Http\Controllers\Api;

use App\Services\FirebaseKhsService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class KhsController
{
    protected FirebaseKhsService $khsService;

    public function __construct(FirebaseKhsService $khsService)
    {
        $this->khsService = $khsService;
    }

    /**
     * Get current semester KHS
     */
    public function getCurrentSemester(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            
            $khs = $this->khsService->getCurrentSemesterKhs($user->nim);
            $cumulativeIp = $this->khsService->getCumulativeIp($user->nim);

            return response()->json([
                'khs' => $khs,
                'cumulative_ip' => $cumulativeIp,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data KHS',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all semesters KHS
     */
    public function getAllSemesters(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            
            $semesters = $this->khsService->getAllSemesters($user->nim);
            $cumulativeIp = $this->khsService->getCumulativeIp($user->nim);

            return response()->json([
                'semesters' => $semesters,
                'cumulative_ip' => $cumulativeIp,
                'total_semesters' => count($semesters),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data KHS',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get specific semester KHS
     */
    public function getSemester(Request $request, int $semester): JsonResponse
    {
        try {
            $user = $request->user();
            
            $validated = $request->validate([
                'semester' => 'required|integer|min:1|max:14',
            ]);

            $khs = $this->khsService->getKhsBySemester($user->nim, $semester);

            if (empty($khs)) {
                return response()->json([
                    'message' => 'Data KHS semester tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'semester' => $semester,
                'khs' => $khs,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data KHS',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get cumulative IP
     */
    public function getCumulativeIp(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            
            $cumulativeIp = $this->khsService->getCumulativeIp($user->nim);

            return response()->json([
                'cumulative_ip' => $cumulativeIp,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghitung IP kumulatif',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Initialize dummy KHS data for testing (Admin only)
     */
    public function initializeDummyKhs(Request $request): JsonResponse
    {
        try {
            // Only admin can do this
            if ($request->user()->role !== 'admin') {
                return response()->json([
                    'message' => 'Unauthorized',
                ], 403);
            }

            $validated = $request->validate([
                'nim' => 'required|string|exists:users,nim',
            ]);

            $this->khsService->setDummyKhs($validated['nim']);

            return response()->json([
                'message' => 'Dummy KHS data berhasil dibuat untuk ' . $validated['nim'],
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal membuat dummy KHS',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
