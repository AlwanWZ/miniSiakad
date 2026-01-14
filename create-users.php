<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "Creating test users...\n";

// Clear existing tokens first (due to foreign key)
\App\Models\FcmToken::truncate();

// Then clear existing users
User::truncate();

// Create test users
$users = [
    [
        'name' => 'Admin User',
        'email' => 'admin@test.com',
        'password' => Hash::make('password'), // Password: "password"
        'role' => 'admin'
    ],
    [
        'name' => 'Student Test',
        'email' => 'student@test.com',
        'password' => Hash::make('password'),
        'role' => 'mahasiswa'
    ],
    [
        'name' => 'Dr. Tatang Superman',
        'email' => 'dosen@test.com',
        'password' => Hash::make('password'),
        'role' => 'dosen'
    ]
];

foreach ($users as $userData) {
    $user = User::create($userData);
    echo "✅ Created: {$user->email} (password: password)\n";
}

echo "\n=== USERS CREATED ===\n";
User::select('id', 'name', 'email', 'role')->get()->each(function($user) {
    echo "ID: {$user->id} | {$user->name} | {$user->email} | Role: {$user->role}\n";
});

echo "\nYou can now login with:\n";
echo "- Email: admin@test.com / Password: password\n";
echo "- Email: student@test.com / Password: password\n";
echo "- Email: dosen@test.com / Password: password\n";
