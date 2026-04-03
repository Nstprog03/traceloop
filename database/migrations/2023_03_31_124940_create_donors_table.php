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
        Schema::create('donors', function (Blueprint $table) {
            $table->id();
            $table->string('name'); 
            $table->string('status'); 
            $table->string('donorID');  // ( donorID )
            $table->string('salution');  // (Mr. Miss) 
            $table->string('first_name'); 
            $table->string('last_name');  
            $table->string('middle_name'); 
            $table->string('date_of_birth'); 
            $table->string('email'); 
            $table->string('phone');  
            $table->string('address'); 
            $table->string('street');  
            $table->string('zip'); 
            $table->string('ssn_passport_number'); // (this  encrpted into DB with both Way )
            $table->string('doucment');  // SSN/Passport
            $table->string('bio_metric');  
            $table->string('fingare_scan');  
            $table->string('image');  
            $table->string('gender');  // (M/F/O)
            $table->bigInteger('ethnicity_id');  // Forgen Key
            $table->bigInteger('donor_program_id');  // Forgen Key
            $table->bigInteger('language_id');  // Forgen Key
            $table->string('note'); 
            $table->string('nddr_status');  // (pass or fail) if faile  user can't donote
            $table->string('nddr_data');  
            $table->string('created_by'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donors');
    }
};
