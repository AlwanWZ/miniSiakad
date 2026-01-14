<?php
// Debug: Check user biodata
$user = \App\Models\User::where('role', 'student')->first();
if ($user) {
    echo "User: " . $user->name . " (ID: " . $user->id . ")\n";
    echo "Date of Birth DB: " . $user->date_of_birth . "\n";
    echo "Gender DB: " . $user->gender . "\n";
    echo "Phone DB: " . $user->phone . "\n";
    echo "Address DB: " . $user->address . "\n\n";
    
    // Try to update
    $user->update([
        'date_of_birth' => '2005-05-15',
        'gender' => 'male',
        'phone' => '081234567890',
        'address' => 'Jl. Test 123'
    ]);
    
    $user->refresh();
    echo "After update:\n";
    echo "Date of Birth: " . $user->date_of_birth . "\n";
    echo "Gender: " . $user->gender . "\n";
    echo "Phone: " . $user->phone . "\n";
    echo "Address: " . $user->address . "\n";
} else {
    echo "No student user found\n";
}
