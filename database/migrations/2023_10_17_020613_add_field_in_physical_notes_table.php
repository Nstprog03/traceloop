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
        Schema::table('physical_notes', function (Blueprint $table) {
            $table->unsignedBigInteger('note_type')->nullable();
            $table->foreign('note_type')->references('id')->on('physical_notes_type')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('physical_notes', function (Blueprint $table) {
            $table->dropColumn('note_type');
        });
    }
};
