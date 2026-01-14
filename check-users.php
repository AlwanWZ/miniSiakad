<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "\n=== USERS IN DATABASE ===\n";
$users = \App\Models\User::select('id', 'name', 'email')->get();
foreach ($users as $user) {
    echo "ID: {$user->id} | Name: {$user->name} | Email: {$user->email}\n";
}

echo "\n=== ENV CONFIGURATION ===\n";
echo "DB_HOST: " . env('DB_HOST') . "\n";
echo "DB_DATABASE: " . env('DB_DATABASE') . "\n";
echo "DB_USER: " . env('DB_USERNAME') . "\n";
echo "DB_PASSWORD: " . (env('DB_PASSWORD') ? 'SET' : 'EMPTY') . "\n";

echo "\n=== AUTH CONFIGURATION ===\n";
echo "AUTH_GUARD: " . config('auth.defaults.guard') . "\n";
echo "AUTH_PROVIDER: " . config('auth.defaults.provider') . "\n";
