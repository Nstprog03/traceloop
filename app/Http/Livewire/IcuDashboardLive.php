<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Carbon\Carbon;
use App\Models\TherapyReading;
use App\Services\TherapyEngine;
use App\Models\SensorReading;
use App\Models\Conflicts;

class IcuDashboardLive extends Component
{
    // The main chart series now holds normalized doses for ALL therapies
    public array $chartSeries = [];
    
    // New: Holds the related metric series (e.g., MAP, Glucose) on the same time scale
    public array $triggerMetricSeries = []; 
    
    public array $ranges = [];
    public array $conflicts = [];
    public array $maxRates = [];
    public array $units = []; // Added for clinical unit display
    protected $listeners = ['refreshChart' => 'loadSeries'];
    protected int $windowMinutes = 1;
    private TherapyEngine $engine;

    public function setWindowMinutes(int $minutes): void
    {
        // allow only the three supported windows
        if (!in_array($minutes, [1,30, 60, 360], true)) {
            return;
        }
        
        $this->windowMinutes = $minutes;
        $this->loadSeries(); // immediately reload for the new window
    }

    public function mount(TherapyEngine $engine): void
    {
        $this->engine   = $engine;
        $this->ranges   = $engine->getDisplayRanges();
        $this->maxRates = $engine->getTherapyMax();
        $this->units    = $engine->getTherapyBase(); // Get clinical units

        $this->loadSeries();
    }

    public array $combination = [
        'Insulin Dose'     => ['Glucose (Sensor)'],
        'KCl Dose'         => ['K (Sensor)','pH (Sensor)'],
        'Heparin Dose'     => ['antiXa (Sensor)','INR (Sensor)','Platelets (Sensor)'],
        'Protamine Dose'   => ['antiXa (Sensor)','INR (Sensor)'],
        'CRRT Dose'        => ['Creatinine (Sensor)','SerumLactate (Sensor)','K (Sensor)','Na (Sensor)'],
        'HTS Dose'         => ['Na (Sensor)','MAP (Sensor)'],
        'Norepi Dose'      => ['MAP (Sensor)','SerumLactate (Sensor)'],
        'Tocilizumab Dose' => ['IL6 (Sensor)','Temp (Sensor)','CRP (Sensor)'],
        'ABX Dose'         => ['Pct (Sensor)','IL6 (Sensor)','Temp (Sensor)'],

        // orphan sensor → preferred therapy (future-proof)
        // 'PaO2_FiO2'        => ['PEEP'],
    ];

    public function loadSeries(): void
    {
        if (!isset($this->engine)) {
            $this->engine = app(\App\Services\TherapyEngine::class);
        }

        $since = Carbon::now()->subMinutes($this->windowMinutes);
        // dd($since);
        // 1) Only load the columns you actually use
        $rows = TherapyReading::where('measured_at', '>=', $since)
            ->orderBy('measured_at', 'asc')
            ->get(['therapy', 'rate', 'measured_at']);

        $sensorRows = SensorReading::where('measured_at', '>=', $since)
            ->orderBy('measured_at', 'asc')
            ->get(['name', 'value', 'pct_of_ref', 'measured_at']);

        // 2) Build therapy chart without per-point Carbon parsing
        $chart = [];
        foreach ($rows as $row) {
            $tIso = $row->measured_at->toIso8601String();
            $rate = (float) $row->rate;

            $chart[$row->therapy][] = [
                'x' => $tIso,
                'y' => $this->engine->normaliseRate($row->therapy, $rate),
            ];
        }

        // 3) Initialize metric keys once, then append without sorting/unique
        $metrics = $this->initializeMetricSeries();
        foreach ($sensorRows as $s) {
            $name = $s->name;
            if (!array_key_exists($name, $metrics)) {
                continue; // unknown sensor, skip
            }
            $metrics[$name][] = [
                'x'   => $s->measured_at->toIso8601String(),
                'y'   => (float) $s->value,
                'pct' => $s->pct_of_ref !== null ? (float) $s->pct_of_ref : null,
            ];
        }

        $conflicts = Conflicts::query()
            ->with('sensorReading:id,measured_at')
            ->whereHas('sensorReading', fn($q) => $q->where('measured_at', '>=', $since))
            ->orderBy(
                SensorReading::select('measured_at')
                    ->whereColumn('sensor_readings.id', 'conflicts.sensor_reading_id')
                    ->limit(1)
            )
            ->get(['id','sensor_reading_id','created_at'])
            ->map(function ($c) {
                $at = $c->sensorReading?->measured_at ?? $c->created_at;
                return [
                    'id' => (int) $c->id,
                    'x'  => optional($at)->toIso8601String(),
                ];
            })
            ->filter(fn ($c) => !empty($c['x']))
            ->values()
            ->all();

        $this->conflicts = $conflicts;

        $this->triggerMetricSeries = $metrics; // already ordered by DB
        $this->chartSeries = $chart;
        $payload = [
            'chartSeries' => $this->chartSeries,
            'triggerMetricSeries' => $this->triggerMetricSeries,
            'conflicts'           => $this->conflicts,
        ];
        \Log::debug('log payload', $payload);
        $this->dispatchBrowserEvent('icu-data', $payload);
    }
    public function getConflict($id)
    {
        return Conflicts::with('sensorReading')->find($id);
    }

    
    // Initialize metric series array for all unique time points
    private function initializeMetricSeries(): array
    {
        // Add other metrics (like Glucose) if you decide to plot them separately
        return [
            'MAP' => [],
            'K'            =>[],            // 3.0 – 5.5
            'Na'           => [],               // 125 – 155
            'IL6'          => [],                 // 0 – 100
            'Pct'          => [],                   // 0 – 5
            'Glucose'      => [],                // 70 – 250
            'pH'           => [], // 7.00 – 7.60
            'antiXa'       => [],             // 0.0 – 1.5
            'SerumLactate' => [],             // 0.0 – 5.0
            'Creatinine'   => [],             // 0.0 – 4.0
            'Platelets'    => [],                // 20 – 250
            'INR'          => [],          // 0.8 – 4.0
            'PaO2_FiO2'    => [],                // 80 – 400
            'Temp'         => [],          // 34.0 – 40.0
        ];
    }
    
    // Sorts and ensures unique time points for the metric series
    private function cleanMetricSeries(array $metrics): array
    {
        foreach ($metrics as $key => $series) {
            $metrics[$key] = collect($series)->sortBy('x')->unique('x')->values()->toArray();
        }
        return $metrics;
    }

    // !!! Replace this with your actual JOIN/DB logic !!!
    private function getDummyVitals(Carbon $since, int $windowMinutes): array
    {
        $vitals = [];
        for ($i = 0; $i <= $windowMinutes; $i++) {
            $timeLabel = $since->copy()->addMinutes($i)->format('H:i');
            $vitals[$timeLabel] = [
                // Random MAP fluctuating around target 65-75
                'MAP' => rand(50, 100),
                'Glucose' => rand(100, 250),
            ];
        }
        return $vitals;
    }

    public function render()
    {
        // Pass the new metric series and units
        return view('livewire.icu-dashboard-live', [
            'chartSeries' => $this->chartSeries,
            'triggerMetricSeries' => $this->triggerMetricSeries,
            'ranges' => $this->ranges,
            'maxRates' => $this->maxRates,
            'units' => $this->units, 
             'therapyMaxJson' => json_encode($this->maxRates, JSON_THROW_ON_ERROR),
             'combination' => json_encode($this->combination, JSON_THROW_ON_ERROR),
        ]);
    }
}