<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('infusion_points', function (Blueprint $table) {
            $table->id();

            // pump timestamp in ms epoch
            $table->unsignedBigInteger('ts');

            $table->string('pump_serial')->nullable();
            $table->string('channel', 4)->nullable();   // A/B
            $table->string('mode', 16)->nullable();     // RUN/ALRM etc
            $table->string('drug_code', 32)->nullable();
            $table->string('alarm_code', 32)->nullable();

            // decimals are better than float for rates
            $table->decimal('rate', 10, 3)->nullable();
            $table->decimal('vtbi', 10, 3)->nullable();

            $table->string('source', 32)->nullable();

            // optional: keep full envelope for debugging/auditing
            $table->json('raw_envelope')->nullable();

            $table->timestamps();

            // helps avoid duplicates if you poll frequently
            $table->unique(['pump_serial', 'channel', 'ts'], 'uniq_pump_channel_ts');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('infusion_points');
    }
};
