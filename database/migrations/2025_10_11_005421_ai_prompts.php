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
        Schema::create('ai_prompts', function (Blueprint $table) {
			$table->id();
			$table->text('prompt');
			$table->text('result')->nullable();
			$table->string('status')->default('pending');
			$table->timestamp('created_at')->useCurrent();
			$table->timestamp('completed_at')->nullable();
		});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ai_prompts');
    }
};
