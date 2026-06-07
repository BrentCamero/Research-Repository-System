<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\StudentWhitelist;

class SeedWhitelistForSchool3 extends Command
{
    protected $signature = 'whitelist:seed-school3';
    protected $description = 'Seed whitelist for school 3';

    public function handle()
    {
        $this->info('Adding test students for School ID 3...');
        
        $students = [
            ['lrn' => '111111111111', 'name' => 'Alice Johnson', 'section' => '10-A', 'grade' => 'Grade 10', 'strand' => 'STEM'],
            ['lrn' => '222222222222', 'name' => 'Bob Smith', 'section' => '11-B', 'grade' => 'Grade 11', 'strand' => 'ABM'],
            ['lrn' => '333333333333', 'name' => 'Carol Davis', 'section' => '12-C', 'grade' => 'Grade 12', 'strand' => 'HUMSS'],
            ['lrn' => '444444444444', 'name' => 'David Wilson', 'section' => '10-D', 'grade' => 'Grade 10', 'strand' => 'TVL'],
            ['lrn' => '555555555555', 'name' => 'Emma Brown', 'section' => '11-E', 'grade' => 'Grade 11', 'strand' => 'STEM'],
        ];
        
        foreach ($students as $student) {
            $existing = StudentWhitelist::where('lrn', $student['lrn'])->where('school_id', 3)->exists();
            
            if (!$existing) {
                StudentWhitelist::create([
                    'lrn' => $student['lrn'],
                    'full_name' => $student['name'],
                    'section' => $student['section'],
                    'grade_level' => $student['grade'],
                    'strand' => $student['strand'],
                    'school_id' => 3,
                    'added_by' => 51, // Ms. Olivia Smith
                    'is_active' => true,
                ]);
                $this->line("✓ Created: {$student['name']} (LRN: {$student['lrn']})");
            } else {
                $this->line("- Skipped: {$student['name']} (already exists)");
            }
        }
        
        $this->info('\nWhitelist for School 3:');
        $whitelist = StudentWhitelist::where('school_id', 3)->get();
        foreach ($whitelist as $entry) {
            $this->line("  LRN: {$entry->lrn}, Name: {$entry->full_name}");
        }
        
        $this->info("Total: {$whitelist->count()} students");
    }
}
