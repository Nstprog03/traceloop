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
        Schema::create('donor_collections', function (Blueprint $table) {
            $table->id();
            $table->string('type')->comment('1 ATYA,2 SPE, 3 Both')->nullable();
            $table->string('bowl')->nullable();
            $table->string('harness')->nullable();
            $table->string('plasma_container')->nullable();
            $table->string('ac')->nullable();
            $table->string('saline_lot_number')->nullable();
            $table->date('expired_at')->nullable();
            $table->unsignedBigInteger('donor_id')->nullable();
            $table->foreign('donor_id')->references('id')->on('donors')->onDelete('cascade');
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
        Schema::dropIfExists('donor_collections');
    }
};
