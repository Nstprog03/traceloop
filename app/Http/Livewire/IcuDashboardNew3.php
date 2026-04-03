<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Carbon\Carbon;
use App\Models\TherapyReading;
use App\Services\TherapyEngine;
use App\Models\SensorReading;

class IcuDashboardNew3 extends Component
{
    // The main chart series now holds normalized doses for ALL therapies
    public array $chartSeries = [];
    
    // New: Holds the related metric series (e.g., MAP, Glucose) on the same time scale
    public array $triggerMetricSeries = []; 
    
    public array $ranges = [];
    public array $maxRates = [];
    public array $units = []; // Added for clinical unit display

    protected int $windowMinutes = 1;
    private TherapyEngine $engine;

    public function mount(TherapyEngine $engine): void
    {
        $this->engine   = $engine;
        $this->ranges   = $engine->getDisplayRanges();
        $this->maxRates = $engine->getTherapyMax();
        $this->units    = $engine->getTherapyBase(); // Get clinical units

        $this->loadSeries();
    }

    // private function loadSeries(): void
    // {
    //     $since = Carbon::now()->subMinutes($this->windowMinutes);

    //     $rows = TherapyReading::where('measured_at', '>=', $since)
    //         ->orderBy('measured_at')
    //         ->get();
            
    //     // --------------------------------------------------------------------------------------
    //     // **!!! CRITICAL - DUMMY VITAL DATA !!!**
    //     // You MUST replace this with a real JOIN to your 'patient_vitals' or 'labs' table.
    //     $vitals = $this->getDummyVitals($since, $this->windowMinutes);
    //     // --------------------------------------------------------------------------------------

    //     $chart = [];
    //     $metrics = $this->initializeMetricSeries(); // Initialize empty metric series

    //     foreach ($rows as $row) {
    //         $tIso = Carbon::parse($row->measured_at)->toIso8601String();
    //         $rate = (float) $row->rate;
    //         $timeLabel = Carbon::parse($row->measured_at)->format('H:i');
            
    //         // chartSeries: normalized % for primary chart (Y1)
    //         $chart[$row->therapy][] = [
    //             'x' => $tIso,
    //             'y' => $this->engine->normaliseRate($row->therapy, $rate),
    //         ];
    //         if (isset($vitals[$timeLabel]['MAP'])) {
    //             $metrics['MAP'][] = [
    //                 'x' => $tIso,
    //                 'y' => $vitals[$timeLabel]['MAP'],
    //             ];
    //         }
    //     }
        
    //     // Ensure all metrics are unique and ordered by time for the line graph
    //     $this->triggerMetricSeries = $this->cleanMetricSeries($metrics);
    //     $this->chartSeries = $chart;
    // }

    private function loadSeries(): void
    {
        $since = Carbon::now()->subMinutes($this->windowMinutes);

        // 1️⃣ Load therapy readings (as before)
        $rows = TherapyReading::where('measured_at', '>=', $since)
            ->orderBy('measured_at')
            ->get();

        // 2️⃣ Load real sensor readings from new table
        $sensorRows = SensorReading::where('measured_at', '>=', $since)
            ->orderBy('measured_at')
            ->get();

        $chart = [];
        $metrics = $this->initializeMetricSeries(); // initialize empty array

        // 3️⃣ Build therapy chart series (dose)
        foreach ($rows as $row) {
            $tIso = Carbon::parse($row->measured_at)->toIso8601String();
            $rate = (float) $row->rate;

            $chart[$row->therapy][] = [
                'x' => $tIso,
                'y' => $this->engine->normaliseRate($row->therapy, $rate),
            ];
        }

        // 4️⃣ Build sensor/metric chart series
        foreach ($sensorRows as $s) {
            $tIso = Carbon::parse($s->measured_at)->toIso8601String();
            $name = $s->name;
            $value = (float) $s->value;

            // Include only selected metrics for chart (e.g. MAP, Glucose)
            if (!isset($metrics[$name])) {
                continue; // skip unknown sensors
            }

            $metrics[$name][] = [
                'x' => $tIso,
                'y' => $value,
            ];
        }

        // 5️⃣ Clean up and assign
        $this->triggerMetricSeries = $this->cleanMetricSeries($metrics);
        $this->chartSeries = $chart;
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
        return view('livewire.icu-dashboard-new-3', [
            'chartSeries' => $this->chartSeries,
            'triggerMetricSeries' => $this->triggerMetricSeries,
            'ranges' => $this->ranges,
            'maxRates' => $this->maxRates,
            'units' => $this->units, 
             'therapyMaxJson' => json_encode($this->maxRates, JSON_THROW_ON_ERROR),
        ]);
    }
}