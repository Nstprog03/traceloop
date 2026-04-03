<?php

namespace App\Console\Commands;

use App\Services\Icd10WeightService;
use Illuminate\Console\Command;

class ValidateIcd10Weights extends Command
{
    protected $signature = 'icd10:validate {--file=icd10_weights.csv}';
    protected $description = 'Sanity-check ICD-10 weight table for zeros, nulls, duplicates';

    public function handle(): int
    {
        try {
            new Icd10WeightService($this->option('file'));
            $this->info('ICD-10 weight table looks good ✅');
            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error("❌ ".$e->getMessage());
            return self::FAILURE;
        }
    }
}
