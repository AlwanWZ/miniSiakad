<?php

namespace App\Http\Middleware;

use App\Models\FcmToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StoreFcmToken
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && $request->has('fcm_token')) {
            $token = $request->input('fcm_token');
            $userId = auth()->id();

            // Store or update FCM token
            FcmToken::updateOrCreate(
                [
                    'user_id' => $userId,
                    'token' => $token,
                ],
                [
                    'user_id' => $userId,
                    'token' => $token,
                    'device_type' => $request->userAgent(),
                    'is_active' => true,
                    'last_used_at' => now(),
                ]
            );
        }

        return $next($request);
    }
}
