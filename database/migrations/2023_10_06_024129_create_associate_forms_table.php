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
        Schema::create('associate_forms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('collection_event_id')->nullable();
            $table->foreign('collection_event_id')->references('id')->on('collection_events')->onDelete('cascade');
            $table->unsignedBigInteger('collection_exception_id')->nullable();
            $table->foreign('collection_exception_id')->references('id')->on('collection_exceptions')->onDelete('cascade');
            $table->unsignedBigInteger('form_id')->nullable();
            $table->foreign('form_id')->references('id')->on('forms')->onDelete('cascade');
            $table->unsignedBigInteger('send_to')->nullable();
            $table->foreign('send_to')->references('id')->on('users')->onDelete('cascade');
            $table->string('form_status')->default('pending')->nullable();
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
        Schema::dropIfExists('associate_forms');
    }
};
