<?php
namespace App\Services;

use App\Services\ConflictFinder;

class TherapyEngine
{
    /* ------------------------------- STATIC CONFIG ---------------------- */

    /** Default maintenance rates */
    private array $therapyBase = [
        'Insulin'     => 1,
        'Dextrose'     => 0,
        'KCl'         => 0,
        'Heparin'     => 800,
        'Protamine'   => 1,
        'CRRT'        => 150,
        'Tocilizumab' => 0,
        'ABX'         => 0.5,
        'UF_Rate'     => 150,
        'VasoDose'    => 0.001, 
        'Norepi'      => 0.05,
        'HTS'         => 0
    ];

    /** Max safe dose - used only for normalising the chart */
    private array $therapyMax = [
        'Insulin'     => 40,
        'Dextrose'     => 200,
        'KCl'         => 40,
        'Heparin'     => 2000,
        'Protamine'   => 50,
        'CRRT'        => 2000,
        'VasoDose'    => 1.0,
        'UF_Rate'     => 2000,
        'Tocilizumab' => 800,
        'ABX'         => 4,
        'Norepi'      => 1.0,
        'HTS'         => 500
    ];
    protected array $sensorHiLo =  [
        'K'            => ['lo'=>3.0,  'hi'=>7.5],
        'Na'           => ['lo'=>115,  'hi'=>155],
        'IL6'          => ['lo'=>0,    'hi'=>100],
        'Pct'          => ['lo'=>0,    'hi'=>5],
        'Glucose'      => ['lo'=>70,   'hi'=>600],
        'pH'           => ['lo'=>7.0,  'hi'=>7.55],   // narrow range for visual pop
        'antiXa'       => ['lo'=>0,    'hi'=>1.5],
        'SerumLactate' => ['lo'=>0,    'hi'=>5],
        'Creatinine'   => ['lo'=>0.4,  'hi'=>4.0],
        'Platelets'    => ['lo'=>20,   'hi'=>600],
        'INR'          => ['lo'=>0.8,  'hi'=>4.0],
        'PaO2_FiO2'    => ['lo'=>80,   'hi'=>400],
        'Temp'         => ['lo'=>34.0, 'hi'=>40.0],
        'MAP'          => ['lo'=>50,   'hi'=>110],

        // NEW — Cardiovascular sensors
        'HR'           => ['lo'=>40,   'hi'=>180],      // bpm
        'CVP'          => ['lo'=>0,    'hi'=>20],       // mmHg
        'CO'           => ['lo'=>2.0,  'hi'=>8.0],      // L/min

        // NEW — Metabolic labs
        'Bicarbonate'  => ['lo'=>10,   'hi'=>40],       // mmol/L
        'Mg2'          => ['lo'=>1.0,  'hi'=>4.0],      // mg/dL

        // NEW — Renal
        'BUN'          => ['lo'=>5,    'hi'=>80],       // mg/dL
        'UrineOutput'  => ['lo'=>0,    'hi'=>300],      // mL/h

        // NEW — Inflammatory / Immune
        'CRP'          => ['lo'=>0,    'hi'=>300],      // mg/L
        'Ferritin'     => ['lo'=>10,   'hi'=>2000],     // ng/mL
        'D_Dimer'      => ['lo'=>0.0,  'hi'=>5.0],      // mg/L FEU
        'SpO2'         => ['lo'=>70,   'hi'=>100],      // %

        // NEW — Support / House-keeping
        'Hb'           => ['lo'=>5.0,  'hi'=>18.0],     // g/dL
    ];

    /** Snap any raw rate to the nearest slug */
  

