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
            $table->unsignedBigInteger('needle_limits')->nullable();
            $table->unsignedBigInteger('needle_total_used')->nullable();
            $table->unsignedBigInteger('AC_limits')->nullable();
            $table->unsignedBigInteger('AC_total_used')->nullable();
            $table->unsignedBigInteger('saline_limits')->nullable();
            $table->unsignedBigInteger('saline_total_used')->nullable();
            $table->unsignedBigInteger('fenwal_kit_limits')->nullable();
            $table->unsignedBigInteger('fenwal_kit_total_used')->nullable();
            $table->unsignedBigInteger('bottle_limits')->nullable();
            $table->unsignedBigInteger('bottle_total_used')->nullable();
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
            $table->dropColumn('needle_limits');
            $table->dropColumn('needle_total_used');
            $table->dropColumn('AC_limits');
            $table->dropColumn('AC_total_used');
            $table->dropColumn('saline_limits');
            $table->dropColumn('saline_total_used');
            $table->dropColumn('fenwal_kit_limits');
            $table->dropColumn('fenwal_kit_total_used');
            $table->dropColumn('bottle_limits');
            $table->dropColumn('bottle_total_used');
        });
    }
};
