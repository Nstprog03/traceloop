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
            $table->unsignedBigInteger('assign_to_doctor')->nullable();
            $table->foreign('assign_to_doctor')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
            $table->boolean('approve_by_doctor')->default(false)->nullable();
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
            $table->dropColumn('assign_to_doctor');
            $table->dropColumn('approve_by_doctor');
        });
    }
};
