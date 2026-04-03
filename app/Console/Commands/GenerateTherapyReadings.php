<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Services\TherapyEngine;
use Carbon\CarbonImmutable;
use App\Models\TherapyReading;
use App\Models\SensorReading;
use App\Models\LabReading;
use App\Services\ConflictFinder;
use App\Models\Patient;


class GenerateTherapyReadings extends Command
{
    // protected $signature = 'therapy:generate {--interval=60}';
    protected $signature = 'therapy:generate {--interval=60} {--file=}';
    protected $description = 'Continuously generate therapy readings and store in DB';

    private TherapyEngine $engine;

    public function __construct(TherapyEngine $engine)
    {
        parent::__construct();
        $this->engine = $engine;
    }

    private array $sensorGapsSec = [
        'Glucose' => 60,
        'K' => 60,
        'Temp'    => 60,
        'MAP'     => 60,
        'SpO2'    => 15,
        'Mg2'     => 14400,
    ];


    protected array $slug = [
        'Insulin'     => 1,       // U/h
        'KCl'         => 5,       // mmol/h
        'Heparin'     => 50,      // U/h
        'Protamine'   => 5,       // mg/h
        'UF_Rate'     => 10,      // mL/h effluent (CRRT)
        'Tocilizumab' => 0.1,     // mg/kg/h
        'ABX'         => 0.25,    // g/h
        'Norepi'      => 0.01,    // µg/kg/min
        'VasoDose'    => 0.001,    // generic vasopressor step
        'HTS'         => 10,      // mL/h
        // keep if referenced elsewhere:
        'CRRT'        => 10,      // mL/h (legacy alias)
    ];

    // Add/complete the rest of the sensors used by your domains
    protected array $sensorHiLo =  [
        // existing
        'K'            => ['lo'=>3.0,  'hi'=>7.5],
        'Na'           => ['lo'=>115,  'hi'=>155],
        'IL6'          => ['lo'=>0,    'hi'=>100],
        'Pct'          => ['lo'=>0,    'hi'=>5],
        'Glucose'      => ['lo'=>70,   'hi'=>600],
        'pH'           => ['lo'=>7.0,  'hi'=>7.55],     // narrow range for visual pop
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

        // NEW — Renal
        'BUN'          => ['lo'=>5,    'hi'=>80],       // mg/dL
        'UrineOutput'  => ['lo'=>0,    'hi'=>300],      // mL/h

        // NEW — Inflammatory / Immune
        'CRP'          => ['lo'=>0,    'hi'=>300],      // mg/L
        'Ferritin'     => ['lo'=>10,   'hi'=>2000],     // ng/mL
        'D_Dimer'      => ['lo'=>0.0,  'hi'=>5.0],      // mg/L FEU

        // NEW — Support / House-keeping
        'Hb'           => ['lo'=>5.0,  'hi'=>18.0],     // g/dL
        'Mg2'          => ['lo'=>1.0,  'hi'=>4.0],      // mg/dL
        'SpO2'         => ['lo'=>70,   'hi'=>100],      // %
    ];

    /** Snap any raw rate to the nearest slug */
    public function snapToSlug(string $therapy, float $raw): float
    {
        $step = $this->slug[$therapy] ?? 1.0;
        if ($raw === 0.0) return 0.0;

        $snapped = round($raw / $step) * $step;

        // If rounding-to-nearest erased a tiny positive value, keep a minimal step
        if ($snapped == 0.0 && $raw > 0.0) {
            $snapped = $step; // e.g., 0.001 for VasoDose
        }
        // normalize to 3 decimals for storage/UI
        return round($snapped, 3);
    }
    public function sensorPct(string $key, float $value): float
    {
        $r = $this->sensorHiLo[$key] ?? null;
        if (!$r) return $value;              // fallback: leave raw
        if($key==='SpO2') {
           return $value;  // SpO2 is already a percentage
        }
        return (($value - $r['lo']) / max(1e-6, $r['hi'] - $r['lo'])) * 100;
    }
   
