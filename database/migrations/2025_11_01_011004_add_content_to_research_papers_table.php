<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('research_papers', function (Blueprint $table) {
            $table->longText('content')->nullable()->after('abstract');
            // We'll keep file_path for the generated PDF
        });
    }

    public function down()
    {
        Schema::table('research_papers', function (Blueprint $table) {
            $table->dropColumn('content');
        });
    }
};