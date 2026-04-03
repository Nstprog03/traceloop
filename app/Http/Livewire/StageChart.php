<?php

// namespace App\Http\Livewire;
// use Livewire\Component;
// use App\Models\SensorLog;
// use Carbon\Carbon;
// class StageChart extends Component
// {
//    public string $stageSlug;          // 's3', 's4', …
//    public string $chartJson;          // passed to Blade
//    public function mount(string $stageSlug = 's3'): void
//    {
//        $this->stageSlug = $stageSlug;
//        $this->buildChartPayload();
//    }
//    private function buildChartPayload(): void
//    {
//        $cfg         = config("superfract.stages.{$this->stageSlug}");
//        $start       = now()->subMinutes(30);
//        $sensorQuery = SensorLog::where('stage_slug', $this->stageSlug)
//         //    ->whereBetween('recorded_at', [$start, now()])
//            ;
//        $sensorLogs  = $sensorQuery->whereIn('sensor_key', $cfg['sensor_keys'])
//            ->orderBy('recorded_at')
//            ->get()
//            ->groupBy('sensor_key');
//        $doseLogs    = SensorLog::where('stage_slug', $this->stageSlug)
//        ->whereIn('sensor_key', $cfg['dose_keys'])
//            ->orderBy('recorded_at')
//            ->get()
//            ->groupBy('sensor_key')
//            ;
//        $payload = [
//            'sensors' => $sensorLogs->map->map(fn ($row) => [
//                'x' => Carbon::parse($row->recorded_at)->toIso8601String(),
//                'y' => $row->value,
//            ]),
//            'doses'   => $doseLogs->map->map(fn ($row) => [
//                'x' => Carbon::parse($row->recorded_at)->toIso8601String(),
//                'y' => $row->value,
//            ]),
//        ];
//     //    dd([$doseLogs,$cfg['dose_keys'] ]);
//     //    dd($cfg['dose_keys']);
//        $this->chartJson = json_encode($payload);
//    }
//    public function render()
//    {
//        return view('livewire.stage-chart');
//    }
// }


// app/Http/Livewire/S3Chart.php
// namespace App\Http\Livewire;
// use Livewire\Component;
// use App\Models\SensorLog;
// use Carbon\Carbon;
// class StageChart extends Component
// {
//    public $from;
//    public $to;
//    // colour ramp (21-lane rainbow + extras)
//    private array $laneColours = [
//        '#d73027','#f46d43','#fdae61','#fee08b','#ffffbf','#d9ef8b',
//        '#a6d96a','#66bd63','#1a9850','#006837','#542788','#8073ac',
//        '#b2abd2','#c2a5cf','#d8b365','#f1e2cc','#fdb863','#e66101',
//        '#b2abd2','#5e3c99','#1e90ff' // 1-21
//    ];
//    public function mount(): void
//    {
//        $this->to   = Carbon::now();
//        $this->from = $this->to->copy()->subHours(8);
//    }
//    public function render()
//    {
//        $rows = SensorLog::where('stage_slug', 's3')
//         //    ->whereBetween('recorded_at', [$this->from, $this->to])
//            ->orderBy('recorded_at')
//            ->get();
//        // group datasets
//        $datasets = [];
//        foreach ($rows->groupBy('sensor_key') as $key => $grp) {
//            // lane identification
//            $isDoseLane = str_starts_with($key, 'dose_virclr_');
//            $label      = $isDoseLane
//                ? 'VirClr lane '.intval(substr($key, 13, 2))
//                : match ($key) {
//                    'dose_endo_ml' => 'Endotoxin binder',
//                    'dose_sds_ml'  => 'SDS detergent',
//                    'orp_mv'       => 'ORP (mV)',
//                    'dielectric'   => 'Dielectric (εr)',
//                    default        => $key,
//                };
//            $dataset = [
//                'label'           => $label,
//                'data'            => $grp->pluck('value'),
//                'borderWidth'     => 1,
//                'pointRadius'     => 0,
//                'yAxisID'         => $isDoseLane ? 'y' : 'y1',
//                'type'            => $isDoseLane ? 'bar' : 'line',
//                'borderColor'     => $isDoseLane ? ($this->laneColours[intval(substr($key,13,2))-1] ?? '#999') : '#1366d6',
//                'backgroundColor' => $isDoseLane ? ($this->laneColours[intval(substr($key,13,2))-1] ?? '#999') : 'rgba(0,0,0,0)'
//            ];
//            $datasets[] = $dataset;
//        }
//        // aggregate dose line
//        $agg = $rows->whereIn('sensor_key', function($q){})
//            ->groupBy('recorded_at')
//            ->map(fn($c)=>$c->where('sensor_key','like','dose_virclr%')->sum('value'));
//        $datasets[] = [
//            'label'           => 'Aggregate Dose',
//            'data'            => array_values($agg->toArray()),
//            'borderColor'     => '#ffa500',
//            'backgroundColor' => 'rgba(255,165,0,0.25)',
//            'borderWidth'     => 2,
//            'pointRadius'     => 0,
//            'yAxisID'         => 'y'
//        ];
//         $timestamps = $rows->groupBy('recorded_at')->keys()->map(function ($date) {
//         return is_string($date) ? Carbon::parse($date)->toIso8601String() : $date->toIso8601String();
//     });

