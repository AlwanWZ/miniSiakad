<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nim' => 'required|string',
            'password' => 'required|string',
        ]);

        // Find user by NIM
        $user = User::where('nim', $credentials['nim'])->first();

        // Check if user exists and password matches
        if ($user && Hash::check($credentials['password'], $user->password)) {
            // Login successful - create session
            Auth::login($user, $request->boolean('remember'));
            
            // Cek apakah password masih default (sama dengan NIM)
            if (Hash::check($credentials['nim'], $user->password)) {
                // Password masih default - arahkan ke setup profil
                return redirect()->route('profile.setup')
                    ->with('warning', 'Silakan ubah password Anda dan lengkapi data biodata sebelum melanjutkan.')
                    ->with('force_setup', true);
            }
            
            // Redirect based on role
            $redirectRoute = match($user->role) {
                'admin' => 'admin.dashboard',
                'dosen' => 'dosen.dashboard',
                'mahasiswa' => 'dashboard',
                default => 'dashboard'
            };
            
            return redirect()->intended(route($redirectRoute))->with('success', 'Login successful!');
        }

        // Login failed
        return back()
            ->withInput($request->only('nim'))
            ->withErrors(['credentials' => 'NIM atau password salah.']);
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('success', 'Logout successful!');
    }
}
