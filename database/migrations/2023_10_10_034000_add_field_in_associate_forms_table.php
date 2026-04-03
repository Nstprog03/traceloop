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
        Schema::table('associate_forms', function (Blueprint $table) {
            $table->boolean('approve_by_qa')->default(false)->nullable();
            $table->boolean('approve_by_cmo')->default(false)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('associate_forms', function (Blueprint $table) {
            $table->dropColumn('approve_by_qa');
            $table->dropColumn('approve_by_cmo');
        });
    }
};
