<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('research_papers', function (Blueprint $table) {
            $table->foreignId('adviser_id')->nullable()->constrained('users');
        });
    }

    public function down()
    {
        Schema::table('research_papers', function (Blueprint $table) {
            $table->dropForeign(['adviser_id']);
            $table->dropColumn('adviser_id');
        });
    }
};