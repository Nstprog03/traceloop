<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\SensorLog;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class S3Chart extends Component
{
    public string $chartPayload;
    public int $timeframe = 10;
    public ?Carbon $currentStart = null;

    // Cache sensor labels
    protected array $sensorLabels = [
        'qcmd_df_hz' => 'QCMD Frequency (Hz)',
        'endotoxin_eu' => 'Endotoxin (EU)',
        'orp_mv' => 'ORP (mV)',
        'cv_fold'       => 'Mixing CV (fold)',
        'agg_dose_l'    => 'Aggregate Dose (L)',
        'hold_time_min' => 'Hold-time (min)',
    ];

    // Cache color mappings
    protected array $sensorColors = [
        'qcmd_df_hz' => 'rgba(75, 192, 192, 1)',
        'endotoxin_eu' => 'rgba(255, 99, 132, 1)',
        'orp_mv' => 'rgba(54, 162, 235, 1)',
        'cv_fold'       => 'rgba(255, 87, 34, 1)',
        'agg_dose_l'    => 'rgba(255, 152, 0, 1)',
        'hold_time_min' => 'rgba(121, 85, 72, 1)',
    ];

    protected array $laneColors = [
        '#d73027','#f46d43','#fdae61','#fee08b','#ffffbf','#d9ef8b',
        '#a6d96a','#66bd63','#1a9850','#006837','#542788','#8073ac',
        '#b2abd2','#c2a5cf','#d8b365','#f1e2cc','#fdb863','#e66101',
        '#b2abd2','#5e3c99','#1e90ff'
    ];

    public function updatedTimeframe()
    {
        $this->mount();
    }

    public function previous()
    {
        $this->currentStart = $this->currentStart?->subMinutes($this->timeframe) ?? now()->subMinutes($this->timeframe * 2);
    }

    public function next()
    {
        $this->currentStart = $this->currentStart?->addMinutes($this->timeframe);
    }

    public function mount(): void
    {
        $this->chartPayload = json_encode([
            'datasets' => $this->generateChartData($this->timeframe),
        ]);
    }

    public function render(){ return ''; } 

    public function getChartPayload()
    {
        $tf    = (int) request('timeframe',30);
        $nav   = request('nav');
        $end   = now();
        if($nav==='previous') $end->subMinutes($tf);
        elseif($nav==='next') $end->addMinutes($tf);
        $start = clone $end; $start->subMinutes($tf);

        /* 1️⃣ query main & computed sensors */
        $mainKeys=[
          'qcmd_df_hz','endotoxin_eu','orp_mv',
          'cv_fold','agg_dose_l','hold_time_min'
        ];
        $logs=SensorLog::where('stage_slug','s3')
            ->whereIn('sensor_key',$mainKeys)
            ->whereBetween('recorded_at',[$start,$end])
            ->orderBy('recorded_at')
            ->get()->groupBy('sensor_key');

        $datasets=$logs->map(fn($g,$k)=>[
            'label'=>$this->sensorLabels[$k],
            'yAxisID'=>match($k){
                'cv_fold'       =>'yCV',
                'agg_dose_l'    =>'yAggDose',
                'hold_time_min' =>'yHold',
                default         =>'yMain',
            },
            'borderColor'=>$this->sensorColors[$k],
            'data'=>$g->map(fn($r)=>['x'=>Carbon::parse($r->recorded_at)->valueOf(),'y'=>(float)$r->value]),
            'borderWidth'=>2
        ])->values();

        /* 2️⃣ lane pulses for heat-map */
        $lanes=[];
        foreach(range(1,21) as $i){
           $k="dose_virclr_{$i}_ml";
           $pts=SensorLog::where('stage_slug','s3')
               ->where('sensor_key',$k)
               ->whereBetween('recorded_at',[$start,$end])
               ->orderBy('recorded_at')
               ->get();
           if($pts->isNotEmpty()){
             $lanes[$i]=$pts->map(fn($r)=>['x'=>Carbon::parse($r->recorded_at)->valueOf(),'y'=>(float)$r->value]);
           }
        }

        return response()->json([
            'datasets'=>$datasets,
            'meta'=>['lanes'=>$lanes]
        ]);
    }

    public function generateChartData($timeframe)
    {
        $end = $this->currentStart ?? now();
        $start = $end->copy()->subMinutes($timeframe);

        // Optimized query for main sensors
        $mainKeys = [
            'qcmd_df_hz','endotoxin_eu','orp_mv',
            /* new computed axes */
            'cv_fold','agg_dose_l','hold_time_min'
        ];

        $logs = SensorLog::query()
            ->select(['sensor_key', 'value', 'recorded_at'])
            ->where('stage_slug', 's3')
            ->whereIn('sensor_key', $mainKeys)
            ->whereBetween('recorded_at', [$start, $end])
            ->orderBy('recorded_at')
            ->get()
            ->groupBy('sensor_key');

        $datasets = $logs->map(function ($pts, $key) {
            return [
                'label' => $this->sensorLabels[$key] ?? $key,
                'data' => $pts->map(fn($row) => [
                    'x' => Carbon::parse($row->recorded_at)->getTimestampMs(),
                    'y' => (float) $row->value
                ]),
                'yAxisID' => 'yMain',
                'borderColor' => $this->sensorColors[$key] ?? 'rgba(100,100,100,1)',
                'backgroundColor' => 'rgba(0,0,0,0)',
                'borderWidth' => 2,
                'tension' => 0.3,
            ];
        })->values();

        // Optimized query for all dose lanes at once
        $doseKeys = array_merge(
            array_map(fn($i) => "dose_virclr_{$i}_ml", range(1, 21)),
            ['dose_endo_ml', 'dose_sds_ml']
        );

        $doseLogs = SensorLog::query()
            ->select(['sensor_key', 'value', 'recorded_at'])
            ->where('stage_slug', 's3')
            ->whereIn('sensor_key', $doseKeys)
            ->whereBetween('recorded_at', [$start, $end])
            ->orderBy('recorded_at')
            ->get()
            ->groupBy('sensor_key');

        // Process VirClr doses
        $lanes = [];
        foreach (range(1, 21) as $i) {
            $laneKey = "dose_virclr_{$i}_ml";
            if (isset($doseLogs[$laneKey])) {
                $lanes[(string)$i] = $doseLogs[$laneKey]->map(fn($r)=>[
                    'x' => Carbon::parse($r->recorded_at)->valueOf(),   // ms UTC
                    'y' => (float)$r->value
                ]);
            }
        }

        // Process other doses
        $otherDoses = [
            'dose_endo_ml' => ['label' => 'Endotoxin binder', 'color' => 'rgba(153, 102, 255, 1)', 'bgColor' => 'rgba(153, 102, 255, 0.2)'],
            'dose_sds_ml' => ['label' => 'SDS detergent', 'color' => 'rgba(255, 159, 64, 1)', 'bgColor' => 'rgba(255, 159, 64, 0.2)']
        ];

        foreach ($otherDoses as $doseKey => $config) {
            if (isset($doseLogs[$doseKey])) {
                $datasets->push([
                    'type' => 'bar',
                    'label' => $config['label'],
                    'data' => $doseLogs[$doseKey]->map(fn($row) => [
                        'x' => Carbon::parse($row->recorded_at)->getTimestampMs(),
                        'y' => (float) $row->value
                    ]),
                    'yAxisID' => 'yDose',
                    'borderColor' => $config['color'],
                    'backgroundColor' => $config['bgColor'],
                    'borderWidth' => 1,
                ]);
            }
        }
        /* 4️⃣  add axis-mapping overrides */
        $datasets = $datasets->map(function($ds) {
            switch ($ds['label']) {
                case 'Mixing CV (fold)':   $ds['yAxisID']='yCV';       break;
                case 'Aggregate Dose (L)': $ds['yAxisID']='yAggDose';  break;
                case 'Hold-time (min)':    $ds['yAxisID']='yHold';     break;
                default: /* unchanged */   break;
            }
            return $ds;
        });


      return [
        'datasets' => $datasets->toArray(), // Convert Collection to plain array
        'meta' => ['lanes' => $lanes]
    ];
    }

    private function getLaneColor(int $laneNumber, bool $background = false): string
    {
        $color = $this->laneColors[$laneNumber - 1] ?? '#999999';
        return $background ? $color . '80' : $color;
    }
}