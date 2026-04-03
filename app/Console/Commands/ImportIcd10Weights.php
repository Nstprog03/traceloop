<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportIcd10Weights extends Command
{
    // php artisan icd10:import storage/app/icd10_weights.csv --column=icd10_code --delimiter=,
    protected $signature = 'icd10:import
        {path : Path to CSV file}
        {--column=icd10_code : Factors table column to match the ICD-10 code}
        {--weight=weight : CSV column name for the weight}
        {--code=code : CSV column name for the ICD-10 code}
        {--delimiter=, : CSV delimiter}
        {--dry-run : Parse and report without writing}';

    protected $description = 'Import ICD-10 weights into factors.icd10_weight';

    public function handle(): int
    {
        $path = base_path($this->argument('path'));
        if (!is_file($path)) {
            $this->error("File not found: {$path}");
            return self::FAILURE;
        }

        $delimiter = $this->option('delimiter');

        $fh = fopen($path, 'r');
        if (!$fh) {
            $this->error("Unable to open file: {$path}");
            return self::FAILURE;
        }

        // Read header
        $header = fgetcsv($fh, 0, $delimiter);
        if (!$header) {
            $this->error('Empty CSV or unreadable header.');
            return self::FAILURE;
        }

        // After reading $header
        $norm = array_map(fn($h) => strtolower(trim((string)$h)), $header);
        $indexOf = function(array $candidates) use ($norm) {
            foreach ($candidates as $c) {
                $i = array_search(strtolower($c), $norm, true);
                if ($i !== false) return $i;
            }
            return false;
        };

        $codeKey   = $this->option('code');     // user-preferred header name
        $weightKey = $this->option('weight');

        $codeIdx   = $indexOf([$codeKey, 'icd10_code', 'code']);
        $weightIdx = $indexOf([$weightKey, 'weight']);

        if ($codeIdx === false || $weightIdx === false) {
            $this->error("CSV must contain headers for code and weight. Looked for: "
                . implode(' | ', [$codeKey, 'icd10_code', 'code'])
                . " and "
                . implode(' | ', [$weightKey, 'weight'])
                . ". Found: " . implode(', ', $header));
            return self::FAILURE;
        }

        $matchColumn = $this->option('column'); // default "icd10_code"
        $dry = $this->option('dry-run');

        $updated = 0; $missing = 0; $rows = 0;

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($fh, 0, $delimiter)) !== false) {
                $rows++;
                // Skip blank lines
                if (count($row) === 1 && trim((string)$row[0]) === '') {
                    continue;
                }

                $code   = trim((string)($row[$codeIdx] ?? ''));
                $weight = trim((string)($row[$weightIdx] ?? ''));

                if ($code === '' || $weight === '' || !is_numeric($weight)) {
                    $missing++;
                    continue;
                }

                if ($dry) {
                    $exists = DB::table('factors')->where($matchColumn, $code)->exists();
                    $exists ? $updated++ : $missing++;
                    continue;
                }

                $count = DB::table('factors')
                    ->where($matchColumn, $code)
                    ->update(['icd10_weight' => (float)$weight]);

                $count ? $updated++ : $missing++;
            }

            $dry ? DB::rollBack() : DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error('Import failed: '.$e->getMessage());
            return self::FAILURE;
        } finally {
            fclose($fh);
        }

        $this->info("Rows read: {$rows}");
        $this->info("Updated:   {$updated}");
        $this->info("No match / invalid: {$missing}");
        $this->info($dry ? 'Dry run only (no changes written).' : 'Import complete.');

        return self::SUCCESS;
    }
}
