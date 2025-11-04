<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop existing foreign key first (if any)
            $table->dropForeign(['school_id']);
            
            // Add proper constraint
            $table->foreign('school_id')
                  ->references('id')
                  ->on('schools')
                  ->onDelete('set null'); // This prevents future orphans
        });
        
        // Repeat for other foreign keys if needed
        Schema::table('research_papers', function (Blueprint $table) {
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
