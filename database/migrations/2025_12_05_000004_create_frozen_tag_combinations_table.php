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
        Schema::create('frozen_tag_combinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->onDelete('cascade');
            $table->string('tag_combination'); // JSON or comma-separated: "1,3,5" (tag IDs)
            $table->enum('restriction_level', ['warning', 'restricted', 'hidden'])->default('warning');
            $table->text('reason')->nullable(); // Why teacher froze this combo
            $table->foreignId('frozen_by')->constrained('users')->onDelete('cascade'); // Which teacher froze it
            $table->timestamp('frozen_at');
            $table->timestamps();

            $table->index('school_id');
            $table->index('frozen_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('frozen_tag_combinations');
    }
};
