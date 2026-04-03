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
        Schema::create('form_submission_data', function (Blueprint $table) {
            $table->unsignedBigInteger('form_submissions_id');
            $table->unsignedBigInteger('form_id');
            $table->string('field_id');
            $table->string('field_name')->nullable()->default(null);
            $table->string('field_type')->nullable()->default(null);
            $table->text('field_value')->nullable()->default(null);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('form_submission_data');
    }
};
