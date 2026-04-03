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
        Schema::create('phlebotomy_screenings', function (Blueprint $table) {
            $table->id();
            $table->text('visitId')->comment('visitId like: HVST3437489389')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('phebotomist_name')->nullable();
            $table->string('phebotomist_number')->nullable();
            $table->string('arm_used')->comment('1 Left ,2 Right')->nullable();
            $table->string('spe_atya')->nullable();
            $table->string('program_volume')->comment('Number in mL')->nullable();
            $table->string('collected_volume')->comment('Number in mL')->nullable();
            $table->string('actual_volume')->comment('Number in mL')->nullable();
            $table->string('status')->comment('1 first step before phlebotomy,2 last setp before donation')->nullable();
            $table->string('bleedlabel')->nullable();
            $table->string('needle_lot_number')->nullable();
            $table->string('confirmation')->nullable();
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
        Schema::dropIfExists('phlebotomy_screenings');
    }
};
