<?php

namespace App\Sim;

use Illuminate\Support\Collection;
use App\Sim\SensorContracts\Simulatable;
use App\Models\SensorLog;
use App\Events\SensorUpdate;
use App\Models\BetchModel;
use Carbon\Carbon; // Missing import
use Illuminate\Support\Facades\Log;

final class SensorRegistry
{
    /** @var array<string, array> */
    public array $s3Sensors;
    public array $s4Sensors;
    
    /** @var Collection<int,Simulatable> */
    public Collection $sensors;

    public function __construct()
    {
        $this->s3Sensors = [
             // “cv_fold” will be written by simulateS3Sensors() at runtime
           'cv_fold' => [
               'min' => 0,   'max' => 4,
               'trend' => 'computed'
           ],
           // “agg_dose_l” accumulates all virclr lane pulses
           'agg_dose_l' => [
               'min' => 0,   'max' => 3,
               'trend' => 'computed'
           ],
           // “hold_time_min” starts counting once CV & dose in spec
           'hold_time_min' => [
               'min' => 0,   'max' => 40,
               'trend' => 'computed'
           ],
            'qcmd_df_hz' => [
                'min' => 2.5,
                'max' => 4.5,
                'trend' => 'decreasing',
                'fluctuation' => 0.2
            ],
            'endotoxin_eu' => [
                'min' => 0.02,
                'max' => 0.2,
                'trend' => 'decreasing',
                'fluctuation' => 0.01
            ],
            'orp_mv' => [
                'min' => 180,
                'max' => 250,
                'trend' => 'oscillating',
                'fluctuation' => 5
            ],
            'dose_endo_ml' => [
                'min' => 0,
                'max' => 0.1,
                'trend' => 'single_pulse',
                'pulse_at' => 900 // at 15 minutes
            ],
            'dose_sds_ml' => [
                'min' => 0,
                'max' => 0.2,
                'trend' => 'double_pulse',
                'pulse_at' => [600, 1500] // at 10 and 25 minutes
            ],
        ];
        
        // Add virclr dose sensors
        foreach (range(1, 21) as $n) {
            $this->s3Sensors["dose_virclr_{$n}_ml"] = [
                'min' => 0,
                'max' => 40,
                'trend' => 'pulse',
                'pulse_interval' => 120, // every 2 minutes
                'pulse_duration' => 30   // for 10 seconds
            ];
        }
        $this->s4Sensors = [
            'ph_s4'            => ['min'=>6.8,'max'=>8.0,'trend'=>'oscillating','fluctuation'=>0.05],
            'cond_s4_ms'       => ['min'=>8,'max'=>14,'trend'=>'oscillating','fluctuation'=>0.3],
            'foam_level_pct'   => ['min'=>0,'max'=>10,'trend'=>'oscillating','fluctuation'=>2],
            /* main doses (PEG + caprylate) simulated every 5 min & 15 min         */
            'dose_peg_ml'      => ['min'=>0,'max'=>25,'trend'=>'pulse',
                                   'pulse_interval'=>300,'pulse_duration'=>20],
            'dose_capry_ml'    => ['min'=>0,'max'=>12,'trend'=>'pulse',
                                   'pulse_interval'=>900,'pulse_duration'=>15],

        ];
        foreach (range(1, 21) as $n) {
            $this->s4Sensors["dose_pegclr_{$n}_ml"] = [
                'min' => 0,
                'max' => 30,
                'trend' => 'pulse',
                'pulse_interval' => 300,   // every 5 minutes
                'pulse_duration' => 20
            ];
        }

        $this->sensors = collect([
            new \App\Sim\Sensors\AlbPurity,
            new \App\Sim\Sensors\IggLoss,
            new \App\Sim\Sensors\PrecipPercent,
            new \App\Sim\Sensors\PhPf3,
            new \App\Sim\Sensors\TmpPf3,
        ]);
    }

