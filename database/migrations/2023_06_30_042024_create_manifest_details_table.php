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
        Schema::create('manifest_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('manifest_id')->nullable();
            $table->foreign('manifest_id')->references('id')->on('manifests')->onDelete('cascade');
            $table->string('visitId')->nullable();
            $table->string('scanned_count')->nullable();
            $table->string('remain_count')->nullable();
            $table->string('ucn')->nullable();
            $table->string('donor_name')->nullable();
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
        Schema::dropIfExists('manifest_details');
    }
};
