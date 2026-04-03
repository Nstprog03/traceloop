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
        Schema::table('consumable_items', function (Blueprint $table) {
            $table->string('phlebotomy_fields')->after('id')->nullable();
            $table->unsignedBigInteger('number')->after('phlebotomy_fields')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('consumable_items', function (Blueprint $table) {
            $table->dropColumn('phlebotomy_fields');
            $table->dropColumn('number');
        });
    }
};
