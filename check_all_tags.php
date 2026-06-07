<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECKING ALL TAGS ===" . PHP_EOL;

$totalTags = \DB::table('research_tags')->count();
echo "Total tags in research_tags table: " . $totalTags . PHP_EOL;

$totalAchievements = \DB::table('research_achievements')->count();
echo "Total achievements in research_achievements table: " . $totalAchievements . PHP_EOL;

echo PHP_EOL . "=== CHECKING TAG ENTRIES ===" . PHP_EOL;
$papersTags = \DB::table('research_tags')
    ->select('research_paper_id')
    ->distinct()
    ->count();
echo "Papers with tags: " . $papersTags . PHP_EOL;

if ($totalTags > 0) {
    echo "\nFirst 10 tag entries:" . PHP_EOL;
    \DB::table('research_tags')
        ->join('tags', 'research_tags.tag_id', '=', 'tags.id')
        ->select('research_tags.research_paper_id', 'tags.name')
        ->limit(10)
        ->get()
        ->each(function($item) {
            echo "  Paper " . $item->research_paper_id . " - Tag: " . $item->name . PHP_EOL;
        });
}

echo PHP_EOL . "=== CHECKING ACHIEVEMENTS ===" . PHP_EOL;
$papersAchievements = \DB::table('research_achievements')
    ->select('research_paper_id')
    ->distinct()
    ->count();
echo "Papers with achievements: " . $papersAchievements . PHP_EOL;
