<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('research_tag_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_paper_id')->nullable()->constrained('research_papers')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Student who submitted
            $table->string('tag_combination'); // JSON: ["1", "3", "5"] or comma-separated
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected'])->default('draft');
            $table->integer('similarity_score')->default(0); // 0-100% match with existing papers
            $table->json('similar_papers')->nullable(); // Array of IDs of similar papers
            $table->integer('conflict_count')->default(0); // How many other pending have same tags
            $table->timestamps();

            $table->index('user_id');
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('research_tag_submissions');
    }
};
