<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIngestSettingsTable extends Migration
{
    public function up()
    {
        Schema::create('ingest_settings', function (Blueprint $table) {
            $table->id();
            $table->string('host')->nullable();
            $table->unsignedInteger('port')->nullable();
            $table->string('site')->nullable();
            $table->string('firmware')->nullable();
            $table->boolean('stream_mode')->default(true);
            $table->json('mock_frames')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ingest_settings');
    }
}
