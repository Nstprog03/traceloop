<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Icd10WeightService
{
    /** @var Collection<string,float> */
    protected Collection $weights;

    public function __construct(string $csvPath = 'icd10_weights.csv')
    {
        $this->loadWeights($csvPath);
    }

    /**
     * Normalises ICD-10 keys (I21.09  ->  I21_09) and loads to a keyed collection.
     *
     * @throws \RuntimeException when any weight is missing/zero/invalid
     */
    protected function loadWeights(string $path): void
    {
        $abs = storage_path('app/public/icd10_weights.csv'); // absolute path

        if (!is_file($abs)) {
            throw new \RuntimeException("ICD-10 weight table not found at {$abs}");
        }

        $raw = trim((string) file_get_contents($abs));
        if ($raw === '') {
            throw new \RuntimeException("ICD-10 weight table is empty at {$abs}");
        }

        $rows = array_map('str_getcsv', explode("\n", $raw));

        // Was: [$header, ...$data] = $rows;  ← not supported
        $header = array_shift($rows);
        $data   = $rows;

        // Validate header indexes (array_search may return false)
        $codeIdx   = array_search('icd10_code', $header, true);
        $weightIdx = array_search('weight',      $header, true);
        if ($codeIdx === false || $weightIdx === false) {
            throw new \RuntimeException("CSV must contain 'icd10_code' and 'weight' headers");
        }

        $missing = $zeros = $duplicates = [];
        $this->weights = collect();

        foreach ($data as $row) {
            if (!is_array($row) || (!isset($row[$codeIdx]) && !isset($row[$weightIdx]))) {
                continue; // skip blank/bad lines
            }

            $codeRaw   = $row[$codeIdx]   ?? '';
            $weightRaw = $row[$weightIdx] ?? '';

            // Normalise and basic validation before casting
            $code = self::normalise(trim($codeRaw));

            // Treat empty string or non-numeric as "missing"
            if ($code === '' || $weightRaw === '' || !is_numeric($weightRaw)) {
                $missing[] = $code ?: '(empty-code)';
                continue;
            }

            $weight = (float) $weightRaw;

            if ($weight == 0.0) { // allow "0" and "0.0" to count as zero
                $zeros[] = $code;
            }

            if ($this->weights->has($code)) {
                $duplicates[] = $code;
            }

            $this->weights->put($code, $weight);
        }

        if ($missing || $zeros || $duplicates) {
            throw new \RuntimeException(
                "ICD-10 weight table errors → " .
                ($missing    ? 'missing '.implode(',', $missing).' '      : '') .
                ($zeros      ? 'zero '.implode(',', $zeros).' '           : '') .
                ($duplicates ? 'dupes '.implode(',', $duplicates)         : '')
            );
        }
    }

    public static function normalise(string $code): string
    {
        return Str::of($code)->upper()->replace('.', '_')->value();
    }

    public function get(string $code): float
    {
        $key = self::normalise($code);

        return $this->weights[$key]
            ?? throw new \RuntimeException("ICD-10 code {$code} missing from weight table");
    }

    public function all(): Collection
    {
        return $this->weights;
    }
}
