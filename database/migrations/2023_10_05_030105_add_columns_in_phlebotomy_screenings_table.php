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
            Schema::table('phlebotomy_screenings', function (Blueprint $table) {
                $table->unsignedBigInteger('collection_event_id')->nullable();
                $table->foreign('collection_event_id')->references('id')->on('collection_events')->onDelete('cascade');
    
                $table->unsignedBigInteger('collection_exception_id')->nullable();
                $table->foreign('collection_exception_id')->references('id')->on('collection_exceptions')->onDelete('cascade');
            });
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
            $table->dropColumn('collection_event_id');
            $table->dropColumn('collection_exception_id');
        });
    }
};
