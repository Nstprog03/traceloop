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
        Schema::table('physical_screenings', function (Blueprint $table) {
            $table->boolean('approve_by_doctor')->default(0)->after('medication_status')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('physical_screenings', function (Blueprint $table) {
            $table->dropColumn('approve_by_doctor');
        });
    }
};
