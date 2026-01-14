<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;

class AuthApiController
{
    /**
     * API Login endpoint - Return JWT token + password_changed flag + profile completion
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nim' => 'required|string',
            'password' => 'required|string',
        ]);

        // Find user by NIM
        $user = User::where('nim', $validated['nim'])->first();

        // Check credentials
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'NIM atau password salah.',
            ], 401);
        }

        // Generate token using Sanctum
        $token = $user->createToken('auth-token')->plainTextToken;

        // Check profile completion status
        $profileCompletion = $user->getProfileCompletionStatus();
        $requirePasswordChange = !$profileCompletion['password_changed'];
        $requireEmailVerification = !$profileCompletion['email_set'];
        $profileComplete = $profileCompletion['profile_complete'];

        $message = 'Login berhasil!';
        if (!$profileComplete) {
            $message = 'Login berhasil, tetapi Anda harus melengkapi profil terlebih dahulu.';
        }

        return response()->json([
            'token' => $token,
            'user' => $user->only([
                'id',
                'nim',
                'name',
                'email',
                'role',
                'avatar',
                'faculty',
                'department',
            ]),
            'profile_completion' => $profileCompletion,
            'require_password_change' => $requirePasswordChange,
            'require_email_verification' => $requireEmailVerification,
            'profile_complete' => $profileComplete,
            'message' => $message,
        ], 200);
    }

    /**
     * Force change password endpoint
     */
    public function forceChangePassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        // Verify current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'message' => 'Password saat ini tidak sesuai.',
            ], 422);
        }

        // Update password and mark as changed
        $user->update([
            'password' => Hash::make($validated['new_password']),
            'password_changed_at' => now(),
        ]);

        return response()->json([
            'message' => 'Password berhasil diubah!',
            'user' => $user->only(['id', 'nim', 'name', 'email', 'role']),
        ], 200);
    }

    /**
     * Complete first-time profile setup (password + email + biodata)
     * Called on first login after user verifies credentials
     */
    public function completeProfile(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed|different:current_password',
            'email' => 'required|email|unique:users,email,' . $request->user()->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
        ]);

        $user = $request->user();

        // Verify current password (should be NIM at first login)
        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'message' => 'Password saat ini tidak sesuai.',
            ], 422);
        }

        // Update user with new password + email + biodata
        $user->update([
            'password' => Hash::make($validated['new_password']),
            'password_changed_at' => now(),
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? $user->phone,
            'address' => $validated['address'] ?? $user->address,
            'city' => $validated['city'] ?? $user->city,
            'province' => $validated['province'] ?? $user->province,
        ]);

        return response()->json([
            'message' => 'Profil berhasil dilengkapi!',
            'user' => $user->only([
                'id',
                'nim',
                'name',
                'email',
                'role',
                'avatar',
                'phone',
                'address',
                'city',
                'province',
            ]),
            'profile_completion' => $user->getProfileCompletionStatus(),
        ], 200);
    }

    /**
     * Standard change password (after forced change)
     */
    public function changePassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        // Verify current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'message' => 'Password saat ini tidak sesuai.',
            ], 422);
        }

        // Update password
        $user->update([
            'password' => Hash::make($validated['new_password']),
            'password_changed_at' => now(),
        ]);

        return response()->json([
            'message' => 'Password berhasil diubah!',
        ], 200);
    }

    /**
     * Logout endpoint
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil!',
        ], 200);
    }

    /**
     * Get current user
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'user' => $user->only([
                'id',
                'nim',
                'name',
                'email',
                'role',
                'avatar',
                'faculty',
                'department',
                'phone',
                'address',
                'city',
                'province',
            ]),
            'profile_completion' => $user->getProfileCompletionStatus(),
        ], 200);
    }
}
