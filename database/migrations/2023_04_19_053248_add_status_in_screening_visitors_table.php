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
        Schema::table('screening_visitors', function (Blueprint $table) {
            $table->string('status')->default('1')->comment("1-Pending, 2-Inprogress, 3-Complete")->after('donor_id');
            $table->string('slug')->nullable()->comment("Question Category Slug")->after('donor_id');
            $table->string('current_index')->nullable()->comment("Current Question Index")->after('donor_id');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('screening_visitors', function (Blueprint $table) {
            $table->dropColumn(['status','slug','current_index']);
        });
    }
};
