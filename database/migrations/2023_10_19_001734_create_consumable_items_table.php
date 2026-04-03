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
        Schema::create('consumable_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('needle_lot_number')->nullable();
            $table->unsignedBigInteger('AC_lot_number')->nullable();
            $table->unsignedBigInteger('saline_lot_number')->nullable();
            $table->unsignedBigInteger('fenwal_kit_lot_number')->nullable();
            $table->unsignedBigInteger('bottle_lot_number')->nullable();
            $table->unsignedBigInteger('limits')->nullable();
            $table->unsignedBigInteger('total_used')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('consumable_items');
    }
};
