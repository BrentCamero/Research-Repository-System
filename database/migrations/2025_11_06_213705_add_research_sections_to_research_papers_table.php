<?php
// database/migrations/2025_01_01_add_research_sections_to_research_papers_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('research_papers', function (Blueprint $table) {
            // Add new section fields
            $table->text('introduction')->nullable()->after('content');
            $table->text('methodology')->nullable()->after('introduction');
            $table->text('results')->nullable()->after('methodology');
            $table->text('discussion')->nullable()->after('results');
            $table->text('conclusion')->nullable()->after('discussion');
        });
    }

    public function down()
    {
        Schema::table('research_papers', function (Blueprint $table) {
            $table->dropColumn(['introduction', 'methodology', 'results', 'discussion', 'conclusion']);
        });
    }
};