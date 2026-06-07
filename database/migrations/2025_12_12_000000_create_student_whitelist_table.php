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
        Schema::create('student_whitelist', function (Blueprint $table) {
            $table->id();
            $table->char('lrn', 12)->unique()->comment('12-digit Learner Reference Number');
            $table->string('full_name')->comment('Student full name');
            $table->string('section')->comment('Student section/class');
            $table->string('grade_level')->nullable()->comment('Optional: Grade level');
            $table->string('strand')->nullable()->comment('Optional: Strand');
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('added_by')->comment('Teacher ID who added the student');
            $table->boolean('is_active')->default(true)->comment('Whether student can still register');
            $table->timestamp('added_at')->useCurrent();
            $table->timestamps();

            // Foreign keys
            $table->foreign('school_id')->references('id')->on('schools')->onDelete('cascade');
            $table->foreign('added_by')->references('id')->on('users')->onDelete('cascade');

            // Indexes for performance
            $table->index('lrn');
            $table->index('school_id');
            $table->index('added_by');
            $table->index(['school_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_whitelist');
    }
};
