<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

$user = User::find(13);
echo "User: " . $user->name . " (NIM: " . $user->nim . ")\n";
echo "KHS Records: " . $user->studentKhs()->count() . "\n\n";

$semesters = $user->studentKhs()->distinct('semester')->pluck('semester')->sort()->reverse();
echo "Semesters: " . implode(", ", $semesters->toArray()) . "\n\n";

foreach ($semesters as $sem) {
    $count = $user->studentKhs()->where('semester', $sem)->count();
    echo "Semester $sem: $count courses\n";
}
