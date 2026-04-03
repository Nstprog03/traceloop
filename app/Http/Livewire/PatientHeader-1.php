<?php

namespace App\Http\Livewire;

use Livewire\Component;

class PatientHeader extends Component
{
    public $patient;          // array|model|string (scenario filename)
    public $icd10Codes = [];
    public $showRenal = false;

    protected array $icd10Omega = [
        'I27.0'=>0.40,'I50.1'=>0.60,'I10.3'=>1.00,'I21.4'=>0.75,'J96.0'=>0.70,
        'N17.9'=>0.65,'N18.3'=>0.70,'N18.5'=>0.75,'N18.6'=>0.80,'T38.6X5A'=>0.55,
        'E10.9'=>1.10,'E11.9'=>1.00,'E16.2'=>1.20,'E66.9'=>0.80,
        'E87.1'=>1.20,'E87.5'=>1.15,'E87.2'=>0.85,'E83.42'=>0.90,
        'Z79.01'=>0.70,'D68.32'=>0.60,
        'A41.9'=>1.30,'R65.21'=>1.35,'U07.1'=>0.80,
        'C90.00'=>0.85,'D89.83'=>1.25,
        'F17.210'=>0.60,'Z95.1'=>0.75,
    ];

    protected $listeners = ['toggleRenal' => 'toggleRenal'];
    public string $mode = 'final'; 

   public function mount($patient, $mode = 'final')
    {
        $this->mode = in_array($mode, ['final','peak'], true) ? $mode : 'final';

        if (is_string($patient)) {
            $this->patient = $this->scenarioToPatientDashboard($patient, $this->icd10Omega, $this->mode);
        } else {
            $this->patient = is_array($patient) ? $patient : (array)$patient;
        }
        dd( $this->patient );
        $this->icd10Codes = array_values(array_map(fn($d) => $d['code'] ?? null, $this->patient['dx'] ?? []));
    }
    public function toggleRenal()
    {
        $this->showRenal = !$this->showRenal;
    }

    public function render()
    {
        return view('livewire.patient-header');
    }

    /* ===================== Scenario → Dashboard ===================== */

    // protected function scenarioToPatientDashboard(string $file, array $icd10Omega): array
    // {
    //     $scenario = $this->loadScenarioYaml($file);
    //     $scenario = $this->normalizeScenario($scenario); // <-- NEW: normalize keys & aliases

    //     // If scenario explicitly provides icd10 codes, honor them
    //     if (!empty($scenario['icd10']) && is_array($scenario['icd10'])) {
    //         $dx = array_map(function ($code) use ($icd10Omega) {
    //             return [
    //                 'code'  => $code,
    //                 'label' => $this->icdLabel($code),
    //                 'omega' => number_format($icd10Omega[$code] ?? 1.00, 2),
    //                 'color' => $this->icdColor($code),
    //             ];
    //         }, $scenario['icd10']);
    //         $recs = $this->buildRecommendations($dx, [], $icd10Omega);
    //         $recs = array_slice($recs, 0, 4);

    //         return [
    //             'id'       => $scenario['id'] ?? pathinfo($file, PATHINFO_FILENAME),
    //             'label'    => $scenario['label'] ?? null,
    //             'dx'       => $dx,
    //             'recs'     => $recs,
    //             'scenario' => $scenario,
    //         ];
    //     }

    //     // Otherwise infer from physiology
    //     [$final, $baseline] = $this->computeFinalState($scenario);
    //     $dx   = $this->detectDxFromState($final, $baseline, $icd10Omega);
    //     $recs = $this->buildRecommendations($dx, $final, $icd10Omega);
    //     $recs = array_slice($recs, 0, 4);

    //     return [
    //         'id'       => $scenario['id'] ?? pathinfo($file, PATHINFO_FILENAME),
    //         'label'    => $scenario['label'] ?? null,
    //         'dx'       => $dx,
    //         'recs'     => $recs,
    //         'scenario' => $scenario,
    //     ];
    // }

