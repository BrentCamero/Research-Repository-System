<?php
require 'bootstrap/app.php';

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::where('email', 'dchen@acnhs.edu')->first();

if ($user) {
    $school = \App\Models\School::find($user->school_id);
    echo "Email: " . $user->email . "\n";
    echo "Name: " . $user->name . "\n";
    echo "School ID: " . $user->school_id . "\n";
    echo "School Name: " . ($school ? $school->name : 'Unknown') . "\n";
    echo "Role: " . $user->role . "\n";
    echo "Is Teacher: " . ($user->is_teacher ? 'Yes' : 'No') . "\n";
    echo "Is Student: " . ($user->is_student ? 'Yes' : 'No') . "\n";
} else {
    echo "User not found\n";
}
