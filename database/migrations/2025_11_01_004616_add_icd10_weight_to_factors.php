<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('factors', function (Blueprint $table) {
            $table->decimal('icd10_weight', 5, 2)
                  ->default(1.00)
                  ->comment('multiplicative weight derived from ICD-10 severity tables');
        });
    }

    public function down(): void
    {
        Schema::table('factors', fn (Blueprint $t) => $t->dropColumn('icd10_weight'));
    }
};
