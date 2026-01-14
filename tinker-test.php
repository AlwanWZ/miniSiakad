echo "=== CHECK FCM TOKENS ===\n";
$count = App\Models\FcmToken::count();
echo "Total tokens in DB: " . $count . "\n\n";

if ($count > 0) {
    echo "=== LATEST TOKEN ===\n";
    $token = App\Models\FcmToken::latest()->first();
    echo "User ID: " . $token->user_id . "\n";
    echo "Token: " . substr($token->token, 0, 50) . "...\n";
    echo "Is Active: " . ($token->is_active ? 'YES' : 'NO') . "\n";
    echo "Last Used: " . $token->last_used_at . "\n\n";
} else {
    echo "⚠️ NO TOKENS FOUND\n\n";
}

echo "=== SEND TEST NOTIFICATION ===\n";
$user = User::find(1);
if ($user) {
    echo "Sending to User: " . $user->name . " (ID: " . $user->id . ")\n";
    $result = app('FcmNotificationService')->sendToUser($user, 'Test Notification', 'This is a test message from FCM');
    echo "Result:\n";
    var_dump($result);
} else {
    echo "❌ User with ID 1 not found\n";
}
