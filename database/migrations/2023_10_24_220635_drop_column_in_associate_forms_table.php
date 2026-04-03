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
            $table->dropForeign(['suitability_send_to_doctor']);
            $table->dropColumn('suitability_send_to_doctor');
            $table->dropColumn('suitability_notes_by_doctor');
            $table->dropColumn('suitability_approve_by_doctor');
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
            //
        });
    }
};
