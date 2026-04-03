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
            $table->string('visitId')->nullable();
            $table->unsignedBigInteger('send_to_nurse')->nullable();
            $table->foreign('send_to_nurse')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedBigInteger('send_to_qa')->nullable();
            $table->foreign('send_to_qa')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedBigInteger('send_to_cmo')->nullable();
            $table->foreign('send_to_cmo')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');

            $table->string('notes_by_nurse')->nullable();
            $table->string('notes_by_qa')->nullable();
            $table->string('notes_by_cmo')->nullable();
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
            $table->dropColumn('visitId');
            $table->dropColumn('send_to_nurse');
            $table->dropColumn('send_to_qa');
            $table->dropColumn('send_to_cmo');
            $table->dropColumn('notes_by_nurse');
            $table->dropColumn('notes_by_qa');
            $table->dropColumn('notes_by_cmo');
        });
    }
};
