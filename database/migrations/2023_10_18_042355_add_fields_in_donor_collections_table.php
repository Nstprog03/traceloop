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
        Schema::table('donor_collections', function (Blueprint $table) {
            $table->string('fenwal_kit')->nullable();
            $table->string('bottle')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('donor_collections', function (Blueprint $table) {
            $table->dropColumn('fenwal_kit');
            $table->dropColumn('bottle');
        });
    }
};
