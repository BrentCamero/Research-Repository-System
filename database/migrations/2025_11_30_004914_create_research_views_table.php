<?php
// database/migrations/2025_12_01_000000_create_research_views_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('research_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_paper_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('ip_address', 45);
            $table->string('user_agent')->nullable();
            $table->timestamp('viewed_at');
            
            $table->index(['research_paper_id', 'viewed_at']);
            $table->index('user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('research_views');
    }
};