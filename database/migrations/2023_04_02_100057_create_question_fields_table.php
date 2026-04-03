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
        Schema::create('question_fields', function (Blueprint $table) {
            $table->id();
            $table->string('input')->comment('field name');
            $table->string('slug')->comment('unique key');
            $table->string('name')->comment('field name');
            $table->string('type')->comment('input type');
            $table->text('options')->comment('input options')->nullable();
            $table->string('isOptional')->comment('input is optional');
            $table->unsignedBigInteger('question_id')->nullable();
            $table->foreign('question_id')->references('id')->on('questions')->onDelete('cascade');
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
        Schema::dropIfExists('question_fields');
    }
};
