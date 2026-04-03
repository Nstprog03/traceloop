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
        Schema::table('phlebotomy_screenings', function (Blueprint $table) {
            $table->enum('sample_status', ['Pending', 'Positive', 'Negative', 'Destroyed', 'On Hold'])->default('Pending');
        });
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
