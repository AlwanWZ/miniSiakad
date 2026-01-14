<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChange
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();
            
            // Check if password hasn't been changed (i.e., user still has default password)
            if ($user->password_changed_at === null) {
                // Allow access to change-password endpoint
                if ($request->is('api/auth/change-password') || $request->is('api/auth/force-change-password')) {
                    return $next($request);
                }
                
                // For API, return error
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Password change required',
                        'require_password_change' => true,
                    ], 403);
                }
                
                // For web, redirect
                return redirect()->route('change-password')->with('warning', 'Anda harus mengubah password terlebih dahulu.');
            }
        }
        
        return $next($request);
    }
}
