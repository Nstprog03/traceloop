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
    public function up(): void {
        Schema::create('conflict_log', function (Blueprint $t) {
            $t->id();
            $t->string('hash', 64)->index();
            $t->string('kind', 255)->index();
            $t->string('scope', 255)->nullable()->index();
            $t->unsignedBigInteger('sensor_reading_id')->nullable()->index();
            $t->timestamp('created_at')->useCurrent();
        });
    }
    public function down(): void {
        Schema::dropIfExists('conflict_log');
    }
};
