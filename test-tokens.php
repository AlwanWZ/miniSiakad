<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$tokens = \App\Models\FcmToken::count();
echo "\n📊 Total FCM Tokens: " . $tokens . "\n";

if ($tokens > 0) {
    $latest = \App\Models\FcmToken::latest()->first();
    echo "📝 Latest Token: " . substr($latest->token, 0, 50) . "...\n";
    echo "👤 User: " . $latest->user->name . "\n";
    echo "📱 Device: " . $latest->device_name . "\n";
    echo "✅ Active: " . ($latest->active ? 'YES' : 'NO') . "\n";
} else {
    echo "⚠️ NO TOKENS FOUND - Browser not registering tokens yet\n";
}
