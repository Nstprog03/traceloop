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
        Schema::table('donor_sample_masters', function (Blueprint $table) {
            $table->string('status')->comment('1 pending,2 confirmed,3 in manifest, 4 pending shippment,5 in manifest shipped,6 inventory')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('donor_sample_masters', function (Blueprint $table) {
            $table->string('status')->comment('1 pending,2 confirmed,3 in manifest, 4 pending shippment,5 in manifest shipped')->nullable()->change();
        });
    }
};
