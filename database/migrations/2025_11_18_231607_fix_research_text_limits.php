<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // For MySQL - Change critical TEXT columns to LONGTEXT
        if (DB::connection()->getDriverName() === 'mysql') {
            // These are the columns that store large research content
            DB::statement('ALTER TABLE research_papers MODIFY abstract LONGTEXT');
            DB::statement('ALTER TABLE research_papers MODIFY members LONGTEXT NULL');
            DB::statement('ALTER TABLE research_papers MODIFY feedback LONGTEXT NULL');
            
            // Chapter columns that might store large content
            DB::statement('ALTER TABLE research_papers MODIFY chapter1 LONGTEXT NULL');
            DB::statement('ALTER TABLE research_papers MODIFY chapter2 LONGTEXT NULL');
            DB::statement('ALTER TABLE research_papers MODIFY chapter3 LONGTEXT NULL');
            DB::statement('ALTER TABLE research_papers MODIFY chapter4 LONGTEXT NULL');
            DB::statement('ALTER TABLE research_papers MODIFY chapter5 LONGTEXT NULL');
            
            // FIXED: Use backticks for reserved word 'references'
            DB::statement('ALTER TABLE research_papers MODIFY `references` LONGTEXT NULL');
            
            // Note: 'content' column is already LONGTEXT (from previous migration)
        } else {
            // For other databases
            Schema::table('research_papers', function (Blueprint $table) {
                $table->longText('abstract')->change();
                $table->longText('members')->nullable()->change();
                $table->longText('feedback')->nullable()->change();
                $table->longText('chapter1')->nullable()->change();
                $table->longText('chapter2')->nullable()->change();
                $table->longText('chapter3')->nullable()->change();
                $table->longText('chapter4')->nullable()->change();
                $table->longText('chapter5')->nullable()->change();
                $table->longText('references')->nullable()->change();
            });
        }
    }

    public function down()
    {
        if (DB::connection()->getDriverName() === 'mysql') {
            // Revert back to TEXT (if needed)
            DB::statement('ALTER TABLE research_papers MODIFY abstract TEXT');
            DB::statement('ALTER TABLE research_papers MODIFY members TEXT NULL');
            DB::statement('ALTER TABLE research_papers MODIFY feedback TEXT NULL');
            DB::statement('ALTER TABLE research_papers MODIFY chapter1 TEXT NULL');
            DB::statement('ALTER TABLE research_papers MODIFY chapter2 TEXT NULL');
            DB::statement('ALTER TABLE research_papers MODIFY chapter3 TEXT NULL');
            DB::statement('ALTER TABLE research_papers MODIFY chapter4 TEXT NULL');
            DB::statement('ALTER TABLE research_papers MODIFY chapter5 TEXT NULL');
            
            // FIXED: Use backticks for reserved word 'references'
            DB::statement('ALTER TABLE research_papers MODIFY `references` TEXT NULL');
        } else {
            Schema::table('research_papers', function (Blueprint $table) {
                $table->text('abstract')->change();
                $table->text('members')->nullable()->change();
                $table->text('feedback')->nullable()->change();
                $table->text('chapter1')->nullable()->change();
                $table->text('chapter2')->nullable()->change();
                $table->text('chapter3')->nullable()->change();
                $table->text('chapter4')->nullable()->change();
                $table->text('chapter5')->nullable()->change();
                $table->text('references')->nullable()->change();
            });
        }
    }
};