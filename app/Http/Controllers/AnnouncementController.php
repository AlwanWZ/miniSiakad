<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\User;
use App\Services\NotificationFcmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of announcements (Admin)
     */
    public function index()
    {
        $announcements = Announcement::with('creator')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.pengumuman.index', compact('announcements'));
    }

    /**
     * Show the form for creating a new announcement
     */
    public function create()
    {
        return view('admin.pengumuman.create');
    }

    /**
     * Store a newly created announcement in database
     */
    public function store(Request $request)
    {
        Log::info('Store announcement called', ['data' => $request->all()]);
        
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'required|string',
                'category' => 'required|string|max:100',
                'target_role' => 'required|in:all,mahasiswa,dosen',
                'status' => 'required|in:draft,published,archived',
                'start_date' => 'required|date_format:Y-m-d',
                'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
                'is_important' => 'nullable|in:0,1,true,false',
            ]);

            Log::info('Validation passed', ['validated' => $validated]);

            $validated['created_by'] = auth()->id();
            // Handle is_important - convert string/int to boolean
            $validated['is_important'] = in_array($request->get('is_important'), [1, '1', 'true', true], true);

            Log::info('About to create announcement', ['data' => $validated]);

            $announcement = Announcement::create($validated);

            Log::info('Announcement created', ['id' => $announcement->id, 'title' => $announcement->title]);

            // Create notifications for target audience if status is published
            if ($validated['status'] === 'published') {
                $this->createAnnouncementNotifications($announcement);
            }

            return response()->json([
                'success' => true,
                'message' => 'Pengumuman berhasil dibuat',
                'data' => $announcement
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error creating announcement: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat pengumuman',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified announcement
     */
    public function show($id)
    {
        try {
            $announcement = Announcement::with('creator')->findOrFail($id);
            return response()->json($announcement, 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Pengumuman tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Show the form for editing the specified announcement
     */
    public function edit($id)
    {
        $announcement = Announcement::findOrFail($id);
        return view('admin.pengumuman.edit', compact('announcement'));
    }

    /**
     * Update the specified announcement in database
     */
    public function update(Request $request, $id)
    {
        try {
            $announcement = Announcement::findOrFail($id);

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'required|string',
                'category' => 'required|string|max:100',
                'target_role' => 'required|in:all,mahasiswa,dosen',
                'status' => 'required|in:draft,published,archived',
                'start_date' => 'required|date_format:Y-m-d',
                'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
                'is_important' => 'nullable|in:0,1,true,false',
            ]);

            // Handle is_important
            $validated['is_important'] = in_array($request->get('is_important'), [1, '1', 'true', true], true);
            
            // Check if status is changing to published
            $wasPublished = $announcement->status === 'published';
            $isPublishing = $validated['status'] === 'published';
            
            $announcement->update($validated);

            // Create notifications if status changed to published
            if (!$wasPublished && $isPublishing) {
                $this->createAnnouncementNotifications($announcement);
            }

            return response()->json([
                'success' => true,
                'message' => 'Pengumuman berhasil diupdate',
                'data' => $announcement
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error updating announcement: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate pengumuman'
            ], 500);
        }
    }

    /**
     * Remove the specified announcement from database
     */
    public function destroy($id)
    {
        try {
            $announcement = Announcement::findOrFail($id);
            $announcement->delete();

            return response()->json([
                'success' => true,
                'message' => 'Pengumuman berhasil dihapus'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error deleting announcement: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pengumuman'
            ], 500);
        }
    }

    /**
     * Create notifications for announcement
     */
    private function createAnnouncementNotifications(Announcement $announcement)
    {
        try {
            $targetRole = $announcement->target_role;
            
            if ($targetRole === 'all') {
                // Get all users (mahasiswa and dosen)
                $userIds = \App\Models\User::where('role', '!=', 'admin')
                    ->pluck('id')
                    ->toArray();
            } elseif ($targetRole === 'mahasiswa') {
                // Get all mahasiswa
                $userIds = \App\Models\User::where('role', 'mahasiswa')
                    ->pluck('id')
                    ->toArray();
            } elseif ($targetRole === 'dosen') {
                // Get all dosen
                $userIds = \App\Models\User::where('role', 'dosen')
                    ->pluck('id')
                    ->toArray();
            } else {
                return;
            }

            // Create notification for each user
            if (!empty($userIds)) {
                foreach ($userIds as $userId) {
                    $user = User::find($userId);
                    if ($user) {
                        $sender = auth()->user();
                        \App\Services\NotificationManager::create(
                            $user,
                            'announcement',
                            'Pengumuman Baru: ' . $announcement->title,
                            $announcement->content,
                            $sender
                        );
                    }
                }
                
                Log::info('Notifications created for announcement', [
                    'announcement_id' => $announcement->id,
                    'user_count' => count($userIds)
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error creating announcement notifications: ' . $e->getMessage());
        }
    }
}
