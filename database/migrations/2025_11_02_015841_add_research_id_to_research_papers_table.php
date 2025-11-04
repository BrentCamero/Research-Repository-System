<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('research_papers', function (Blueprint $table) {
            $table->string('research_id')->nullable()->unique()->after('id');
            $table->year('research_year')->nullable()->after('research_id');
        });
    }

    public function down()
    {
        Schema::table('research_papers', function (Blueprint $table) {
            $table->dropColumn(['research_id', 'research_year']);
        });
    }
};