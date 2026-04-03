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
        Schema::table('sample_inventories', function (Blueprint $table) {
            $table->string('collected_volume')->nullable();
            $table->string('actual_volume')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sample_inventories', function (Blueprint $table) {
            $table->dropColumn('collected_volume');
            $table->dropColumn('actual_volume');
        });
    }
};
