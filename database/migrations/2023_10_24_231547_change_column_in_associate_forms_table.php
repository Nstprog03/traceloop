<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('associate_forms', function (Blueprint $table) {
            $table->text('suitability_notes_by_qa')->nullable()->change();
            $table->text('suitability_notes_by_cmo')->nullable()->change();
            $table->text('notes_by_nurse')->nullable()->change();
            $table->text('notes_by_qa')->nullable()->change();
            $table->text('notes_by_cmo')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('associate_forms', function (Blueprint $table) {
            $table->string('notes_by_nurse')->nullable()->change();
            $table->string('notes_by_qa')->nullable()->change();
            $table->string('notes_by_cmo')->nullable()->change();
            $table->string('suitability_notes_by_qa')->nullable()->change();
            $table->string('suitability_notes_by_cmo')->nullable()->change();
        });
    }
};
