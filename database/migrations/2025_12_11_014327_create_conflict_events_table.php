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
        // database/migrations/…_create_conflict_events_table.php
        Schema::create('conflict_events', function (Blueprint $t) {
            $t->bigIncrements('id');
            $t->foreignId('conflict_id')->constrained('conflicts')->cascadeOnDelete();
            $t->foreignId('sensor_reading_id')->nullable()->index();
            $t->foreignId('lab_reading_id')->nullable()->index();
            $t->string('reason');
            $t->timestamp('occurred_at');
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('conflict_events');
    }
};
