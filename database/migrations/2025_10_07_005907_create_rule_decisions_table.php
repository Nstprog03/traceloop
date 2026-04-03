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
        Schema::create('rule_decisions', function (Blueprint $table) {
			$table->id();
			$table->timestamp('timestamp')->useCurrent();
			$table->string('group');              // conflict group, e.g. "IV_PUMP_PROT"
			$table->string('winner');             // e.g. "ANTI_XA"
			$table->json('losers')->nullable();
			$table->json('risk')->nullable();     // { "ANTI_XA": 17.5, "HEPARIN_PROTAMINE": 15.0 }
			$table->string('edge')->nullable();   // reason (priority_over, requires_ok, synergy_with)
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
        Schema::dropIfExists('rule_decisions');
    }
};
