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
            // Add feedback field for full research revisions
            if (!Schema::hasColumn('research_papers', 'full_research_feedback')) {
                $table->text('full_research_feedback')->nullable()->after('feedback');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('research_papers', function (Blueprint $table) {
            if (Schema::hasColumn('research_papers', 'full_research_feedback')) {
                $table->dropColumn('full_research_feedback');
            }
        });
    }
};
