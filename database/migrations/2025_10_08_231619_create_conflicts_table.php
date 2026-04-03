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
        Schema::create('conflicts', function (Blueprint $table) {
			$table->id();
			$table->string('kind');                 // therapy_conflict | drug_guard | sensor_conflict
			$table->string('severity');             // critical | soft | warning
			$table->string('scope')->nullable();
			$table->text('reason')->nullable();
			$table->json('orders')->nullable();     // store related orders/actions
			$table->text('resolution')->nullable();
			$table->unsignedBigInteger('sensor_reading_id')->nullable();
			$table->foreign('sensor_reading_id')
				  ->references('id')->on('sensor_readings')
				  ->onDelete('set null');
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
        Schema::dropIfExists('conflicts');
    }
};
