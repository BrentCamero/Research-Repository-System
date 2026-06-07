<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ResearchTagSubmission;
use App\Services\SmartTagService;

class RecalculateTagConflicts extends Command
{
    protected $signature = 'tags:recalculate-conflicts';
    protected $description = 'Recalculate conflict counts for all pending tag submissions';

    public function handle()
    {
        $this->info('Recalculating tag conflict counts...');
        
        $service = new SmartTagService();
        $submissions = ResearchTagSubmission::where('status', 'pending')->get();
        
        $this->info("Found {$submissions->count()} pending submissions");
        
        $bar = $this->output->createProgressBar($submissions->count());
        $bar->start();
        
        foreach ($submissions as $submission) {
            $tagIds = json_decode($submission->tag_combination, true);
            
            // Count conflicts (excluding this user)
            $conflictCount = $service->countConflictingSubmissions(
                $tagIds, 
                $submission->user->school_id, 
                $submission->user_id
            );
            
            $submission->conflict_count = $conflictCount;
            $submission->save();
            
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine();
        
        // Show summary
        $highPriority = ResearchTagSubmission::where('status', 'pending')
            ->where('conflict_count', '>=', 3)
            ->count();
            
        $mediumPriority = ResearchTagSubmission::where('status', 'pending')
            ->where('conflict_count', '>=', 1)
            ->where('conflict_count', '<', 3)
            ->count();
        
        $this->info("Summary:");
        $this->info("  High Priority (3+ conflicts): $highPriority");
        $this->info("  Medium Priority (1-2 conflicts): $mediumPriority");
        $this->info("Done!");
        
        return 0;
    }
}
