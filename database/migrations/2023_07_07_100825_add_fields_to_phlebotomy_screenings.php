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
            $table->string('collection_event');
            $table->string('super_soft_collection_exception');
            $table->string('notes')->nullable();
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
            $table->dropColumn('collection_event');
            $table->dropColumn('super_soft_collection_exception');
            $table->dropColumn('notes');
        });
    }
};