    protected function computePeakState(array $scenario): array
{
    // start from baseline means
    $state = [];
    foreach (($scenario['baseline'] ?? []) as $k => $stats) {
        $state[$k] = is_array($stats) && array_key_exists('mean',$stats) ? (float)$stats['mean'] : (float)$stats;
    }

    // Define which direction is “worse” for each variable
    $worseIsHigh = ['K','Creatinine','BUN','SerumLactate','HR','CVP','D_Dimer','CRP','Ferritin'];
    $worseIsLow  = ['MAP','Na','pH','Bicarbonate','PaO2_FiO2','UrineOutput','Hb','Platelets'];

    // Seed peak with current state
    $peak = $state;

    $events = $scenario['events'] ?? [];
    usort($events, fn($a,$b) => $this->parseDurationMinutes($a['at']) <=> $this->parseDurationMinutes($b['at']));

    $apply = function(array &$st, array $deltaOrSet, bool $isPlateau) {
        foreach ($deltaOrSet as $k => $v) {
            if (!array_key_exists($k, $st)) $st[$k] = 0.0;
            $st[$k] = $isPlateau ? (float)$v : ((float)$st[$k] + (float)$v);
        }
    };

    $updatePeak = function(array &$peak, array $st) use ($worseIsHigh, $worseIsLow) {
        foreach ($st as $k => $v) {
            if (!array_key_exists($k, $peak)) { $peak[$k] = $v; continue; }
            if (in_array($k, $worseIsHigh, true)) {
                if ($v > $peak[$k]) $peak[$k] = $v;
            } elseif (in_array($k, $worseIsLow, true)) {
                if ($v < $peak[$k]) $peak[$k] = $v;
            } else {
                // default: keep existing
            }
        }
    };

    // Walk events in order, updating state and tracking the worst snapshot
    foreach ($events as $ev) {
        if (!empty($ev['change']))  { $apply($state, $ev['change'],  false); $updatePeak($peak, $state); }
        if (!empty($ev['plateau'])) { $apply($state, $ev['plateau'], true);  $updatePeak($peak, $state); }
    }

    return $peak;
}


    protected function scenarioToPatientDashboard(string $file, array $icd10Omega, string $mode = 'final'): array
{
    $scenario = $this->loadScenarioYaml($file);
    $scenario = $this->normalizeScenario($scenario);

    // If scenario provides explicit ICDs, honor them
    if (!empty($scenario['icd10']) && is_array($scenario['icd10'])) {
        $dx = array_map(fn($code) => [
            'code'  => $code,
            'label' => $this->icdLabel($code),
            'omega' => number_format($icd10Omega[$code] ?? 1.00, 2),
            'color' => $this->icdColor($code),
        ], $scenario['icd10']);

        $recs = array_slice($this->buildRecommendations($dx, [], $icd10Omega), 0, 4);

        return ['id'=>$scenario['id'] ?? pathinfo($file, PATHINFO_FILENAME), 'label'=>$scenario['label'] ?? null, 'dx'=>$dx, 'recs'=>$recs, 'scenario'=>$scenario];
    }

    // Compute FINAL and PEAK states
    [$final, $baseline] = $this->computeFinalState($scenario);
    $peak               = $this->computePeakState($scenario);   // NEW

    // Choose evaluation mode
    $stateForDx = ($mode === 'peak') ? $peak : $final;
    $dx   = $this->detectDxFromState($stateForDx, $baseline, $icd10Omega);
    $recs = array_slice($this->buildRecommendations($dx, $stateForDx, $icd10Omega), 0, 4);

    // Auto-fallback: if final mode produced nothing, try peak
    if ($mode === 'final' && empty($dx)) {
        $dx   = $this->detectDxFromState($peak, $baseline, $icd10Omega);
        $recs = array_slice($this->buildRecommendations($dx, $peak, $icd10Omega), 0, 4);
    }

    return ['id'=>$scenario['id'] ?? pathinfo($file, PATHINFO_FILENAME), 'label'=>$scenario['label'] ?? null, 'dx'=>$dx, 'recs'=>$recs, 'scenario'=>$scenario];
}

    /* ========================= YAML Loader ========================= */

    protected function loadScenarioYaml(string $file): array
    {
        $baseDir = storage_path('scenarios');
        $name    = basename($file);
        $cands   = [
            $baseDir . DIRECTORY_SEPARATOR . $name,
            $baseDir . DIRECTORY_SEPARATOR . preg_replace('/\.(yml|yaml)$/i', '', $name) . '.yaml',
            $baseDir . DIRECTORY_SEPARATOR . preg_replace('/\.(yml|yaml)$/i', '', $name) . '.yml',
        ];

        $path = null;
        foreach ($cands as $p) { if (is_readable($p)) { $path = $p; break; } }
        if (!$path) throw new \RuntimeException("Scenario not found: {$file}");

        if (function_exists('yaml_parse_file')) {
            $data = yaml_parse_file($path);
            if (!is_array($data)) throw new \RuntimeException("Invalid YAML in: {$path}");
            return $data;
        }
        if (class_exists(\Symfony\Component\Yaml\Yaml::class)) {
            return \Symfony\Component\Yaml\Yaml::parse(file_get_contents($path));
        }
        throw new \RuntimeException("No YAML parser available. Install ext-yaml or symfony/yaml.");
    }

    /* ======================= Normalization ========================= */

