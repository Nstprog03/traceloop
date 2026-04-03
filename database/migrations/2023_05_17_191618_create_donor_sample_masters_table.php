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
        Schema::create('donor_sample_masters', function (Blueprint $table) {
            $table->id();
            $table->string('visitId')->nullable();
            $table->text('sample_id')->nullable();
            $table->string('type')->comment('1 VMT,2 NAT,3 ATYA ,4 SPE,5 BACKUP.')->nullable();
            $table->timestamp('collection_date')->useCurrent();
            $table->string('ucn')->nullable();
            $table->string('creation_order')->nullable();
            $table->string('manifest_number')->nullable();
            $table->string('status')->comment('1 pending,2 confirmed,3 in manifest, 4 pending shippment,5 in manifest shipped')->nullable();
            $table->string('lab_result')->nullable();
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
        Schema::dropIfExists('donor_sample_masters');
    }
};
