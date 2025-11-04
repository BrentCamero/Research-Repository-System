<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. First create independent tables
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
    
        Schema::create('strands', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // STEM, ABM, HUMSS
            $table->timestamps();
        });

        // 2. Then modify users table
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['student', 'teacher', 'superadmin'])->default('student');
            $table->foreignId('school_id')->nullable()->constrained();
            $table->foreignId('strand_id')->nullable()->constrained();
            $table->boolean('is_approved')->default(false);
        });
    
        // 3. Finally create dependent tables
        Schema::create('research_papers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('abstract');
            $table->string('file_path');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('school_id')->constrained()->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->text('feedback')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Reverse order of creation
        Schema::dropIfExists('research_papers');
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropForeign(['strand_id']);
            $table->dropColumn(['role', 'school_id', 'strand_id', 'is_approved']);
        });
        
        Schema::dropIfExists('strands');
        Schema::dropIfExists('schools');
    }
};