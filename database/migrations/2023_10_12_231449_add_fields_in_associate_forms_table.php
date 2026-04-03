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
            $table->unsignedBigInteger('suitability_send_to_doctor')->nullable();
            $table->foreign('suitability_send_to_doctor')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');

            $table->unsignedBigInteger('suitability_send_to_qa')->nullable();
            $table->foreign('suitability_send_to_qa')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');

            $table->unsignedBigInteger('suitability_send_to_cmo')->nullable();
            $table->foreign('suitability_send_to_cmo')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');

            $table->string('suitability_notes_by_doctor')->nullable();
            $table->string('suitability_notes_by_qa')->nullable();
            $table->string('suitability_notes_by_cmo')->nullable();
            
            $table->boolean('suitability_approve_by_doctor')->default(false)->nullable();
            $table->boolean('suitability_approve_by_qa')->default(false)->nullable();
            $table->boolean('suitability_approve_by_cmo')->default(false)->nullable();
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
            $table->dropColumn('suitability_send_to_doctor');
            $table->dropColumn('suitability_send_to_qa');
            $table->dropColumn('suitability_send_to_cmo');
            $table->dropColumn('suitability_notes_by_doctor');
            $table->dropColumn('suitability_notes_by_qa');
            $table->dropColumn('suitability_notes_by_cmo');
            $table->dropColumn('suitability_approve_by_doctor');
            $table->dropColumn('suitability_approve_by_qa');
            $table->dropColumn('suitability_approve_by_cmo');
        });
    }
};
