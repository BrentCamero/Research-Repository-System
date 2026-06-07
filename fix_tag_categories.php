<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "============================================\n";
echo "   FIXING TAG CATEGORIES\n";
echo "============================================\n\n";

try {
    DB::beginTransaction();
    
    // Set category for all tags
    // Strand tags keep their category
    $strandTags = ['ABM', 'GAS', 'HUMSS', 'STEM', 'TVL'];
    
    DB::table('tags')
        ->whereIn('name', $strandTags)
        ->update(['category' => 'strand']);
    
    echo "✅ Set strand tags category\n";
    
    // All other tags should be 'topic'
    DB::table('tags')
        ->whereNotIn('name', $strandTags)
        ->update(['category' => 'topic']);
    
    echo "✅ Set topic tags category\n";
    
    DB::commit();
    
    // Show final list
    $allTags = DB::table('tags')->orderBy('name')->get();
    echo "\nUpdated Tag List:\n\n";
    foreach($allTags as $tag) {
        echo "- " . $tag->name . " (" . $tag->category . ")\n";
    }
    
    echo "\n✅ Tag categories fixed!\n";
    
} catch (\Exception $e) {
    DB::rollBack();
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n============================================\n";
?>
