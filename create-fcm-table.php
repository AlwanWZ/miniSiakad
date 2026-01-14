<?php
// Create FCM table directly
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$db = app('db');

// Check if table exists
if (!$db->getSchemaBuilder()->hasTable('fcm_tokens')) {
    echo "Creating fcm_tokens table...\n";
    
    $db->statement('CREATE TABLE fcm_tokens (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        user_id BIGINT UNSIGNED NOT NULL,
        token LONGTEXT NOT NULL UNIQUE,
        device_name VARCHAR(255) NULL,
        device_type VARCHAR(255) NOT NULL DEFAULT "web",
        browser_type VARCHAR(255) NULL,
        user_agent LONGTEXT NULL,
        active TINYINT(1) NOT NULL DEFAULT 1,
        last_used_at TIMESTAMP NULL,
        created_at TIMESTAMP NULL,
        updated_at TIMESTAMP NULL,
        CONSTRAINT fcm_tokens_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX fcm_tokens_user_id_active_index (user_id, active),
        INDEX fcm_tokens_active_index (active)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
    
    echo "✅ Table created successfully!\n";
} else {
    echo "✅ Table already exists\n";
}

// Verify table
$count = $db->table('fcm_tokens')->count();
echo "📊 Total tokens: $count\n";
