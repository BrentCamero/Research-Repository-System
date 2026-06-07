<?php

namespace App\Console\Commands;

use App\Models\StudentWhitelist;
use App\Models\User;
use Illuminate\Console\Command;

class LinkWhitelistToStudents extends Command
{
    protected $signature = 'whitelist:link-students';
    protected $description = 'Link existing whitelist entries to registered student accounts';

    public function handle()
    {
        $whitelistStudents = StudentWhitelist::whereNull('student_id')->get();
        $updated = 0;
        $notFound = 0;

        foreach ($whitelistStudents as $whitelist) {
            $user = User::where('lrn', $whitelist->lrn)->first();
            if ($user) {
                $whitelist->update(['student_id' => $user->id]);
                $this->info("Updated whitelist for LRN {$whitelist->lrn} with user_id {$user->id}");
                $updated++;
            } else {
                $this->warn("No user found for LRN {$whitelist->lrn}");
                $notFound++;
            }
        }

        $this->info("✓ Linked $updated whitelist entries to student accounts");
        if ($notFound > 0) {
            $this->warn("✗ $notFound whitelist entries had no matching student accounts");
        }
    }
}
