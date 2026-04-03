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
            $table->dropColumn('medication');
            $table->dropColumn('dosage');
            $table->dropColumn('frequency');
            $table->dropColumn('start_date');
            $table->dropColumn('end_date');
            $table->dropColumn('followup_date');
            $table->dropColumn('deferral_type');
            $table->dropColumn('comments');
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
            //
        });
    }
};
