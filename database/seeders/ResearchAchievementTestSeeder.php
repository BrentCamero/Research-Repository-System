<?php

namespace Database\Seeders;

use App\Models\ResearchPaper;
use App\Models\ResearchAchievement;
use App\Models\User;
use Illuminate\Database\Seeder;

class ResearchAchievementTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first approved research paper
        $research = ResearchPaper::where('status', 'approved')->first();
        
        if (!$research) {
            $this->command->info('No approved research papers found. Please approve a research paper first.');
            return;
        }

        // Get a teacher or admin user to award the achievement
        $awardedBy = User::whereIn('role', ['teacher', 'admin', 'superadmin'])->first();
        
        if (!$awardedBy) {
            $this->command->info('No teacher or admin found to award achievements.');
            return;
        }

        // Create test achievements
        $achievements = [
            [
                'research_paper_id' => $research->id,
                'title' => 'RSTF Finalist',
                'icon' => 'trophy',
                'color' => 'gold',
                'description' => 'Selected as a finalist in the Regional Science and Technology Fair',
                'organization' => 'RSTF',
                'awarded_date' => now()->subMonths(2),
                'award_type' => 'competition',
                'notes' => 'Outstanding research achievement',
                'awarded_by_user_id' => $awardedBy->id,
            ],
            [
                'research_paper_id' => $research->id,
                'title' => 'Best Presentation',
                'icon' => 'star',
                'color' => 'blue',
                'description' => 'Best presentation award for clear communication of research findings',
                'organization' => 'School Science Fair',
                'awarded_date' => now()->subMonths(1),
                'award_type' => 'recognition',
                'notes' => 'Excellent presentation skills demonstrated',
                'awarded_by_user_id' => $awardedBy->id,
            ],
            [
                'research_paper_id' => $research->id,
                'title' => 'Publication Ready',
                'icon' => 'rocket',
                'color' => 'purple',
                'description' => 'Research quality meets academic publication standards',
                'organization' => 'Academic Review',
                'awarded_date' => now(),
                'award_type' => 'publication',
                'notes' => 'Recommended for academic journal publication',
                'awarded_by_user_id' => $awardedBy->id,
            ],
        ];

        foreach ($achievements as $achievement) {
            ResearchAchievement::create($achievement);
        }

        $this->command->info('Test achievements created for: ' . $research->title);
        $this->command->info('Research ID: ' . $research->id);
        $this->command->info('Visit the research details page to see the achievements!');
    }
}
