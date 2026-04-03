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
        Schema::create('schedule_activities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('equipment_id')->nullable();
            $table->foreign('equipment_id')->references('id')->on('equipments')->onDelete('cascade');
            $table->string('activity_name')->nullable();
            $table->string('activity_frequency')->nullable();
            $table->text('what_do_next')->nullable();
            $table->text('last_completed')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->comment('1 READ,2 NOT READ')->default('2')->nullable();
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
        Schema::dropIfExists('schedule_activities');
    }
};
