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
        Schema::table('research_papers', function (Blueprint $table) {
            // proposal_status and teacher_adviser already added (partial migration)
            // Only add the missing columns:
            
            // Add proposal feedback separate from final feedback
            $table->text('proposal_feedback')->nullable()->after('feedback');
            $table->timestamp('proposal_approved_at')->nullable()->after('proposal_feedback');
            $table->timestamp('final_approved_at')->nullable()->after('proposal_approved_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('research_papers', function (Blueprint $table) {
            $table->dropColumn([
                'proposal_status',
                'teacher_adviser',
                'proposal_feedback',
                'proposal_approved_at',
                'final_approved_at'
            ]);
        });
    }
};
