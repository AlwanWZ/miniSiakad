<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        return view('profile');
    }

    /**
     * Show profile setup page (forced setup for new users)
     */
    public function setup()
    {
        $user = auth()->user();
        
        // Check if password has already been changed
        if ($user->password_changed_at !== null) {
            return redirect()->route('profile')->with('info', 'Profil Anda sudah di-setup.');
        }

        return view('profile-setup', ['user' => $user]);
    }

    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120'
        ]);

        try {
            $user = auth()->user();
            $file = $request->file('avatar');
            
            // Delete old avatar if exists
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Store new avatar
            $path = $file->store('avatars', 'public');
            
            // Update user avatar
            $user->update(['avatar' => $path]);

            return response()->json([
                'success' => true,
                'message' => 'Avatar berhasil diperbarui',
                'avatar' => $path
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal upload avatar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete user avatar
     */
    public function deleteAvatar(Request $request)
    {
        try {
            $user = auth()->user();
            
            // Delete avatar file if exists
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Clear avatar from database
            $user->update(['avatar' => null]);

            return response()->json([
                'success' => true,
                'message' => 'Avatar berhasil dihapus',
                'user' => $user->only(['id', 'name', 'avatar'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus avatar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update user biodata
     */
    public function updateBiodata(Request $request)
    {
        \Log::info('UPDATE BIODATA - Request received', [
            'all_data' => $request->all(),
            'user_id' => auth()->id()
        ]);
        
        $validated = $request->validate([
            'name' => 'nullable|string|max:150',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'country' => 'nullable|string|max:100',
            'place_of_birth' => 'nullable|string|max:100',
            'mother_name' => 'nullable|string|max:150',
            'religion' => 'nullable|string|max:50',
            'nationality' => 'nullable|string|max:100',
            'blood_type' => 'nullable|in:O,A,B,AB',
        ]);

        \Log::info('UPDATE BIODATA - Validated data', ['validated' => $validated]);

        try {
            $user = auth()->user();
            
            \Log::info('UPDATE BIODATA - Before update', [
                'date_of_birth_before' => $user->date_of_birth,
                'phone_before' => $user->phone
            ]);
            
            // Update biodata
            $user->update($validated);
            
            \Log::info('UPDATE BIODATA - After update', [
                'date_of_birth_after' => $user->date_of_birth,
                'phone_after' => $user->phone
            ]);
            
            // Mark profile as completed if main fields are filled
            if ($user->date_of_birth && $user->phone && $user->address && $user->gender) {
                $user->update(['profile_completed_at' => now()]);
                \Log::info('UPDATE BIODATA - Profile marked completed');
            }

            return response()->json([
                'success' => true,
                'message' => 'Biodata berhasil diperbarui!',
                'user' => $user->only([
                    'name',
                    'date_of_birth',
                    'gender',
                    'phone',
                    'address',
                    'city',
                    'province',
                    'postal_code',
                    'country',
                    'place_of_birth',
                    'mother_name',
                    'religion',
                    'nationality',
                    'blood_type',
                    'profile_completed_at'
                ])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan biodata: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Change user password
     */
    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Kata sandi saat ini harus diisi',
            'new_password.required' => 'Kata sandi baru harus diisi',
            'new_password.min' => 'Kata sandi baru minimal 8 karakter',
            'new_password.confirmed' => 'Konfirmasi kata sandi tidak cocok',
        ]);

        try {
            $user = auth()->user();

            // Verify current password
            if (!Hash::check($validated['current_password'], $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kata sandi saat ini tidak sesuai',
                    'errors' => [
                        'current_password' => ['Kata sandi saat ini tidak sesuai']
                    ]
                ], 422);
            }

            // Check if new password is same as old password
            if (Hash::check($validated['new_password'], $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kata sandi baru tidak boleh sama dengan kata sandi lama',
                    'errors' => [
                        'new_password' => ['Kata sandi baru tidak boleh sama dengan kata sandi lama']
                    ]
                ], 422);
            }

            // Update password
            $user->update([
                'password' => Hash::make($validated['new_password']),
                'password_changed_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Kata sandi berhasil diubah! Silakan login kembali.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah kata sandi: ' . $e->getMessage()
            ], 500);
        }
    }
}
