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
        Schema::create('research_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_paper_id')->constrained('research_papers')->onDelete('cascade');
            $table->string('title'); // e.g., "RSTF Finalist", "Best Methodology"
            $table->string('icon')->nullable(); // Font Awesome icon class or emoji
            $table->string('color')->default('blue'); // Color: blue, green, purple, gold, red, etc.
            $table->text('description')->nullable(); // Detailed description
            $table->string('organization')->nullable(); // e.g., "Research Science and Technology Foundation"
            $table->date('awarded_date')->nullable(); // When achievement was awarded
            $table->string('award_type')->nullable(); // e.g., "Competition", "Award", "Recognition"
            $table->text('notes')->nullable(); // Additional notes
            $table->foreignId('awarded_by_user_id')->nullable()->constrained('users')->onDelete('set null'); // Who added this achievement
            $table->timestamps();

            // Index for faster queries
            $table->index('research_paper_id');
            $table->index('awarded_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('research_achievements');
    }
};