//     return view('livewire.stage-chart', [
//         'timestamps' => $timestamps,
//         'datasets' => $datasets,
//     ]);
//    }
// }


namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\SensorLog;
use Carbon\Carbon;

class StageChart extends Component
{
    public $from;
    public $to;
    
    private array $laneColours = [
        '#d73027','#f46d43','#fdae61','#fee08b','#ffffbf','#d9ef8b',
        '#a6d96a','#66bd63','#1a9850','#006837','#542788','#8073ac',
        '#b2abd2','#c2a5cf','#d8b365','#f1e2cc','#fdb863','#e66101',
        '#b2abd2','#5e3c99','#1e90ff'
    ];

    public function mount(): void
    {
        $this->to = Carbon::now();
        $this->from = $this->to->copy()->subHours(8);
    }

    public function render()
    {
        $rows = SensorLog::where('stage_slug', 's3')
            ->whereBetween('recorded_at', [$this->from, $this->to])
            ->orderBy('recorded_at')
            ->get();

        // Prepare datasets
        $datasets = [];
        $timestamps = [];
        
        // First collect all unique timestamps
        $timestamps = $rows->groupBy(function ($item) {
            return Carbon::parse($item->recorded_at)->format('Y-m-d H:i:s');
        })->keys()->toArray();

        foreach ($rows->groupBy('sensor_key') as $key => $grp) {
            $isDoseLane = str_starts_with($key, 'dose_virclr_');
            $label = $isDoseLane
                ? 'VirClr lane '.intval(substr($key, 13, 2))
                : match ($key) {
                    'dose_endo_ml' => 'Endotoxin binder',
                    'dose_sds_ml'  => 'SDS detergent',
                    'orp_mv'       => 'ORP (mV)',
                    'dielectric'   => 'Dielectric (εr)',
                    default        => $key,
                };

            // Create data points aligned with all timestamps
            $dataPoints = [];
            $groupedByTime = $grp->groupBy(function ($item) {
                return Carbon::parse($item->recorded_at)->format('Y-m-d H:i:s');
            });

            foreach ($timestamps as $ts) {
                $value = $groupedByTime[$ts]->first()->value ?? null;
                $dataPoints[] = $value;
            }

            $datasets[] = [
                'label' => $label,
                'data' => $dataPoints,
                'borderWidth' => 1,
                'pointRadius' => 0,
                'yAxisID' => $isDoseLane ? 'y' : 'y1',
                'type' => $isDoseLane ? 'bar' : 'line',
                'borderColor' => $isDoseLane 
                    ? ($this->laneColours[intval(substr($key,13,2))-1] ?? '#999') 
                    : '#1366d6',
                'backgroundColor' => $isDoseLane 
                    ? ($this->laneColours[intval(substr($key,13,2))-1] ?? '#999') 
                    : 'rgba(0,0,0,0)'
            ];
        }

        // Aggregate dose line
        $agg = $rows->where('sensor_key', 'like', 'dose_virclr%')
            ->groupBy(function ($item) {
                return Carbon::parse($item->recorded_at)->format('Y-m-d H:i:s');
            })
            ->map(fn($c) => $c->sum('value'));

        $aggDataPoints = [];
        foreach ($timestamps as $ts) {
            $aggDataPoints[] = $agg[$ts] ?? 0;
        }

        $datasets[] = [
            'label' => 'Aggregate Dose',
            'data' => $aggDataPoints,
            'borderColor' => '#ffa500',
            'backgroundColor' => 'rgba(255,165,0,0.25)',
            'borderWidth' => 2,
            'pointRadius' => 0,
            'yAxisID' => 'y'
        ];

        return view('livewire.stage-chart', [
            'timestamps' => $timestamps,
            'datasets' => $datasets,
        ]);
    }
}