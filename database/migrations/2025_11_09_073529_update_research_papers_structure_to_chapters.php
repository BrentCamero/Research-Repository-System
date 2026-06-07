<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('research_papers', function (Blueprint $table) {
            // Rename columns from old structure to chapter structure
            $table->renameColumn('introduction', 'chapter1');
            $table->renameColumn('methodology', 'chapter2');
            $table->renameColumn('results', 'chapter3');
            $table->renameColumn('discussion', 'chapter4');
            $table->renameColumn('conclusion', 'chapter5');
            
            // Add new references column
            $table->text('references')->nullable()->after('chapter5');
        });
    }

    public function down()
    {
        Schema::table('research_papers', function (Blueprint $table) {
            // Reverse the changes
            $table->renameColumn('chapter1', 'introduction');
            $table->renameColumn('chapter2', 'methodology');
            $table->renameColumn('chapter3', 'results');
            $table->renameColumn('chapter4', 'discussion');
            $table->renameColumn('chapter5', 'conclusion');
            
            $table->dropColumn('references');
        });
    }
};