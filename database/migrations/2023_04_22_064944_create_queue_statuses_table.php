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
        Schema::create('queue_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('stage')->default('kiosk');
            $table->string('status')->nullable()->comment("
            1 = PENDING_KIOSK_STAGE,
            2 = INPROGRESS_KIOSK_STAGE,
            3 = COMPLETED_KIOSK_STAGE,
            4 = PENDING_MEDICAL_SCREENING_STAGE,
            5 = INPROGRESS_MEDICAL_SCREENING_STAGE,
            6 = COMPLETED_MEDICAL_SCREENING_STAGE,
            7 = PENDING_PHYSICAL_STAGE,
            8 = INPROGRESS_PHYSICAL_STAGE,
            9 = COMPLETED_PHYSICAL_STAGE,
            10 = PENDING_PHLEBOTOMY_STAGE,
            11 = INPROGRESS_PHLEBOTOMY_STAGE,
            12 = COMPLETED_PHLEBOTOMY_STAGE");
            $table->text('visitId')->comment('visitId like: HVST3437489389'); //HVST3437489389
            $table->datetime('visit_datetime');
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
        Schema::dropIfExists('queue_statuses');
    }
};
