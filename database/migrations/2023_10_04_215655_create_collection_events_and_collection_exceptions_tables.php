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
        Schema::create('collection_events', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('collection_exceptions', function (Blueprint $table) {

            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('collection_event_id')->nullable();
            $table->foreign('collection_event_id')->references('id')->on('collection_events')->onDelete('cascade');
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
        Schema::dropIfExists('collection_events');
        Schema::dropIfExists('collection_exceptions');
    }
};
