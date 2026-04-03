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
            $table->boolean('is_inspector_present')->nullable()->after('ucn');
            $table->string('medication')->nullable()->after('is_inspector_present');
            $table->string('dosage')->nullable()->after('medication');
            $table->string('frequency')->nullable()->after('dosage');
            $table->datetime('start_date')->nullable()->after('frequency');
            $table->datetime('end_date')->nullable()->after('start_date');
            $table->datetime('followup_date')->nullable()->after('end_date');
            $table->string('deferral_type')->nullable()->after('followup_date');
            $table->string('comments')->nullable()->after('deferral_type');
            $table->boolean('medication_status')->nullable()->after('comments');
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
            $table->dropColumn('is_inspector_present');
            $table->dropColumn('medication');
            $table->dropColumn('dosage');
            $table->dropColumn('frequency');
            $table->dropColumn('start_date');
            $table->dropColumn('end_date');
            $table->dropColumn('followup_date');
            $table->dropColumn('deferral_type');
            $table->dropColumn('comments');
            $table->dropColumn('medication_status');
        });
    }
};
