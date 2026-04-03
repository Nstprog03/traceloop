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
            $table->string('warning_for')->comment('warning for')->after('type');
            $table->string('warning_message')->comment('warning message')->after('type');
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
            $table->dropColumn(['warning_for', 'warning_message']);
        });
    }
};