    public function handle()
    {
        $conflictFinder = new ConflictFinder();
        $interval = (int) $this->option('interval');
        $fileOption = $this->option('file') ?? 'storage/scenarios/all_conflicts_fixed.yaml';
        $scenarioPath = $fileOption;
        if (!file_exists($scenarioPath)) {
            $this->error("Scenario file not found: {$scenarioPath}");
            return;
        }
        // $scenarioPath = base_path('storage/scenarios/all_conflicts_fixed.yaml');
        $loader = new \App\Services\ScenarioLoader($scenarioPath);
        
        $this->info("Running scenario [{$scenarioPath}] every {$interval}s...");
        $smartstop = (bool) config('smartstop.mode', false);

        while (true) {
            $cycleStart = microtime(true);

            $sensor = [];
            $time = now();
            $labs = $loader->current();
            $vitals = ['MAP' => $labs['MAP'] ?? rand(45, 90)];

            foreach (array_merge($labs, $vitals) as $name => $value) {
                if (isset($this->sensorGapsSec[$name])) {

                    $timeLab = CarbonImmutable::now();
                    $gapSeconds = (int) ($this->sensorGapsSec[$name] ?? 60); // default 60s

                    $lastLab = LabReading::where('name', $name)
                        ->latest('measured_at')
                        ->first();

                    $shouldCreateLab = false;

                    if (!$lastLab) {
                        $shouldCreateLab = true;
                    } else {
                        // Compare against the time you're about to write
                        $raw = $lastLab->measured_at;

                        if ($raw instanceof \Carbon\Carbon) {
                            $lastTime = $raw;
                        } else {
                            $lastTime = \Carbon\Carbon::hasFormat($raw, 'Y-m-d H:i:s')
                                ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $raw)
                                : \Carbon\Carbon::createFromFormat('d-m-Y H:i:s', $raw);
                        }

                        $diffSeconds = abs($timeLab->timestamp - $lastTime->timestamp);

                        if ($diffSeconds >= $gapSeconds) {
                            $shouldCreateLab = true;
                        }
                    }

                    if ($shouldCreateLab) {
                        $reading = LabReading::create([
                            'patient_id'  => 6,
                            'name'        => $name,
                            'value'       => $value,
                            'measured_at' => $timeLab,
                            'pct_of_ref'  => $this->sensorPct($name, $value),
                        ]);

                        $labId = $reading->id;

                        $conflictFinder->detectRealtime(
                            ['name' => $name, 'value' => $value, 'id' => null, 'lab_reading_id' => $labId],
                            null
                        );

                        $labsForEngine = [
                            $name => [
                                'value' => $value,
                                'id'    => $labId,
                            ],
                        ];

                        $liteDoses = $this->engine->computeDoses($labsForEngine, [], true);

                        foreach ($liteDoses as $therapy => $dose) {
                            $rawRate = (float) ($dose['rate'] ?? 0);
                            $rate    = $this->snapToSlug($therapy, $rawRate);
                            $reason  = $dose['reason'] ?? 'lab_lite';
                            $norm    = $this->engine->normaliseRate($therapy, $rate);

                            $therapyReading = TherapyReading::create([
                                'therapy'     => $therapy,
                                'rate'        => $rate,
                                'reason'      => $reason,
                                'measured_at' => $timeLab,
                                'normalised'  => $norm,
                            ]);
                        }
                    }
                }
                if(!in_array($name,['SpO2','Mg2','Dextrose'])){
                    $reading = SensorReading::create([
                        'name'        => $name,
                        'value'       => $value,
                        'measured_at' => $time,
                        'pct_of_ref'  => $this->sensorPct($name, $value),
                    ]);
    
                    $id = $reading->id;  
                    $sensor[$name] = ['value' => $value, 'id' => $id];
                }
            }
            // 3️⃣ Compute therapy doses
            $doses = $this->engine->computeDoses($sensor, []);

            // 4️⃣ Store therapy readings
            foreach ($this->engine->getTherapyBase() as $therapy => $unused) {
                $rawRate = (float) ($doses[$therapy]['rate'] ?? 0);
                $rate    = $this->snapToSlug($therapy, $rawRate);
                $reason  = $doses[$therapy]['reason'] ?? null;
                $norm    = $this->engine->normaliseRate($therapy, $rate);

                TherapyReading::create([
                    'therapy'     => $therapy,
                    'rate'        => $rate,
                    'reason'      => $reason,
                    'measured_at' => $time,
                    'normalised'  => $norm,
                ]);

                $gapTherapySeconds = 60;
                $lastTherapyLab = LabReading::where('name', $therapy)
                    ->latest('measured_at')
                    ->first();

                $shouldCreateTherapyLab = false;

                if (!$lastTherapyLab) {
                    $shouldCreateTherapyLab = true;
                } else {
                    // Compare against the time you're about to write
                    $raw = $lastTherapyLab->measured_at;

                    if ($raw instanceof \Carbon\Carbon) {
                        $lastTime = $raw;
                    } else {
                        $lastTime = \Carbon\Carbon::hasFormat($raw, 'Y-m-d H:i:s')
                            ? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $raw)
                            : \Carbon\Carbon::createFromFormat('d-m-Y H:i:s', $raw);
                    }

                    $diffSeconds = abs($time->timestamp - $lastTime->timestamp);

                    if ($diffSeconds >= $gapTherapySeconds) {
                        $shouldCreateTherapyLab = true;
                    }
                }

                if ($shouldCreateTherapyLab) {
                    if ($smartstop) {
                        // SmartStop: store "recommendation" in lab_readings
                         $reading = LabReading::create([
                            'patient_id'        => 6,
                            'name'              => $therapy,
                            'value'             => $rate,
                            'measured_at'       => $time,
                            'pct_of_ref'        => $norm,
                            'is_recommendation' => 1,
                            'source'            => 'smartstop',
                        ]);

                        // Optional: If you want nurse alerts from generator too:
                        // if ($rate > 0) event(new \App\Events\PumpActionRequired('6', "{$therapy}: {$rate} ({$reason})"));

                        continue; // skip normal mode writes
                    }else{

                        $reading = LabReading::create([
                            'patient_id'        => 6,
                            'name'              => $therapy,
                            'value'             => $rate,
                            'measured_at'       => $time,
                            'pct_of_ref'        => $norm,
                            'is_recommendation' => 0,
                            'source'            => 'HL7',
                        ]);
                    }
                    // $this->info( $reading);
                }
            }

            $elapsed = microtime(true) - $cycleStart;

            $this->info("Cycle stored at {$time}");

            // sleep only the remaining time (prevents 2s gaps)
            $sleepFor = $interval - $elapsed;
            if ($sleepFor > 0) {
                usleep((int) round($sleepFor * 1_000_000));
            }
        }
    }

    public function sensorPct1(string $key, float $value, float $hi, float $lo): float
    {
        return (($value - $lo) / max(1e-6, $hi - $lo)) * 100;
    }

    private function randInRange(float $min, float $max, int $precision = 1): float
    {
        // uniform; feel free to swap for gaussian if you want more central clustering
        $val = $min + mt_rand() / mt_getrandmax() * ($max - $min);
        $p   = max(0, $precision);
        return round($val, $p);
    }
}