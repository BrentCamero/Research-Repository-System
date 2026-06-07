<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$teacher = \App\Models\User::where('role', 'teacher')->first();

if (!$teacher) {
    echo "No teacher found\n";
    exit;
}

echo "=== CHECKING RESEARCH PAPERS FOR TEACHER: " . $teacher->name . " ===" . PHP_EOL . PHP_EOL;

echo "PROPOSAL STAGE (pending_proposal):" . PHP_EOL;
$pendingProposals = \App\Models\ResearchPaper::where('proposal_status', 'pending_proposal')
    ->whereHas('user', function($q) use ($teacher) {
        $q->where('school_id', $teacher->school_id);
    })
    ->get();
echo "Count: " . $pendingProposals->count() . PHP_EOL;
foreach ($pendingProposals as $p) {
    echo "  - " . $p->title . " (ID: " . $p->id . ")\n";
}

echo PHP_EOL . "FULL RESEARCH STAGE (pending_final):" . PHP_EOL;
$fullResearch = \App\Models\ResearchPaper::where('proposal_status', 'pending_final')
    ->whereHas('user', function($q) use ($teacher) {
        $q->where('school_id', $teacher->school_id);
    })
    ->get();
echo "Count: " . $fullResearch->count() . PHP_EOL;
foreach ($fullResearch as $p) {
    echo "  - " . $p->title . " (ID: " . $p->id . ")\n";
}

echo PHP_EOL . "FULLY APPROVED (approved):" . PHP_EOL;
$approved = \App\Models\ResearchPaper::where('proposal_status', 'approved')
    ->whereHas('user', function($q) use ($teacher) {
        $q->where('school_id', $teacher->school_id);
    })
    ->get();
echo "Count: " . $approved->count() . PHP_EOL;
foreach ($approved as $p) {
    echo "  - " . $p->title . " (ID: " . $p->id . ")\n";
}

echo PHP_EOL . "=== ALL STATUSES ===" . PHP_EOL;
$allStatuses = \App\Models\ResearchPaper::whereHas('user', function($q) use ($teacher) {
    $q->where('school_id', $teacher->school_id);
})
->select('proposal_status', \DB::raw('COUNT(*) as count'))
->groupBy('proposal_status')
->get();

foreach ($allStatuses as $stat) {
    echo $stat->proposal_status . ": " . $stat->count . PHP_EOL;
}
