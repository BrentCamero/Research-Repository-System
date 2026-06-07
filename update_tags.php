<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "============================================\n";
echo "   UPDATING TAGS - SPLITTING COMBINED ONES\n";
echo "============================================\n\n";

try {
    DB::beginTransaction();
    
    // Delete old combined tags
    $oldTags = [
        'Agriculture & Food',
        'Business & Economics',
        'Culture & Arts',
        'Health & Wellness',
        'Psychology & Behavior',
        'Sports & Recreation',
        'Technology & Innovation',
        'Environment & Sustainability',
        'Education & Learning'
    ];
    
    foreach($oldTags as $tag) {
        DB::table('tags')->where('name', $tag)->delete();
        echo "❌ Deleted: $tag\n";
    }
    
    echo "\n";
    
    // Add new separated tags
    $newTags = [
        'Agriculture',
        'Food',
        'Business',
        'Economics',
        'Culture',
        'Arts',
        'Design',
        'Health',
        'Wellness',
        'Psychology',
        'Behavior',
        'Sports',
        'Recreation',
        'Technology',
        'Innovation',
        'Environment',
        'Sustainability',
        'Education',
        'Learning',
        'Law',
        'Government',
        'Medicine',
        'Healthcare'
    ];
    
    foreach($newTags as $tag) {
        DB::table('tags')->insert([
            'name' => $tag,
            'slug' => \Illuminate\Support\Str::slug($tag),
            'created_at' => now(),
            'updated_at' => now()
        ]);
        echo "✅ Added: $tag\n";
    }
    
    DB::commit();
    
    echo "\n============================================\n";
    echo "✅ Tags updated successfully!\n";
    echo "============================================\n\n";
    
    // Show final list
    $allTags = DB::table('tags')->orderBy('name')->get();
    echo "Final Tag List (" . count($allTags) . " total):\n\n";
    foreach($allTags as $tag) {
        echo "- " . $tag->name . "\n";
    }
    
} catch (\Exception $e) {
    DB::rollBack();
    echo "\n❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n============================================\n";
?>