    /** Lower value = higher priority */
    private array $hierarchy = [
        'VasoDose'=>0,
        'Norepi'=>0,'KCl'=>1,'HTS'=>1,
        'Heparin'=>2,'Protamine'=>2,
        'Insulin'=>3,'CRRT'=>3,
        'Tocilizumab'=>4,'ABX'=>4
    ];

private array $triggers = [

    /* haemodynamic / electrolytes */
    // 'MAP'        => [[65,  90,  'Norepi']],
    'MAP'        => [
        [55,  null,'VasoDose'],   // escalate if MAP falls <55
        [65,  90,  'Norepi'],     // primary MAP target range
    ],
     'CVP'        => [[null, 12, 'UF_Rate']],          // >12 mmHg → consider UF for overload
    // Optional: drive UF for pulmonary edema picture as well
    'PaO2_FiO2'  => [[200, null, 'UF_Rate']],   
    'K'          => [[3.5, 5.0, 'KCl']],
    'Na'         => [[130, 150, 'HTS']],
    'Glucose'    => [[80,  180, 'Insulin']],
    'pH'         => [[7.20, 7.45, 'CRRT']],
    // 'PaO2_FiO2'  => [[150, null, 'PEEP']],          // <150 → ventilation tweak

    /* anticoagulation / inflammation */
    'antiXa'     => [
        [0.2, 0.8, 'Heparin'],      // keep in range with heparin
        [null, 0.7, 'Protamine'],   // >0.7 → reversal
    ],
    // 'INR'        => [[null, 1.5, 'FFP']],           // >1.5 coagulopathy
    'IL6'        => [[null, 50, 'Tocilizumab']],
    'Pct'        => [[null, 2,  'ABX']],              // >2 ng/mL sepsis flag

    /* renal / metabolic */
    'Creatinine' => [[null, 2.0, 'CRRT']],            // >2 mg/dL → renal support
    // 'SerumLactate'=>[[null, 2.0, 'FluidBolus']],   // >2 mmol/L → perfusion issue

    /* haematology */
    // 'Platelets'  => [[50, null, 'PlateletTx']],    // <50 ×10⁹/L → transfuse

    /* misc */
    // 'Temp'       => [[null, 38.5, 'Antipyretic']], // >38.5 °C → fever control
];

private array $triggers_lite = [

    /* haemodynamic */
    'MAP' => [
        [65, 90, 'Norepi'],   // keep MAP in 65–90 with norepinephrine
    ],

    /* electrolytes */
    'K' => [
        [3.5, 4.5, 'KCl'],    // KCl loop to avoid insulin-induced hypokalaemia
    ],

    /* glucose loop */
    'Glucose' => [
        // Hyperglycaemia arm: insulin micro-dosing loop
        [80, 180, 'Insulin'],

        // Hypoglycaemia rescue: dextrose pump
        // (example ranges – adjust to your real logic)
        [null, 70, 'Dextrose'], // if Glucose <70 → drive D10/D50W
    ],
];
public function computeDoses(array $labs, $vitals, bool $lite = false): array
{
    $readings = array_merge($labs, $vitals?? []);
    $cand = [];
    $therapyArray = [];
    $activeTriggers = $lite ? $this->triggers_lite : $this->triggers;
    foreach ($activeTriggers as $param => $rules) {
        if (!isset($readings[$param])) continue;

        $v = $readings[$param]['value'];

        foreach ($rules as [$lo, $hi, $tx]) {
            $breach = ($lo !== null && $v < $lo) || ($hi !== null && $v > $hi);
            
            if (!$breach) continue;
            $delta = ($lo !== null && $v < $lo) ? $lo - $v : $v - $hi;
            $cand[] = [
                'therapy' => $tx,
                'delta'   => $delta,
                'sev'     => abs($delta),
                'value'   => $v,
                'param'   => $param,
            ];
        }             
    }

    // \Log::info('before upsort conflict detect',[$cand]);
    usort($cand, function ($a, $b) {
        return ($this->hierarchy[$a['therapy']] ?? PHP_INT_MAX)
        <=> ($this->hierarchy[$b['therapy']] ?? PHP_INT_MAX)
        ?: $b['sev'] <=> $a['sev'];
    });
// \Log::info('after upsort conflict detect',[$cand]);
    $out = [];
    foreach ($cand as $c) {
        $t = $c['therapy'];
        if (isset($out[$t])) continue; // only one entry per therapy

        $base = $this->therapyBase[$t] ?? 0;
        $computed = [
            'rate'    => $this->doseAdjust($t, $c['delta'], $base),
            'reason'  => $c['delta'] < 0 ? 'low' : 'high',
            'therapy' => $t,
        ];

        $out[$t] = $computed;

        // keep a per-parameter list in case multiple rules fire (e.g., antiXa)
        $therapyArray[$c['param']][] = $computed;
    }

    // 🔍 Run conflict detection per reading, for each therapy that touched that parameter
    foreach ($readings as $name => $value) {
        $payloads = $therapyArray[$name] ?? [];
        if (!$payloads) continue;

        $conflictFinder = new ConflictFinder();
        foreach ($payloads as $therapypayload) {
            $conflictFinder->detectRealtime(
                ['name' => $name, 'value' => $value['value'], 'id' => $value['id']],
                $therapypayload
            );
        }
    }

    return $out;
}
    public function computeDosesLiteFromLabs(array $labs): array
    {
        return $this->computeDoses($labs, [], true);
    }
    /** Normalise rate into % of max safe dose */
    public function normaliseRate(string $therapy, float $rate): float
    {
        $m = $this->therapyMax[$therapy] ?? 1;
        return round($rate / $m * 100, 1);
    }

    /** Expose trigger ranges for UI (e.g. thresholds) */
    public function getDisplayRanges(): array
    {
        $map=[];
        foreach($this->triggers as $p=>$q) {
            foreach ($q as $pv=>[$lo,$hi,$t]) {
                $map[$t] = ['lo'=>$lo,'hi'=>$hi];
            }
        }
        array_merge($map, $this->sensorHiLo); // add MAP target
        return $map;
    }

    /** Expose max safe doses */
    public function getTherapyMax(): array
    {
        return $this->therapyMax;
    }

    /** Expose base values */
    public function getTherapyBase(): array
    {
        return $this->therapyBase;
    }

    /* -------------------------- INTERNAL -------------------------------- */

    private function doseAdjust(string $t, float $d, float $b): float
    {
        $g = match($t){
            'VasoDose'=>0.01,
            'Norepi'  =>0.03,
            'KCl'     =>5,
            'HTS'     =>1.5,
            'Heparin' =>200,
            'Protamine'=>10,
            'Insulin' =>0.5,
            'CRRT'    =>20,
            default   =>1
        };
        // keep microdoses — three decimals
        return max(0, round($b + $g*$d, 3));
    }
	
	public function applyRule($rule)
	{
		$rate = $this->calculateRate($rule);
		\App\Models\TherapyReading::create([
			'therapy' => $rule->conflictGroup,
			'rate' => $rate,
			'measured_at' => now(),
		]);
	}

	public function getCurrentSnapshot(): array
	{
		return [
			'MAP' => rand(60, 90),
			'SVV' => rand(8, 14),
			'Glucose' => rand(90, 130),
			'CRP' => rand(10, 30),
		];
	}
}
