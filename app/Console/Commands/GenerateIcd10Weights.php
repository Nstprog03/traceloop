<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class GenerateIcd10Weights extends Command
{
    protected $signature =
        'icd10:generate-weights
         {--year=2025 : FY to pull (2025 = codes effective 10/01/24)}
         {--out=storage/app/icd10_weights.csv}
         {--tiers=config/icd10_tiers.php}';

    public function handle(): int
    {
        $year   = $this->option('year');
        $dest   = base_path($this->option('out'));
        $tiers  = require base_path($this->option('tiers'));

        // 1️⃣  fetch the flat-text list from the CDC FTP
        $url = "https://ftp.cdc.gov/pub/health_statistics/nchs/Publications/ICD10CM/$year/icd10cm_codes_$year.txt";
        $this->info("Downloading $url …");
        $txt = Http::timeout(30)->get($url)->body();

        // 2️⃣  build rows
        $rows = [];
        foreach (preg_split('/\r\n|\n|\r/', trim($txt)) as $code) {
            $weight = 0.0;
            foreach ($tiers as $regex => $w) {
                if (preg_match('/^'.$regex.'$/', $code)) { $weight = $w; break; }
            }
            $rows[] = [$code, $weight];
        }

        // 3️⃣  write CSV
        File::put($dest,
            "icd10_code,weight\n".
            collect($rows)->sortBy('0')->map(fn($r)=>implode(',', $r))->join("\n")
        );

        $this->info("✓ Wrote ".count($rows)." codes to $dest");
        return 0;
    }
}
