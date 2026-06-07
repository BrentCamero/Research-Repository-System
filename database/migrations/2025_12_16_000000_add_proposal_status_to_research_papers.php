<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('research_papers', function (Blueprint $table) {
            // Add proposal_status if it doesn't exist
            if (!Schema::hasColumn('research_papers', 'proposal_status')) {
                $table->string('proposal_status')->nullable()->default('pending_proposal')->after('status');
            }
            
            // Add teacher_adviser if it doesn't exist
            if (!Schema::hasColumn('research_papers', 'teacher_adviser')) {
                $table->string('teacher_adviser')->nullable()->after('proposal_status');
            }
        });

        // Update existing approved papers to have proposal_status = 'approved'
        // This ensures papers that were already approved don't show up as pending
        DB::table('research_papers')
            ->where('status', 'approved')
            ->where(function($query) {
                $query->whereNull('proposal_status')
                      ->orWhere('proposal_status', 'pending_proposal');
            })
            ->update(['proposal_status' => 'approved']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('research_papers', function (Blueprint $table) {
            if (Schema::hasColumn('research_papers', 'proposal_status')) {
                $table->dropColumn('proposal_status');
            }
            
            if (Schema::hasColumn('research_papers', 'teacher_adviser')) {
                $table->dropColumn('teacher_adviser');
            }
        });
    }
};
