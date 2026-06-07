<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\School;

class AssignSchoolToTeachers extends Command
{
    protected $signature = 'teachers:assign-school';
    protected $description = 'Assign default school to teachers without school';

    public function handle()
    {
        $this->info('Checking schools and teachers...');

        $schools = School::all();
        if ($schools->isEmpty()) {
            $this->info('No schools found. Creating default school...');
            $school = School::create(['name' => 'Default School']);
            $this->info("Created: {$school->name} (ID: {$school->id})");
        } else {
            $this->info('Available schools:');
            foreach ($schools as $school) {
                $this->line("  - ID {$school->id}: {$school->name}");
            }
        }

        $defaultSchool = School::first();
        $updated = User::where('role', 'teacher')->whereNull('school_id')->update(['school_id' => $defaultSchool->id]);
        
        $this->info("Updated $updated teachers to school_id = {$defaultSchool->id}");

        $this->info('\nAll teachers:');
        $teachers = User::where('role', 'teacher')->get(['id', 'name', 'email', 'school_id']);
        foreach ($teachers as $teacher) {
            $this->line("  ID {$teacher->id}: {$teacher->name} (School: {$teacher->school_id})");
        }
    }
}
