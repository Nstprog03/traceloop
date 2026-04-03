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
        Schema::table('submitions', function (Blueprint $table) {
            $table->unsignedBigInteger('screening_visitor_id')->nullable()->after('field_id');
            $table->foreign('screening_visitor_id')->references('id')->on('screening_visitors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('submitions', function (Blueprint $table) {
            $table->dropForeign(['screening_visitor_id']);
            $table->dropColumn(['screening_visitor_id']);
        });
    }
};