    public function tickAll(): void
    {
        $now = Carbon::now(); // Missing timestamp variable
        
        // Process PF3 sensors
        $qualifiedBatches = BetchModel::where('type', 'Qualified')->get();
        foreach ($qualifiedBatches as $batch) {
        // $timestamp = Carbon::parse($batch->created_at);  // or any batch-specific timestamp
            $batchId   = $batch->id;
            // Log::info("Processing qualified batch ID: $batchId");
            if($batch->stage == 'chromatographic-fractionation'){
                foreach ($this->sensors as $sensor) {
                    $sensor->tick();
                    $dose = $sensor->maybeDose($batchId);
                    
                    $value = round($sensor->value(), 3);
                    
                    SensorLog::create([
                        'stage_slug' => 'pf3',
                        'sensor_key' => $sensor->slug(),
                        'value' => $value,
                        'recorded_at' => $now,
                        'betch_id' => $batchId
                    ]);
                    
                    // event(new SensorUpdate($sensor->slug(), $value));
                    
                    if ($dose !== null) {
                        // $this->info("Dosed {$sensor->slug()}: {$dose}mL");
                    }
                }
            }elseif ($batch->stage == 'viral-inactivation') {
                $this->simulateS3Sensors($now,$batchId);
            }elseif ($batch->stage == '	polishing') {
                $this->simulateS4Sensors($now,$batchId);
            }
        }
    }

    // public function simulateS3Sensors(Carbon $timestamp,int $batchId): void
    // {
    //     $elapsed = $timestamp->diffInSeconds($timestamp->copy()->startOfHour());
        
    //     foreach ($this->s3Sensors as $sensorKey => $config) {
    //          if ($config['trend'] === 'computed') {
    //             continue;    // handled later
    //         }
    //         $value = $this->generateSensorValue($sensorKey,$config,$elapsed);
            
    //         SensorLog::create([
    //             'recorded_at' => $timestamp,
    //             'stage_slug' => 's3',
    //             'sensor_key' => $sensorKey,
    //             'value' => $value,
    //             'betch_id' => $batchId
    //         ]);
            
    //         // Consider adding SensorUpdate event for S3 sensors too
    //         // event(new SensorUpdate($sensorKey, $value));
    //     }
    //             // fetch latest virclr lane pulses in the past hour
    //     $laneKeys = collect(range(1,21))
    //                  ->map(fn($n)=>"dose_virclr_{$n}_ml")
    //                  ->all();

    //     $recent   = SensorLog::query()
    //                  ->where('stage_slug','s3')
    //                  ->whereIn('sensor_key',$laneKeys)
    //                  ->where('recorded_at','>=',$timestamp->copy()->subHour())
    //                  ->get()
    //                  ->groupBy('sensor_key');

    //     /* aggregate dose [L] */
    //     $aggDoseMl = $recent->flatten()->sum('value');
    //     $aggDoseL  = round($aggDoseMl / 1000, 3);

    //     /* CV (mixing homogeneity) */
    //     $latestPerLane = $recent->map(fn($grp)=>$grp->last()?->value ?? 0);
    //     $cv = 0;
    //     if ($latestPerLane->count() > 1) {
    //         $mean = $latestPerLane->avg();
    //         $sd   = sqrt($latestPerLane
    //                    ->map(fn($v)=>pow($v - $mean,2))->avg());
    //         $cv   = $mean > 0 ? round($sd / $mean, 2) : 0;
    //     }

    //     /* hold-time logic */
    //     $specMet      = $cv >= 2.5 && $cv <= 3.0 && $aggDoseL >= 2.8;  // tune set-point here
    //     $lastHoldRow  = SensorLog::where('stage_slug','s3')
    //                         ->where('sensor_key','hold_time_min')
    //                         ->latest('recorded_at')->first();
    //     $prevHoldTime = $lastHoldRow?->value ?? 0;
    //     $holdTime     = $specMet ? $prevHoldTime + 1/60 : 0;            // we tick every second

