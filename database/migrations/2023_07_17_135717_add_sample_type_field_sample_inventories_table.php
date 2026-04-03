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
            $table->string('sample_type')->comment('1 SPE ,2 ATYA, 3 Both')->nullable();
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
            $table->dropColumn('sample_type');
         });
    }
};
