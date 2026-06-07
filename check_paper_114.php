<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECKING RESEARCH PAPER 114 ===" . PHP_EOL . PHP_EOL;

$paper = \App\Models\ResearchPaper::find(114);

if (!$paper) {
    echo "ERROR: Paper 114 not found!";
    exit;
}

echo "Title: " . $paper->title . PHP_EOL;
echo "Status: " . $paper->status . PHP_EOL;
echo "Proposal Status: " . $paper->proposal_status . PHP_EOL . PHP_EOL;

echo "=== TAGS ===" . PHP_EOL;
echo "Tag count: " . $paper->tags->count() . PHP_EOL;
if ($paper->tags->count() > 0) {
    foreach ($paper->tags as $tag) {
        echo "  - " . $tag->name . " (" . $tag->category . ")" . PHP_EOL;
    }
} else {
    echo "  NO TAGS FOUND" . PHP_EOL;
}

echo PHP_EOL . "=== ACHIEVEMENTS ===" . PHP_EOL;
if (method_exists($paper, 'achievements')) {
    echo "Achievement count: " . $paper->achievements->count() . PHP_EOL;
    if ($paper->achievements->count() > 0) {
        foreach ($paper->achievements as $achievement) {
            echo "  - " . $achievement->title . PHP_EOL;
        }
    } else {
        echo "  NO ACHIEVEMENTS FOUND" . PHP_EOL;
    }
} else {
    echo "  ERROR: Paper model doesn't have achievements relationship" . PHP_EOL;
}

echo PHP_EOL . "=== DATABASE CHECK ===" . PHP_EOL;
$tagsInPivot = \DB::table('research_tags')->where('research_paper_id', 114)->count();
echo "Tags in research_tags table: " . $tagsInPivot . PHP_EOL;

if ($tagsInPivot > 0) {
    $tags = \DB::table('research_tags')
        ->where('research_paper_id', 114)
        ->join('tags', 'research_tags.tag_id', '=', 'tags.id')
        ->get();
    foreach ($tags as $tag) {
        echo "  - " . $tag->name . PHP_EOL;
    }
}

if (method_exists(\App\Models\ResearchPaper::class, 'achievements')) {
    $achievementsInDB = \DB::table('research_achievements')->where('research_paper_id', 114)->count();
    echo "Achievements in DB: " . $achievementsInDB . PHP_EOL;
}
