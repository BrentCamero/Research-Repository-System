<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\StudentWhitelist;

class CheckWhitelist extends Command
{
    protected $signature = 'whitelist:check {--school_id=}';
    protected $description = 'Check whitelist entries';

    public function handle()
    {
        $schoolId = $this->option('school_id');
        
        $this->info('Checking whitelist entries...');
        
        if ($schoolId) {
            $this->info("Filtering by school_id = $schoolId");
            $whitelist = StudentWhitelist::where('school_id', $schoolId)->get();
        } else {
            $this->info('All whitelist entries:');
            $whitelist = StudentWhitelist::all();
        }
        
        if ($whitelist->isEmpty()) {
            $this->line('No entries found');
        } else {
            foreach ($whitelist as $entry) {
                $this->line("LRN: {$entry->lrn}, Name: {$entry->full_name}, School ID: {$entry->school_id}, Active: {$entry->is_active}");
            }
        }
        
        $this->info("\nGrouped by school:");
        $grouped = StudentWhitelist::all()->groupBy('school_id');
        foreach ($grouped as $sid => $entries) {
            $this->line("School $sid: " . $entries->count() . " students");
        }
    }
}
