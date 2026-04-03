<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\SensorLog;
use Illuminate\Support\Carbon;

class Pf3Chart extends Component
{
    public $labels = [];
    public $datasets = [];

    public function mount()
    {
        $start = now()->subHours(24);
        $logs = SensorLog::where('stage_slug', 'pf3')
            ->whereBetween('recorded_at', [$start, now()])
            ->orderBy('recorded_at')
            ->get();

        $grouped = $logs->groupBy('sensor_key');
        $this->labels = $logs->pluck('recorded_at')->unique()->map(fn($t) => Carbon::parse($t)->format('H:i:s'))->values();

        // Define fixed color map
        $colors = [
            'alb_purity'      => 'rgba(75, 192, 192, 1)',
            'igg_loss'        => 'rgba(255, 99, 132, 1)',
            'precip_percent'  => 'rgba(255, 159, 64, 1)',
            'pH_pf3'          => 'rgba(153, 102, 255, 1)',
            'tmp_pf3'         => 'rgba(54, 162, 235, 1)',
        ];

        $this->datasets = $grouped->map(function ($entries, $key) use ($colors) {
            return [
                'label' => $key,
                'data' => $entries->pluck('value'),
                'borderColor' => $colors[$key] ?? 'rgba(100, 100, 100, 1)',
                'backgroundColor' => 'rgba(0,0,0,0)',
                'borderWidth' => 2,
                'tension' => 0.3,
            ];
        })->values();
    }

    public function render()
    {
        return view('livewire.pf3-chart');
    }
}

// namespace App\Http\Livewire;

// use Livewire\Component;
// use App\Models\SensorLog;
// use App\Models\Intervention;
// use Carbon\Carbon;

// class Pf3Chart extends Component
// {
//     public $chartDataJson;

//     public function mount(): void
//     {
//         $start = now()->subMinutes(30);

//         $sensorLogs = SensorLog::where('stage_slug', 'pf3')
//             ->whereIn('sensor_key', ['alb_purity', 'ethanol_set', 'cum_etoh_ml', 'tmp_pf3'])
//             ->whereBetween('recorded_at', [$start, now()])
//             ->orderBy('recorded_at')
//             ->get()
//             ->groupBy('sensor_key');

//         $interventions = Intervention::where('stage_slug', 'pf3')
//             ->whereBetween('timestamp', [$start, now()])
//             ->orderBy('timestamp')
//             ->get()
//             ->map(fn($row) => ['x' => Carbon::parse($row->timestamp)->toIso8601String(), 'y' => $row->dosage]);

//         $this->chartDataJson = json_encode([
//             'albPurity' => optional($sensorLogs->get('alb_purity'))->map(fn($row) => ['x' => $row->recorded_at->toIso8601String(), 'y' => $row->value]),
//             'etohSet'   => optional($sensorLogs->get('ethanol_set'))->map(fn($row) => ['x' => $row->recorded_at->toIso8601String(), 'y' => $row->value]),
//             'cumDose'   => optional($sensorLogs->get('cum_etoh_ml'))->map(fn($row) => ['x' => $row->recorded_at->toIso8601String(), 'y' => $row->value]),
//             'tmpPf3'    => optional($sensorLogs->get('tmp_pf3'))->map(fn($row) => ['x' => $row->recorded_at->toIso8601String(), 'y' => $row->value]),
//             'interventions' => $interventions
//         ]);
//     }

//     public function render()
//     {
//         return view('livewire.pf3-chart');
//     }
// }


// namespace App\Http\Livewire;
 
// use Livewire\Component;
// use App\Models\SensorLog;
// use Carbon\Carbon;
 
// class Pf3Chart extends Component
// {
//     /** @var string JSON payload consumed by Chart.js */
//     public string $chartPayload;
 
//     public function mount(): void
//     {
//         $start = now()->subMinutes(30);
//         $end   = now();
 
//         // pull the three traces the figure needs
//         $logs = SensorLog::where('stage_slug', 'pf3')
//             ->whereIn('sensor_key', ['alb_purity', 'ethanol_set', 'cum_etoh_ml'])
//             ->whereBetween('recorded_at', [$start, $end])
//             ->orderBy('recorded_at')
//             ->get();
 
//         $albPurity = $ethanolSP = $cumDose = [];
 
//         foreach ($logs as $row) {
//             $pt = ['x' => Carbon::parse($row->recorded_at)->toIso8601String(), 'y' => round($row->value, 2)];
//             match ($row->sensor_key) {
//                 'alb_purity'   => $albPurity[] = $pt,
//                 'ethanol_set'  => $ethanolSP[] = $pt,
//                 'cum_etoh_ml'  => $cumDose[]   = $pt,
//             };
//         }
 
//         $this->chartPayload = json_encode([
//             'albPurity' => $albPurity,
//             'ethanolSP' => $ethanolSP,
//             'cumDose'   => $cumDose,
//         ]);
//         // dd($this->chartPayload);
//     }
 
//     public function render()
//     {
//         return view('livewire.pf3-chart');
//     }
// }

// namespace App\Http\Livewire;

// use Livewire\Component;
// use Illuminate\Support\Carbon;
// use App\Models\SensorLog;
// use App\Models\Intervention; // <-- Add this line

// class Pf3Chart extends Component
// {
//     public string $chartPayload;

//     public function mount(): void
//     {
//         // Step 1: Pull Albumin Purity from sensor logs
//         $start = now()->subMinutes(30);
//         $end = now();

//         $albPurity = SensorLog::where('stage_slug', 'pf3')
//             ->where('sensor_key', 'alb_purity')
//             // ->whereBetween('recorded_at', [$start, $end])
//             ->orderBy('recorded_at')
//             ->get()
//             ->map(fn($log) => [
//                 'x' => Carbon::parse($log->recorded_at)->toIso8601String(),
//                 'y' => round($log->value, 2)
//             ])
//             ->toArray();

//         // Step 2: Pull interventions and compute cumulative dose
//         $interventions = Intervention::orderBy('timestamp')->get();

//         $cumDose = [];
//         $cum = 0;
//         foreach ($interventions as $i => $entry) {
//             $cum += $entry->dosage;
//             $time = Carbon::parse($entry->timestamp)->addMinutes($i); // spread points if needed
//             $cumDose[] = [
//                 'x' => $time->toIso8601String(),
//                 'y' => round($cum, 2)
//             ];
//         }

//         // Step 3: Generate a flat ethanol set-point line (assumed 40% v/v)
//         $ethanolSP = [];
//         if (!empty($cumDose)) {
//             $ethanolSP[] = ['x' => $cumDose[0]['x'], 'y' => 40]; // start point
//             $ethanolSP[] = ['x' => end($cumDose)['x'], 'y' => 40]; // end point
//         }

//         // Step 4: Assign chart data
//         $this->chartPayload = json_encode([
//             'albPurity' => $albPurity,
//             'ethanolSP' => $ethanolSP,
//             'cumDose'   => $cumDose,
//         ]);

//         $this->chartPayload = json_encode([
//             'albPurity' => [['x' => now()->subMinutes(5)->toIso8601String(), 'y' => 94]],
//             'ethanolSP' => [['x' => now()->subMinutes(5)->toIso8601String(), 'y' => 40]],
//             'cumDose'   => [['x' => now()->subMinutes(5)->toIso8601String(), 'y' => 100]],
//         ]);
//     }

//     public function render()
//     {
//         return view('livewire.pf3-chart');
//     }
// }