    protected function normalizeScenario(array $scenario): array
    {
        // alias map for common variants seen in scenarios
        $alias = [
            // electrolytes & acid-base
            'k+' => 'K', 'k' => 'K',
            'na+' => 'Na', 'na' => 'Na',
            'bicarb' => 'Bicarbonate', 'hco3' => 'Bicarbonate',
            'serum lactate' => 'SerumLactate', 'lactate' => 'SerumLactate',
            // gas exchange
            'pao2/fiO2' => 'PaO2_FiO2', 'pao2_fio2' => 'PaO2_FiO2',
            // hemodynamics
            'mean arterial pressure' => 'MAP',
            // misc
            'temperature' => 'Temp',
        ];

        $normKey = function (string $k) use ($alias): string {
            $clean = trim($k);
            $clean = str_replace([' ', '-', '.'], ['', '_', ''], $clean);
            $lower = strtolower($clean);
            if (isset($alias[$lower])) return $alias[$lower];
            // Title-cased canonical names we already use
            return $clean;
        };

        // normalize baseline keys
        if (!empty($scenario['baseline']) && is_array($scenario['baseline'])) {
            $norm = [];
            foreach ($scenario['baseline'] as $k => $v) {
                $norm[$normKey((string)$k)] = $v;
            }
            $scenario['baseline'] = $norm;
        }

        // normalize event variable keys for change/plateau blocks
        if (!empty($scenario['events']) && is_array($scenario['events'])) {
            foreach ($scenario['events'] as &$ev) {
                foreach (['change','plateau'] as $blk) {
                    if (!empty($ev[$blk]) && is_array($ev[$blk])) {
                        $tmp = [];
                        foreach ($ev[$blk] as $k => $v) {
                            $tmp[$normKey((string)$k)] = $v;
                        }
                        $ev[$blk] = $tmp;
                    }
                }
            }
            unset($ev);
        }

        return $scenario;
    }

    /* =================== Timeline / Final State ==================== */

    protected function parseDurationMinutes(string $s): int
    {
        preg_match_all('/(\d+)([hm])/i', $s, $m, PREG_SET_ORDER);
        $mins = 0;
        foreach ($m as $part) {
            $v = (int)$part[1];
            $u = strtolower($part[2]);
            $mins += ($u === 'h') ? $v * 60 : $v;
        }
        return $mins;
    }

    protected function computeFinalState(array $scenario): array
    {
        $curr = [];
        $baselineMeans = [];
        foreach (($scenario['baseline'] ?? []) as $k => $stats) {
            $mean = is_array($stats) && array_key_exists('mean', $stats) ? (float)$stats['mean'] : (float)$stats;
            $baselineMeans[$k] = $mean;
            $curr[$k] = $mean;
        }

        $events = $scenario['events'] ?? [];
        usort($events, fn($a,$b) => $this->parseDurationMinutes($a['at']) <=> $this->parseDurationMinutes($b['at']));

        foreach ($events as $ev) {
            if (!empty($ev['change'])) {
                foreach ($ev['change'] as $k => $v) {
                    // If not in baseline, initialize first so changes apply
                    if (!array_key_exists($k, $curr)) {
                        $curr[$k] = $baselineMeans[$k] ?? 0.0;
                        if (!array_key_exists($k, $baselineMeans)) $baselineMeans[$k] = $curr[$k];
                    }
                    $curr[$k] += (float)$v;
                }
            }
            if (!empty($ev['plateau'])) {
                foreach ($ev['plateau'] as $k => $v) {
                    $curr[$k] = (float)$v; // hard set even if not in baseline
                    if (!array_key_exists($k, $baselineMeans)) {
                        $baselineMeans[$k] = $curr[$k];
                    }
                }
            }
        }

        return [$curr, $baselineMeans];
    }

    /* ===================== DX Detection Logic ====================== */

