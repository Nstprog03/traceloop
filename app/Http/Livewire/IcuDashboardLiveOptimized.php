<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Carbon\Carbon;
use App\Models\TherapyReading;
use App\Services\TherapyEngine;
use App\Models\SensorReading;
use Illuminate\Support\Facades\DB;

class IcuDashboardLiveOptimized extends Component
{
    // The main chart series now holds normalized doses for ALL therapies
    public array $chartSeries = [];
    
    // New: Holds the related metric series (e.g., MAP, Glucose) on the same time scale
    public array $triggerMetricSeries = []; 
    
    public array $ranges = [];
    public array $maxRates = [];
    public array $units = []; // Added for clinical unit display
    protected $listeners = ['refreshChart' => 'loadSeries'];
    protected int $windowMinutes = 1;
    private TherapyEngine $engine;

    public function setWindowMinutes(int $minutes): void
    {
        // allow only the three supported windows
        if (!in_array($minutes, [1,5, 15, 30], true)) {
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
        \Log::info("Loading series for window: {$this->windowMinutes} minutes");
        if (!isset($this->engine)) {
            $this->engine = app(\App\Services\TherapyEngine::class);
        }

        $since = Carbon::now()->subMinutes($this->windowMinutes);

        // 1) Only load the columns you actually use
        $rows = TherapyReading::select('therapy', 'rate', 'measured_at','normalised')
            ->where('measured_at', '>=', $since)
            ->orderBy('measured_at')
            ->get();

       $sensorRows = SensorReading::query()
            ->leftJoin('conflicts', 'conflicts.sensor_reading_id', '=', 'sensor_readings.id')
            ->where('sensor_readings.measured_at', '>=', $since)
            ->select([
                'sensor_readings.id',
                'sensor_readings.name',
                'sensor_readings.value',
                'sensor_readings.pct_of_ref',
                'sensor_readings.measured_at',
                // latest conflict id for that reading (if multiple exist)
                DB::raw('MAX(conflicts.id) as conflict_id'),
            ])
            ->groupBy([
                'sensor_readings.id',
                'sensor_readings.name',
                'sensor_readings.value',
                'sensor_readings.pct_of_ref',
                'sensor_readings.measured_at',
            ])
            ->orderBy('sensor_readings.measured_at')
            ->get();

        // 2) Build therapy chart without per-point Carbon parsing
        $chart = [];
        foreach ($rows as $row) {
            $tIso = $row->measured_at->toIso8601String();
            // $rate = (float) $row->rate;
            $normalised = (float) $row->normalised;

            $chart[$row->therapy][] = [
                'x' => $tIso,
                'y' => $normalised,
            ];
        }

        // 3) Initialize metric keys once, then append without sorting/unique
        $metrics = $this->initializeMetricSeries();
        foreach ($sensorRows as $s) {
            $name = $s->name;
            if (!array_key_exists($name, $metrics)) continue;

            $metrics[$name][] = [
                'id'           => (int) $s->id,
                'x'            => $s->measured_at->toIso8601String(),
                'y'            => (float) $s->value,
                'pct'          => $s->pct_of_ref !== null ? (float) $s->pct_of_ref : null,
                'conflict_id'  => $s->conflict_id ? (int) $s->conflict_id : null, // <-- carry it
            ];
        }

        $this->triggerMetricSeries = $metrics; // already ordered by DB
        $this->chartSeries = $chart;
        $payload = [
            'chartSeries' => $this->chartSeries,
            'triggerMetricSeries' => $this->triggerMetricSeries,
        ];
       $this->dispatchBrowserEvent('icu-data', [
            'chartSeries' => $this->chartSeries,
            'triggerMetricSeries' => $this->triggerMetricSeries,
        ]);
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
    public function pollNewData(): void
    {
        $now = Carbon::now();
        $since = $now->subSeconds(1); // only last second

        $newTherapy = TherapyReading::select('therapy', 'rate', 'measured_at','normalised')
            ->where('measured_at', '>=', $since)
            ->orderBy('measured_at')
            ->get();

        $newSensors = SensorReading::query()
            ->leftJoin('conflicts', 'conflicts.sensor_reading_id', '=', 'sensor_readings.id')
            ->where('sensor_readings.measured_at', '>=', $since)
            ->select([
                'sensor_readings.id',
                'sensor_readings.name',
                'sensor_readings.value',
                'sensor_readings.pct_of_ref',
                'sensor_readings.measured_at',
                DB::raw('MAX(conflicts.id) as conflict_id'),
            ])
            ->groupBy([
                'sensor_readings.id',
                'sensor_readings.name',
                'sensor_readings.value',
                'sensor_readings.pct_of_ref',
                'sensor_readings.measured_at',
            ])
            ->orderBy('sensor_readings.measured_at')
            ->get();

        $chart = [];
        foreach ($newTherapy as $row) {
            $chart[$row->therapy][] = [
                'x' => $row->measured_at->toIso8601String(),
                'y' => (float)$row->normalised,
            ];
        }

        $metrics = [];
        foreach ($newSensors as $s) {
            $metrics[$s->name][] = [
                'id' => (int)$s->id,
                'x' => $s->measured_at->toIso8601String(),
                'y' => (float)$s->value,
                'pct' => $s->pct_of_ref ? (float)$s->pct_of_ref : null,
                'conflict_id' => $s->conflict_id ? (int)$s->conflict_id : null,
            ];
        }

        // send only the new slices
        $this->dispatchBrowserEvent('icu-delta', [
            'chartDelta' => $chart,
            'metricDelta' => $metrics,
            'windowMinutes' => $this->windowMinutes,
        ]);
    }

    public function render()
    {
        // Pass the new metric series and units
        return view('livewire.icu-dashboard-live-optimized', [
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