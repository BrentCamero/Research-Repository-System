<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            // Academic Strands (Required - pick 1)
            ['name' => 'STEM', 'category' => 'strand', 'description' => 'Science, Technology, Engineering, Mathematics'],
            ['name' => 'HUMSS', 'category' => 'strand', 'description' => 'Humanities and Social Sciences'],
            ['name' => 'ABM', 'category' => 'strand', 'description' => 'Accountancy, Business, Management'],
            ['name' => 'TVL', 'category' => 'strand', 'description' => 'Technical-Vocational Livelihood'],
            ['name' => 'GAS', 'category' => 'strand', 'description' => 'General Academic Strand'],

            // Research Topics (Choose 2-3)
            ['name' => 'Health & Wellness', 'category' => 'topic', 'description' => 'Medical, mental health, nutrition, fitness studies'],
            ['name' => 'Technology & Innovation', 'category' => 'topic', 'description' => 'Digital tech, AI, software, apps, cybersecurity'],
            ['name' => 'Environment & Sustainability', 'category' => 'topic', 'description' => 'Climate, green energy, waste management, conservation'],
            ['name' => 'Business & Economics', 'category' => 'topic', 'description' => 'Entrepreneurship, finance, marketing, trade'],
            ['name' => 'Education & Learning', 'category' => 'topic', 'description' => 'Teaching methods, curriculum, student performance, online learning'],
            ['name' => 'Culture & Arts', 'category' => 'topic', 'description' => 'Traditions, music, visual arts, literature, heritage'],
            ['name' => 'Community Development', 'category' => 'topic', 'description' => 'Local initiatives, social programs, civic engagement'],
            ['name' => 'Psychology & Behavior', 'category' => 'topic', 'description' => 'Human behavior, mental processes, social dynamics'],
            ['name' => 'Sports & Recreation', 'category' => 'topic', 'description' => 'Athletic performance, fitness trends, sports management'],
            ['name' => 'Agriculture & Food', 'category' => 'topic', 'description' => 'Farming practices, food security, agribusiness'],

            // Methodologies (Choose 1-2)
            ['name' => 'Survey Research', 'category' => 'methodology', 'description' => 'Questionnaires, interviews, data collection from respondents'],
            ['name' => 'Experimental Study', 'category' => 'methodology', 'description' => 'Controlled experiments, hypothesis testing, variables'],
            ['name' => 'Case Study', 'category' => 'methodology', 'description' => 'In-depth analysis of specific cases or organizations'],
            ['name' => 'Data Analysis', 'category' => 'methodology', 'description' => 'Statistical analysis, big data, data mining'],
            ['name' => 'Literature Review', 'category' => 'methodology', 'description' => 'Comprehensive review of existing research and publications'],
        ];

        foreach ($tags as $tagData) {
            Tag::create([
                'name' => $tagData['name'],
                'slug' => Str::slug($tagData['name']),
                'category' => $tagData['category'],
                'description' => $tagData['description'],
                'usage_count' => 0,
                'is_frozen' => false,
                'is_hidden' => false,
            ]);
        }

        $this->command->info('20 tags have been seeded successfully!');
    }
}
