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
        Schema::create('manifests', function (Blueprint $table) {
            $table->id();
            $table->string('manifest_number')->nullable();
            $table->string('total_donors_count')->nullable();
            $table->string('destination')->nullable();
            $table->date('target_shipped_date')->nullable();
            $table->string('bill_of_lading')->nullable();
            $table->string('status')->comment('1 OPEN,2 CLOSE')->nullable();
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
        Schema::dropIfExists('manifests');
    }
};
