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
        Schema::table('question_fields', function (Blueprint $table) {
            $table->unsignedBigInteger('form_id')->nullable()->after('type');
            $table->foreign('form_id')->references('id')->on('forms')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('question_fields', function (Blueprint $table) {
            $table->dropForeign(['form_id']);
            $table->dropColumn(['form_id']);
        });
    }
};
