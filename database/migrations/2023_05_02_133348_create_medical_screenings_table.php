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
        Schema::create('medical_screenings', function (Blueprint $table) {
            $table->id();
            $table->string('station')->nullable();
            $table->string('CDCS_result')->nullable();
            $table->string('CDCS_data')->nullable();
            $table->text('donor_note')->nullable();
            $table->text('identification')->nullable()->comment('Fingerscan/Full Name Last 4');
            $table->text('impairment_acknowledgement')->nullable()->comment('Impairment Acknowledgement');
            $table->text('appearance_check')->nullable()->comment('Appearance Check');
            $table->text('arm_check')->nullable()->comment('Arm Check');
            $table->text('weight')->nullable()->comment('Weight');
            $table->text('finger_stick_time')->nullable()->comment('Finger Stick Time');
            $table->text('hematocrit')->nullable()->comment('Hematocrit');
            $table->text('total_protein')->nullable()->comment('Total Protein');
            $table->text('blood_pressure')->nullable()->comment('Blood Pressure');
            $table->text('pulse')->nullable()->comment('pulse');
            $table->text('temp')->nullable()->comment('Temp');
            $table->text('visitId')->comment('visitId like: HVST3437489389');
            $table->text('status')->comment('If any');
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
        Schema::dropIfExists('medical_screenings');
    }
};