    protected function detectDxFromState(array $final, array $baseline, array $icd10Omega): array
    {
        $codes = [];

        // Hyperkalemia
        if (isset($final['K']) && (float)$final['K'] >= 5.5) $codes[] = 'E87.5';
        // Hyponatremia
        if (isset($final['Na']) && (float)$final['Na'] < 135) $codes[] = 'E87.1';
        // Acidosis
        $acid = (isset($final['pH']) && (float)$final['pH'] < 7.35) ||
                (isset($final['Bicarbonate']) && (float)$final['Bicarbonate'] < 22);
        if ($acid) $codes[] = 'E87.2';
        // AKI (KDIGO-ish)
        if (isset($final['Creatinine'])) {
            $crBase = isset($baseline['Creatinine']) ? (float)$baseline['Creatinine'] : (float)$final['Creatinine'];
            if ((float)$final['Creatinine'] >= ($crBase + 0.3) || (float)$final['Creatinine'] >= 1.5 * $crBase) $codes[] = 'N17.9';
        }
        // Sepsis / Shock proxies
        $lact = isset($final['SerumLactate']) ? (float)$final['SerumLactate'] : null;
        $map  = isset($final['MAP']) ? (float)$final['MAP'] : null;
        if ($lact !== null && $map !== null) {
            if ($lact >= 4.0 && $map < 65) $codes[] = 'R65.21';
            elseif ($lact >= 2.0)         $codes[] = 'A41.9';
        }

        $codes = array_values(array_unique($codes));

        return array_map(function ($code) use ($icd10Omega) {
            return [
                'code'  => $code,
                'label' => $this->icdLabel($code),
                'omega' => number_format($icd10Omega[$code] ?? 1.00, 2),
                'color' => $this->icdColor($code),
            ];
        }, $codes);
    }

    protected function icdLabel(string $code): string
    {
        $labels = [
            'E87.5'=>'Hyperkalaemia','N17.9'=>'Acute kidney injury','E87.2'=>'Acidosis','E87.1'=>'Hyponatraemia',
            'A41.9'=>'Sepsis','R65.21'=>'Septic shock','I10.3'=>'Essential (primary) hypertension',
        ];
        return $labels[$code] ?? $code;
    }

    protected function icdColor(string $code): string
    {
        $colors = [
            'E87.5'=>'dx-red','N17.9'=>'dx-blue','E87.2'=>'dx-orange','E87.1'=>'dx-teal',
            'A41.9'=>'dx-red-dark','R65.21'=>'dx-red-dark','I10.3'=>'dx-light-blue',
        ];
        return $colors[$code] ?? 'dx-light-blue';
    }

    /* =================== Recommendations Builder =================== */

    protected function buildRecommendations(array $dx, array $final, array $icd10Omega): array
    {
        $has = fn(string $code) => collect($dx)->first(fn($d) => ($d['code'] ?? null) === $code) !== null;

        $recs = [];
        if ($has('E87.5')) {
            $recs[] = ['text'=>'Stabilize myocardium: IV calcium for hyperkalemia','weight'=>$this->weightFromOmega($icd10Omega['E87.5'] ?? 1.00, 3.2),'variant'=>'danger'];
            $recs[] = ['text'=>'Shift K⁺ intracellular: insulin + dextrose (± nebulized albuterol)','weight'=>$this->weightFromOmega($icd10Omega['E87.5'] ?? 1.00, 3.0),'variant'=>'secondary'];
            $recs[] = ['text'=>'Remove K⁺: loop diuretic or dialysis if refractory/oliguric','weight'=>$this->weightFromOmega($icd10Omega['E87.5'] ?? 1.00, 2.7),'variant'=>'warning'];
            $recs[] = ['text'=>'Avoid K⁺-containing fluids and ACEi/ARB temporarily','weight'=>$this->weightFromOmega($icd10Omega['E87.5'] ?? 1.00, 2.3),'variant'=>'info'];
        }
        if ($has('N17.9')) {
            $recs[] = ['text'=>'Dose-adjust renally cleared meds; avoid nephrotoxins','weight'=>$this->weightFromOmega($icd10Omega['N17.9'] ?? 1.00, 2.6),'variant'=>'secondary'];
        }
        if ($has('E87.2')) {
            $recs[] = ['text'=>'Treat acidosis driver; consider bicarbonate if pH ≤ 7.20','weight'=>$this->weightFromOmega($icd10Omega['E87.2'] ?? 1.00, 2.4),'variant'=>'secondary'];
        }
        if ($has('R65.21') || ((float)($final['MAP'] ?? 70) < 65)) {
            $recs[] = ['text'=>'Raise MAP ≥ 65 mmHg (norepinephrine first-line)','weight'=>$this->weightFromOmega($icd10Omega['R65.21'] ?? 1.35, 3.0),'variant'=>'secondary'];
        }
        if ($has('A41.9') || $has('R65.21')) {
            $recs[] = ['text'=>'Obtain cultures; start appropriate antimicrobials early','weight'=>$this->weightFromOmega($icd10Omega['A41.9'] ?? 1.30, 2.8),'variant'=>'secondary'];
        }

        usort($recs, fn($a,$b) => $b['weight'] <=> $a['weight']);
        $uniq = [];
        foreach ($recs as $r) { $uniq[$r['text']] = $r; }
        return array_values($uniq);
    }

    protected function weightFromOmega(float $omega, float $base): string
    {
        return number_format($base * (0.9 + 0.2 * $omega), 1);
    }
}