    //     /* ---- 3.  persist the three computed tags ------------------------ */
    //     foreach ([
    //         'agg_dose_l'     => $aggDoseL,
    //         'cv_fold'        => $cv,
    //         'hold_time_min'  => $holdTime
    //     ] as $k=>$v) {
    //         SensorLog::create([
    //             'recorded_at'=>$timestamp,
    //             'stage_slug' =>'s3',
    //             'sensor_key' =>$k,
    //             'value'      =>$v,
    //             'betch_id' => $batchId
    //         ]);
    //         // event(new SensorUpdate($k,$v));
    //     }
    // }

    public function simulateS3Sensors(Carbon $timestamp, int $batchId): void
{
    $elapsed = $timestamp->diffInSeconds($timestamp->copy()->startOfHour());

    // 1. Generate all non-computed sensors normally
    foreach ($this->s3Sensors as $sensorKey => $config) {
        if ($config['trend'] === 'computed' || str_starts_with($sensorKey, 'dose_virclr_')) {
            continue; // skip computed + pump lanes
        }
        $value = $this->generateSensorValue($sensorKey, $config, $elapsed);

        SensorLog::create([
            'recorded_at' => $timestamp,
            'stage_slug'  => 's3',
            'sensor_key'  => $sensorKey,
            'value'       => $value,
            'betch_id'    => $batchId,
        ]);
    }

    // 2. Dose lane keys
    $laneKeys = collect(range(1, 21))
        ->map(fn($n) => "dose_virclr_{$n}_ml")
        ->all();

    $recent = SensorLog::query()
        ->where('stage_slug', 's3')
        ->whereIn('sensor_key', $laneKeys)
        ->where('recorded_at', '>=', $timestamp->copy()->subHour())
        ->get()
        ->groupBy('sensor_key');

    /* ---- aggregate dose [L] ---- */
    $aggDoseMl = $recent->flatten()->sum('value');
    $aggDoseL  = round($aggDoseMl / 1000, 3);

    /* ---- CV (mixing homogeneity) ---- */
    $latestPerLane = $recent->map(fn($grp) => $grp->last()?->value ?? 0);
    $cv = 0;
    if ($latestPerLane->count() > 1) {
        $mean = $latestPerLane->avg();
        $sd   = sqrt($latestPerLane->map(fn($v) => pow($v - $mean, 2))->avg());
        $cv   = $mean > 0 ? round($sd / $mean, 2) : 0;
    }

    /* ---- hold-time logic ---- */
    // Low CV = good mixing, require aggDoseL ≥ 2.8
    $specMet      = $cv <= 0.15 && $aggDoseL >= 2.8;
    $lastHoldRow  = SensorLog::where('stage_slug', 's3')
                        ->where('sensor_key', 'hold_time_min')
                        ->latest('recorded_at')->first();
    $prevHoldTime = $lastHoldRow?->value ?? 0;
    $holdTime     = $specMet ? $prevHoldTime + 1/60 : 0;

    /* ---- persist computed tags ---- */
    foreach ([
        'agg_dose_l'    => $aggDoseL,
        'cv_fold'       => $cv,
        'hold_time_min' => $holdTime
    ] as $k => $v) {
        SensorLog::create([
            'recorded_at' => $timestamp,
            'stage_slug'  => 's3',
            'sensor_key'  => $k,
            'value'       => $v,
            'betch_id'    => $batchId
        ]);
    }

    // 3. ---- Sensor-driven dosing logic ----
    // thresholds (tune to your system)
    $ORP_LOW   = 205;   // mV
    $ORP_HIGH  = 220;   // mV
    $EU_HIGH   = 5.0;   // EU
    $DOSE_MAX  = 10.0;  // L in past hour
    $LOCKOUT_S = 60;    // sec between firings

    $orp = SensorLog::where('stage_slug','s3')->where('sensor_key','orp_mv')
        ->latest('recorded_at')->value('value') ?? 0;
    $endo = SensorLog::where('stage_slug','s3')->where('sensor_key','endotoxin_eu')
        ->latest('recorded_at')->value('value') ?? 0;

    $lastDose = SensorLog::where('stage_slug','s3')
        ->whereIn('sensor_key',$laneKeys)
        ->latest('recorded_at')->first();

    $shouldDose = false;
    if (($orp < $ORP_LOW) || ($endo > $EU_HIGH)) {
        if ($aggDoseL < $DOSE_MAX) {
            if (!$lastDose || $timestamp->diffInSeconds($lastDose->recorded_at) > $LOCKOUT_S) {
                $shouldDose = true;
            }
        }
    }

    if ($shouldDose) {
        // round-robin pump selection
        $lastPumpKey = $lastDose?->sensor_key;
        $lastNum     = $lastPumpKey ? (int) filter_var($lastPumpKey, FILTER_SANITIZE_NUMBER_INT) : 0;
        $nextNum     = ($lastNum % 21) + 1;
        $pumpKey     = "dose_virclr_{$nextNum}_ml";

        SensorLog::create([
            'recorded_at' => $timestamp,
            'stage_slug'  => 's3',
            'sensor_key'  => $pumpKey,
            'value'       => mt_rand(80,120)/100.0, // ~1 mL with 20% noise
            'betch_id'    => $batchId
        ]);
    }
}

