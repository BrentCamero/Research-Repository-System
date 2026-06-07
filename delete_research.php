<?php

// Load Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ResearchPaper;
use Illuminate\Support\Facades\DB;

echo "============================================\n";
echo "   DELETING ALL RESEARCH PAPERS\n";
echo "============================================\n\n";

// Get count before deletion
$countBefore = ResearchPaper::count();
echo "📊 Research papers before deletion: $countBefore\n\n";

// Delete all research papers
try {
    DB::beginTransaction();
    
    // Delete related records first (to avoid foreign key constraints)
    DB::table('research_views')->delete();
    echo "✅ Deleted all research views\n";
    
    DB::table('research_downloads')->delete();
    echo "✅ Deleted all research downloads\n";
    
    DB::table('research_tags')->delete();
    echo "✅ Deleted all research tags\n";
    
    DB::table('research_achievements')->delete();
    echo "✅ Deleted all research achievements\n";
    
    DB::table('research_papers')->delete();
    echo "✅ Deleted all research papers\n";
    
    DB::commit();
    
    $countAfter = ResearchPaper::count();
    echo "\n📊 Research papers after deletion: $countAfter\n";
    echo "\n✅ All research papers deleted successfully!\n";
    echo "✅ System is now clean and ready for formal data\n";
    
} catch (\Exception $e) {
    DB::rollBack();
    echo "\n❌ Error during deletion: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n============================================\n";
?>
