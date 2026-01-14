<?php

namespace App\Http\Controllers\Api;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class AnnouncementApiController extends Controller
{
    /**
     * Get announcements by user role
     * GET /api/announcements/my-announcements
     */
    public function getByRole(Request $request)
    {
        try {
            $user = $request->user();
            
            // Determine user role
            $role = $user->role === 'mahasiswa' ? 'mahasiswa' : 'dosen';

            // Get announcements visible to this user
            $announcements = Announcement::active()
                ->byRole($role)
                ->orderBy('is_important', 'desc')
                ->orderBy('start_date', 'desc')
                ->limit(20)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $announcements,
                'count' => count($announcements)
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching announcements: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil pengumuman'
            ], 500);
        }
    }

    /**
     * Get all announcements (paginated)
     * GET /api/announcements
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();
            $role = $user->role === 'mahasiswa' ? 'mahasiswa' : 'dosen';
            $perPage = $request->get('per_page', 15);

            $announcements = Announcement::active()
                ->byRole($role)
                ->orderBy('is_important', 'desc')
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            return response()->json($announcements, 200);

        } catch (\Exception $e) {
            Log::error('Error fetching announcements: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil pengumuman'
            ], 500);
        }
    }

    /**
     * Get single announcement
     * GET /api/announcements/{id}
     */
    public function show($id)
    {
        try {
            $announcement = Announcement::with('creator')
                ->where('status', 'published')
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $announcement
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Pengumuman tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Get announcements by category
     * GET /api/announcements/category/{category}
     */
    public function getByCategory($category, Request $request)
    {
        try {
            $user = $request->user();
            $role = $user->role === 'mahasiswa' ? 'mahasiswa' : 'dosen';

            $announcements = Announcement::active()
                ->byRole($role)
                ->where('category', $category)
                ->orderBy('is_important', 'desc')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $announcements,
                'count' => count($announcements)
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching announcements by category: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil pengumuman'
            ], 500);
        }
    }
}
