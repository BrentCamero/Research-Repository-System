<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== FIXING PROPOSAL STATUS ===" . PHP_EOL . PHP_EOL;

// Find all papers with the old 'proposal_approved' status and update them
$updated = \DB::table('research_papers')
    ->where('proposal_status', 'proposal_approved')
    ->update(['proposal_status' => 'pending_final']);

echo "Updated " . $updated . " papers from 'proposal_approved' to 'pending_final'" . PHP_EOL;

// Show what we have now
echo PHP_EOL . "=== CURRENT STATUS ===" . PHP_EOL;
$allStatuses = \App\Models\ResearchPaper::select('proposal_status', \DB::raw('COUNT(*) as count'))
    ->groupBy('proposal_status')
    ->get();

foreach ($allStatuses as $stat) {
    echo $stat->proposal_status . ": " . $stat->count . PHP_EOL;
}
