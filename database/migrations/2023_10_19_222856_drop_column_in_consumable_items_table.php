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
            $table->dropColumn('needle_lot_number');
            $table->dropColumn('AC_lot_number');
            $table->dropColumn('saline_lot_number');
            $table->dropColumn('fenwal_kit_lot_number');
            $table->dropColumn('bottle_lot_number');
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
            //
        });
    }
};
