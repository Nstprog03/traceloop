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
        Schema::create('physical_screenings', function (Blueprint $table) {
            $table->id();
            $table->text('donor_walk')->nullable();
            $table->text('pupils')->nullable();
            $table->text('former_ears_nose_throat')->nullable();
            $table->text('palpate_scalp')->nullable();
            $table->text('palpate_lymph')->nullable();
            $table->text('rashes')->nullable();
            $table->text('heart_sounds')->nullable();
            $table->text('lungs_upper')->nullable();
            $table->text('upper_quadrants')->nullable();
            $table->text('palpate_abdomen')->nullable();
            $table->text('palpate_liver_spleen')->nullable();
            $table->text('inspect_ankles')->nullable();
            $table->text('review_flip_chart')->nullable();
            $table->text('general_appearance')->nullable();
            $table->text('neurological')->nullable();
            $table->text('psychiatric')->nullable();
            $table->text('donor_walk_note')->nullable();
            $table->text('pupils_note')->nullable();
            $table->text('former_ears_nose_throat_note')->nullable();
            $table->text('palpate_scalp_note')->nullable();
            $table->text('palpate_lymph_note')->nullable();
            $table->text('rashes_note')->nullable();
            $table->text('heart_sounds_note')->nullable();
            $table->text('lungs_upper_note')->nullable();
            $table->text('upper_quadrants_note')->nullable();
            $table->text('palpate_abdomen_note')->nullable();
            $table->text('palpate_liver_spleen_note')->nullable();
            $table->text('inspect_ankles_note')->nullable();
            $table->text('review_flip_chart_note')->nullable();
            $table->text('general_appearance_note')->nullable();
            $table->text('neurological_note')->nullable();
            $table->text('psychiatric_note')->nullable();
            $table->text('visitId')->comment('visitId like: HVST3437489389')->nullable();
            $table->text('status')->comment('If any')->nullable();
            $table->text('payment_account')->nullable();
            $table->text('package_number')->nullable();
            $table->text('ucn')->nullable();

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
        Schema::dropIfExists('physical_screenings');
    }
};
