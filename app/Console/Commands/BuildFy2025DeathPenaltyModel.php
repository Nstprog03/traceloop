<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class BuildFy2025DeathPenaltyModel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * php artisan cms:build-fy2025-model
     */
    protected $signature = 'cms:build-fy2025-model';

    /**
     * The console command description.
     */
    protected $description = 'Build FY 2025 CMS death & penalty model CSV';

    public function handle(): int
{
    $this->info('Starting FY 2025 model build...');

    // ---------- 0. Paths (adjust if needed) ----------
    $basePath    = storage_path('app/data');  // put all input files here

    // HOSPITAL = hospital-level complications & deaths file
    $pathHosp    = $basePath . '/COMPLICATIONS_AND_DEATHS-HOSPITAL.CSV';

    // NATIONAL = 20-row file (Measure ID, National Rate, ...)
    $pathNat     = $basePath . '/COMPLICATIONS_AND_DEATHS-NATIONAL.CSV';

    $pathHRRP    = $basePath . '/FY2025_HRRP_Supplemental_Data.csv';
    $pathVBP     = $basePath . '/FY2025_Table_16B.csv';
    $pathImpact  = $basePath . '/FY 2025 IPPS FR, CN, and IFC Impact File.xlsx';
    $impactSheet = 'Impact File';  // change if the tab name differs

    // Sanity check
    foreach ([$pathHosp, $pathNat, $pathHRRP, $pathVBP, $pathImpact] as $p) {
        if (! file_exists($p)) {
            $this->error("Missing input file: {$p}");
            return Command::FAILURE;
        }
    }

    // ---------- 1. National mortality measure IDs + rates ----------
    $natRows = $this->loadCsvAsCollection($pathNat);

    $mortNatRows = $natRows->filter(function ($row) {
        $id = $row['Measure ID'] ?? '';
        return is_string($id) && str_starts_with($id, 'MORT_30_');
    });

    $mortIds = $mortNatRows
        ->pluck('Measure ID')
        ->filter()
        ->unique()
        ->values();

    $this->info('Mortality measures found in national file: '.$mortIds->count());

    $nat = $mortNatRows->mapWithKeys(function ($row) {
        $id = $row['Measure ID'] ?? null;
        if (! $id) {
            return [];
        }

        $rate = isset($row['National Rate']) && $row['National Rate'] !== ''
            ? (float) $row['National Rate']
            : null;

        return [$id => $rate];
    });

    // ---------- 2. Hospital-level mortality (ExcessDeaths) ----------
    $hospRaw = $this->loadCsvAsCollection($pathHosp);
    $this->info('Total hospital rows loaded: '.$hospRaw->count());

    $hosp = $hospRaw
        ->filter(fn ($row) => $mortIds->contains($row['Measure ID'] ?? null))
        ->map(function ($row) {
            // CCN from hospital file: "Provider ID" or "Facility ID" or CCN
            $ccn = $row['Provider ID']
                ?? $row['Facility ID']
                ?? $row['CMS Certification Number (CCN)']
                ?? null;

            return [
                'CCN'        => $ccn,
                'MeasureID'  => $row['Measure ID'] ?? null,
                'HospRate'   => isset($row['Score']) ? (float) $row['Score'] : null,
                'Cases'      => isset($row['Denominator']) ? (float) $row['Denominator'] : null,
            ];
        })
        ->filter(fn ($row) => $row['CCN'] && $row['MeasureID'] !== null);

    $this->info('Hospital rows after mortality filter: '.$hosp->count());

    if ($hosp->isEmpty()) {
        $this->warn('No hospital rows matched mortality measures with valid CCN; ExcessDeaths will be 0 for all hospitals.');
    }

    // Attach national rate and compute excess deaths per measure row
    $hosp = $hosp->map(function ($row) use ($nat) {
        $natRate = $nat[$row['MeasureID']] ?? null;
        $row['NatRate'] = $natRate;

        if ($row['HospRate'] === null || $row['Cases'] === null || $natRate === null) {
            $row['Excess'] = 0.0;
        } else {
            $excess = (($row['HospRate'] - $natRate) / 100.0) * $row['Cases'];
            $row['Excess'] = max($excess, 0.0);
        }

        return $row;
    });

    // Sum excess deaths per CCN
    $excessTbl = $hosp
        ->groupBy('CCN')
        ->map(function (Collection $rows, $ccn) {
            $sum = $rows->sum('Excess');
            return [
                'CCN'          => $ccn,
                'ExcessDeaths' => (int) round($sum),
            ];
        })
        ->values();

    $this->info('Hospitals with any mortality data: '.$excessTbl->count());

    // ---------- 3. HRRP factor ----------
    $hrrpRows = $this->loadCsvAsCollection($pathHRRP);

    $hrrp = $hrrpRows
        ->map(function ($row) {
            $ccn = $this->getFirstExisting($row, [
                'Hospital CMS Certification Number',
                'CMS Certification Number (CCN)',
                'CMS Certification Number',
                'Provider Number',
            ]);

            $factor = $this->getFirstExisting($row, [
                'FY 2025 Payment Adjustment Factor',
                'Payment Adjustment Factor',
                'HRR Adjustment Factor',
                'HRRP Payment Adjustment Factor',
            ]);

            return [
                'CCN'         => $ccn,
                'HRRP_Factor' => $factor !== null ? (float) $factor : null,
            ];
        })
        ->filter(fn ($row) => $row['CCN'])
        ->keyBy('CCN');

    $this->info('HRRP hospitals loaded: '.$hrrp->count());

    // ---------- 4. VBP factor (Table 16B) ----------
    $vbpRows = $this->loadVbpTable16B($pathVBP);

    $vbp = $vbpRows
        ->map(function ($row) {
            $ccn = $this->getFirstExisting($row, [
                'CMS Certification Number (CCN)',
                'CMS Certification Number',
                'Provider Number',
            ]);

            $factor = $this->getFirstExisting($row, [
                'Actual FY 2025 Hospital VBP Adjustment Factor',
                'VBP Adjustment Factor',
                'Value-Based Purchasing Adjustment Factor',
            ]);

            return [
                'CCN'        => $ccn,
                'VBP_Factor' => $factor !== null ? (float) $factor : null,
            ];
        })
        ->filter(fn ($row) => $row['CCN'])
        ->keyBy('CCN');

    $this->info('VBP hospitals loaded: '.$vbp->count());

    // ---------- 5. Impact file (Base DRG payments) ----------
    $impactRows = Excel::toCollection(null, $pathImpact, null, \Maatwebsite\Excel\Excel::XLSX);
    $impactSheetCollection = $impactRows->get($impactSheet) ?? $impactRows->first();

    $impact = collect($impactSheetCollection)
        ->map(function ($row) {
            $arr = is_array($row) ? $row : $row->toArray();

            $ccn = $this->getFirstExisting($arr, [
                'Provider Number',
                'CMS Certification Number (CCN)',
                'CMS Certification Number',
            ]);

            $base = $this->getFirstExisting($arr, [
                'Base_Operating_DRG_Payments',
                'Base Operating DRG Payments',
                'Base Operating DRG Payment',
            ]);

            return [
                'CCN'        => $ccn,
                'Base_DRG_$' => $base !== null ? (float) $base : null,
            ];
        })
        ->filter(fn ($row) => $row['CCN'])
        ->keyBy('CCN');

    $this->info('Impact file hospitals loaded: '.$impact->count());

    // ---------- 6. Build master CCN list ----------
    $allCcns = $excessTbl->pluck('CCN')
        ->merge($hrrp->keys())
        ->merge($vbp->keys())
        ->merge($impact->keys())
        ->unique()
        ->filter();

    $master = $allCcns->map(function ($ccn) use ($excessTbl) {
        $exRow = $excessTbl->firstWhere('CCN', $ccn);

        return [
            'CCN'          => $ccn,
            'ExcessDeaths' => $exRow['ExcessDeaths'] ?? 0,
        ];
    });

    // ---------- 7. Merge HRRP, VBP, Impact ----------
    $merged = $master->map(function ($row) use ($hrrp, $vbp, $impact) {
        $ccn = $row['CCN'];

        $h = $hrrp->get($ccn, ['HRRP_Factor' => null]);
        $v = $vbp ->get($ccn, ['VBP_Factor'  => null]);
        $i = $impact->get($ccn, ['Base_DRG_$' => null]);

        $row['HRRP_Factor'] = $h['HRRP_Factor'];
        $row['VBP_Factor']  = $v['VBP_Factor'];
        $row['Base_DRG_$']  = $i['Base_DRG_$'];

        return $row;
    });

    // ---------- 8. Compute penalty & mortality dollars ----------
    $merged = $merged->map(function ($row) {
        $hrrp = $row['HRRP_Factor'] ?? 1.0;
        $vbp  = $row['VBP_Factor']  ?? 1.0;
        $base = $row['Base_DRG_$']  ?? 0.0;

        $combinedFactor   = $hrrp * $vbp;
        $penaltyPct       = 1.0 - $combinedFactor;
        $penaltyDollar    = $penaltyPct * $base;
        $mortalityDollar  = 0.25 * (1.0 - $vbp) * $base;

        // NOTE: CombinedFactor is kept internal, not written to CSV
        $row['HRRP_Factor'] = $hrrp !== null ? round($hrrp, 4) : null;
        $row['VBP_Factor']  = $vbp  !== null ? round($vbp,  4) : null;
        $row['PenaltyPct']  = round($penaltyPct, 4);
        $row['Penalty_$']   = round($penaltyDollar, 0);
        $row['Mortality_$'] = round($mortalityDollar, 0);

        return $row;
    });

    // ---------- 9. Write output CSV (no CombinedFactor column) ----------
    $outputPath  = 'FY2025_DeathPenalty_Model.csv';
    $absolutePath = storage_path('app/'.$outputPath);

    if (! is_dir(dirname($absolutePath))) {
        mkdir(dirname($absolutePath), 0775, true);
    }

    $csv = $this->collectionToCsv($merged, [
        'CCN',
        'ExcessDeaths',
        'HRRP_Factor',
        'VBP_Factor',
        'Base_DRG_$',
        'PenaltyPct',
        'Penalty_$',
        'Mortality_$',
    ]);

    file_put_contents($absolutePath, $csv);

    $this->info("✅ Model built → {$absolutePath} ({$merged->count()} hospitals)");

    return Command::SUCCESS;
}

    /**
     * Load a CSV into a Collection of associative arrays using the header row.
     */
    protected function loadCsvAsCollection(string $path): Collection
    {
        $handle = fopen($path, 'r');
        if (! $handle) {
            return collect();
        }

        $header = null;
        $rows   = [];

        while (($data = fgetcsv($handle)) !== false) {
            if ($header === null) {
                $header = array_map(fn($h) => trim(preg_replace('/^\xEF\xBB\xBF/', '', $h)), $data);
                continue;
            }

            $rows[] = array_combine($header, $data);
        }

        fclose($handle);

        return collect($rows);
    }

    /**
     * Use the first row of a collection as a header row
     * (for Excel datasets that don't preserve headings automatically).
     */
    protected function useFirstRowAsHeader(Collection $rows): Collection
    {
        if ($rows->isEmpty()) {
            return collect();
        }

        $header = $rows->first();
        $dataRows = $rows->slice(1);

        return $dataRows->map(function ($row) use ($header) {
            $assoc = [];
            foreach ($header as $index => $colName) {
                $assoc[$colName] = $row[$index] ?? null;
            }
            return $assoc;
        });
    }

    /**
     * Convert a collection of associative arrays to CSV string.
     */
    protected function collectionToCsv(Collection $rows, array $columns): string
    {
        $fh = fopen('php://temp', 'r+');

        // header
        fputcsv($fh, $columns);

        foreach ($rows as $row) {
            $line = [];
            foreach ($columns as $col) {
                $line[] = $row[$col] ?? null;
            }
            fputcsv($fh, $line);
        }

        rewind($fh);
        $csv = stream_get_contents($fh);
        fclose($fh);

        return $csv;
    }

    protected function loadVbpTable16B(string $path): Collection
    {
        $handle = fopen($path, 'r');
        if (! $handle) {
            return collect();
        }

        // 1) Skip the title row
        fgetcsv($handle);

        // 2) Read the real header row
        $header = fgetcsv($handle);
        if (! $header) {
            fclose($handle);
            return collect();
        }

        // Clean up header names
        $header = array_map(function ($h) {
            // trim whitespace + remove BOM if present
            $h = preg_replace('/^\xEF\xBB\xBF/', '', $h);
            return trim($h);
        }, $header);

        $rows = [];

        // 3) Read remaining rows
        while (($data = fgetcsv($handle)) !== false) {
            // Skip totally empty lines
            if (! array_filter($data, fn ($v) => $v !== null && $v !== '')) {
                continue;
            }

            // Align data with header
            $rows[] = array_combine($header, $data);
        }

        fclose($handle);

        return collect($rows);
    }

    /**
     * Get the first non-empty value from a list of possible column names.
     */
    protected function getFirstExisting(array $row, array $candidates): ?string
    {
        foreach ($candidates as $name) {
            if (array_key_exists($name, $row) && $row[$name] !== '' && $row[$name] !== null) {
                return $row[$name];
            }
        }
        return null;
    }
}
