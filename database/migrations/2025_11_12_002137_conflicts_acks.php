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
        Schema::create('conflicts_acks', function (Blueprint $t) {
            $t->id();
            $t->string('kind', 255)->index();
            $t->string('scope', 255)->nullable()->index();
            $t->json('orders')->nullable();          // what was acked
            $t->unsignedBigInteger('acked_by')->nullable()->index();
            $t->timestamp('ack_until')->nullable()->index();
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('conflicts_acks');
        Schema::table('conflicts', function (Blueprint $t) {
            $t->dropIndex(['conflicts_kind_scope_index']);
            $t->dropIndex(['conflicts_created_at_index']);
            $t->dropIndex(['conflicts_sensor_reading_id_index']);
        });
    }
};
