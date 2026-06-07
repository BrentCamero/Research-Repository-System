<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add approved_usage_count to tags table to track how many approved papers use each tag
        if (!Schema::hasColumn('tags', 'approved_usage_count')) {
            Schema::table('tags', function (Blueprint $table) {
                $table->integer('approved_usage_count')->default(0)->after('usage_count');
            });
        }

        // Create research_similarities table to cache similarity calculations
        if (!Schema::hasTable('research_similarities')) {
            Schema::create('research_similarities', function (Blueprint $table) {
                $table->id();
                $table->foreignId('research_paper_id')->constrained()->onDelete('cascade');
                $table->foreignId('similar_paper_id')->constrained('research_papers')->onDelete('cascade');
                $table->integer('similarity_percentage'); // 0-100
                $table->integer('matching_tags_count');
                $table->timestamps();
                
                // Prevent duplicate similarity records
                $table->unique(['research_paper_id', 'similar_paper_id']);
            });
        }

        // Update research_tag_submissions to track detailed warnings (only add missing columns)
        Schema::table('research_tag_submissions', function (Blueprint $table) {
            if (!Schema::hasColumn('research_tag_submissions', 'duplication_risk')) {
                $table->enum('duplication_risk', ['low', 'moderate', 'high'])->default('low');
            }
        });
    }

    public function down(): void
    {
        Schema::table('research_tag_submissions', function (Blueprint $table) {
            if (Schema::hasColumn('research_tag_submissions', 'duplication_risk')) {
                $table->dropColumn('duplication_risk');
            }
        });

        if (Schema::hasTable('research_similarities')) {
            Schema::dropIfExists('research_similarities');
        }

        Schema::table('tags', function (Blueprint $table) {
            if (Schema::hasColumn('tags', 'approved_usage_count')) {
                $table->dropColumn('approved_usage_count');
            }
        });
    }
};
