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
            $table->binary('form_content')->nullable()->comment("Form Content")->after('input');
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
            $table->dropColumn(['form_content']);
        });
    }
};
