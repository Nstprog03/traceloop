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
            $table->string('fields')->after('id')->nullable();
            $table->string('number')->after('fields')->nullable();
            $table->boolean('in_use')->default(0)->after('number')->nullable();
            $table->unsignedBigInteger('total_received')->after('in_use')->nullable();
            $table->unsignedBigInteger('current')->after('total_received')->nullable();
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
            $table->dropColumn('number');
            $table->dropColumn('total_received');
            $table->dropColumn('current');
            $table->dropColumn('fields');
            $table->dropColumn('in_use');
        });
    }
};
