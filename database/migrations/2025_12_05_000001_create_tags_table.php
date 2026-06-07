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
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g., "STEM", "Technology & Innovation", "Survey Research"
            $table->string('slug')->unique(); // e.g., "stem", "technology-innovation", "survey-research"
            $table->enum('category', ['strand', 'topic', 'methodology']); // Category type
            $table->text('description')->nullable(); // Optional description
            $table->integer('usage_count')->default(0); // Real-time count of approved + pending + current
            $table->boolean('is_frozen')->default(false); // Teacher can freeze combinations
            $table->boolean('is_hidden')->default(false); // Teacher can hide tags
            $table->timestamps();

            $table->index('category');
            $table->index('is_frozen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tags');
    }
};