    public function simulateS4Sensors(Carbon $timestamp,int $batchId): void
    {
        $elapsed = $timestamp->diffInSeconds($timestamp->copy()->startOfHour());

        foreach ($this->s4Sensors as $sensorKey => $config) {
            $value = $this->generateSensorValue($sensorKey, $config, $elapsed);

            SensorLog::create([
                'recorded_at' => $timestamp,
                'stage_slug'  => 's4',
                'sensor_key'  => $sensorKey,
                'value'       => $value,
                'betch_id' => $batchId
            ]);

            // event(new SensorUpdate($sensorKey, $value));
        }
    }

    protected function generateSensorValue(string $sensorKey, array $config, int $elapsed): float
    {
        $baseValue = ($config['min'] + $config['max']) / 2;
        $fluctuation = $config['fluctuation'] ?? 0;
        
        switch ($config['trend']) {
            case 'decreasing':
                $trendFactor = 1 - min(0.9, $elapsed / 1800); // over 30 minutes
                $value = $config['max'] * $trendFactor;
                break;
                
            case 'oscillating':
                $cycle = sin($elapsed / 60); // 1 minute cycle
                $value = $baseValue + ($cycle * ($config['max'] - $config['min']) / 2);
                break;
                
            case 'pulse':
                $inPulse = ($elapsed % $config['pulse_interval']) < $config['pulse_duration'];

                $value = $inPulse ? $config['max'] * (0.8 + (mt_rand() / mt_getrandmax() * 0.4)) : 0;
     break;
                
            case 'single_pulse':
                $inPulse = abs($elapsed - $config['pulse_at']) < 5;
                $value = $inPulse ? $config['max'] * (0.8 + (mt_rand() / mt_getrandmax() * 0.4)) : 0;
                break;
                
            case 'double_pulse':
                $inPulse = false;
                foreach ($config['pulse_at'] as $pulseTime) {
                    if (abs($elapsed - $pulseTime) < 5) {
                        $inPulse = true;
                        break;
                    }
                }
                $value = $inPulse ? $config['max'] * (0.7 + (mt_rand() / mt_getrandmax() * 0.6)) : 0;
                break;
                
            default:
                $value = $baseValue;
        }
        
        // Add random fluctuation
        $value += (mt_rand() / mt_getrandmax() * 2 - 1) * $fluctuation;
        
        // Ensure within bounds
        return max($config['min'], min($config['max'], $value));
    }
}