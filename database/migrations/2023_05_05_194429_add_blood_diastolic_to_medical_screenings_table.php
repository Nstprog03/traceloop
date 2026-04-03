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
        Schema::table('medical_screenings', function (Blueprint $table) {
            $table->text('blood_diastolic')->nullable()->after('visitId');
            $table->text('ucn')->nullable()->after('visitId');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('medical_screenings', function (Blueprint $table) {
            //
        });
    }
};
