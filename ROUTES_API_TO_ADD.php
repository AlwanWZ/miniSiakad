<?php

// Add these routes to routes/api.php

// FCM Token Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/fcm-token', [App\Http\Controllers\Api\FcmTokenController::class, 'store']);
    Route::get('/fcm-tokens', [App\Http\Controllers\Api\FcmTokenController::class, 'index']);
    Route::delete('/fcm-token/{id}', [App\Http\Controllers\Api\FcmTokenController::class, 'destroy']);
});
