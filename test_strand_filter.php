<?php

// Test strand filter
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$teacher = \App\Models\User::where('role', 'teacher')->first();
$school = $teacher->school;

echo "=== TEACHER INFO ===" . PHP_EOL;
echo "Teacher: " . $teacher->name . PHP_EOL;
echo "School: " . $school->name . PHP_EOL . PHP_EOL;

echo "=== APPROVED RESEARCH PAPERS ===" . PHP_EOL;
$papers = \App\Models\ResearchPaper::with('user.strand')
    ->where('proposal_status', 'approved')
    ->limit(10)
    ->get();

if ($papers->isEmpty()) {
    echo "No approved papers found." . PHP_EOL;
} else {
    foreach ($papers as $paper) {
        $strand = $paper->user->strand ? $paper->user->strand->name : 'No Strand';
        echo "Title: " . $paper->title . PHP_EOL;
        echo "  Student: " . $paper->user->name . PHP_EOL;
        echo "  Strand: " . $strand . PHP_EOL . PHP_EOL;
    }
}

echo "=== TESTING STRAND FILTER ===" . PHP_EOL;
echo "Testing filter by STEM strand..." . PHP_EOL;
$stemPapers = \App\Models\ResearchPaper::with('user.strand')
    ->where('proposal_status', 'approved')
    ->whereHas('user.strand', function($q) {
        $q->where('name', 'STEM');
    })
    ->get();

echo "Found " . $stemPapers->count() . " STEM papers" . PHP_EOL;

echo "Testing filter by TVL strand..." . PHP_EOL;
$tvlPapers = \App\Models\ResearchPaper::with('user.strand')
    ->where('proposal_status', 'approved')
    ->whereHas('user.strand', function($q) {
        $q->where('name', 'TVL');
    })
    ->get();

echo "Found " . $tvlPapers->count() . " TVL papers" . PHP_EOL;
