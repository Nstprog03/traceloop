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
        \DB::statement("ALTER TABLE `phlebotomy_screenings` CHANGE `sample_status` `sample_status` ENUM('Pending','Positive','Negative', 'Destroyed', 'On Hold') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending';");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('phlebotomy_screenings', function (Blueprint $table) {
            $table->dropColumn('sample_status');
        });
    }
};
