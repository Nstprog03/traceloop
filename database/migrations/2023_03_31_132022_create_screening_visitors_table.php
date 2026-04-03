<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('screening_visitors', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('donor_id');
            $table->text('visitId')->comment('visitId like: HVST3437489389'); //HVST3437489389
            $table->datetime('visit_datetime'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('screening_visitors');
    }
};
