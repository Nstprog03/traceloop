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
            $table->boolean('is_donor_suitability')->nullable()->after('is_inspector_present');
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
            $table->dropColumn('is_donor_suitability');
        });
    }
};
