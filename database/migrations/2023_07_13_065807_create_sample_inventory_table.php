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
        Schema::create('sample_inventories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('donor_id')->nullable();
            $table->foreign('donor_id')->references('id')->on('donors')->onDelete('cascade');
            $table->unsignedBigInteger('phlebotomy_screenings_id')->nullable();
            $table->foreign('phlebotomy_screenings_id')->references('id')->on('phlebotomy_screenings')->onDelete('cascade');
            $table->string('status')->comment('1 Applicant ,2 Qualified, 3 On Hold, 4 Destroy, 5 Defer')->nullable();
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
        Schema::dropIfExists('sample_inventories');
    }
};
