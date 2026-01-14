<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EnsurePasswordChanged
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        // Skip middleware for specific routes
        if (in_array($request->route()->getName(), [
            'profile.setup',
            'profile.change-password',
            'logout',
            'api.logout'
        ])) {
            return $next($request);
        }

        // Check if user's password equals their username (NIM)
        // OR password_changed_at is null (new user)
        if ($user && ($user->password_changed_at === null)) {
            // Force password setup
            return redirect()->route('profile.setup')->with('warning', 'Anda harus mengubah password terlebih dahulu');
        }

        return $next($request);
    }
}
