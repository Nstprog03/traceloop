<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Carbon\Carbon;
use App\Models\TherapyReading;
use App\Services\TherapyEngine;

class IcuDashboardNew2 extends Component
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

    private function loadSeries(): void
    {
        $since = Carbon::now()->subMinutes($this->windowMinutes);

        $rows = TherapyReading::where('measured_at', '>=', $since)
            ->orderBy('measured_at')
            ->get();
            
        // --------------------------------------------------------------------------------------
        // **!!! CRITICAL - DUMMY VITAL DATA !!!**
        // You MUST replace this with a real JOIN to your 'patient_vitals' or 'labs' table.
        $vitals = $this->getDummyVitals($since, $this->windowMinutes);
        // --------------------------------------------------------------------------------------

        $chart = [];
        $metrics = $this->initializeMetricSeries(); // Initialize empty metric series

        foreach ($rows as $row) {
            $tIso = Carbon::parse($row->measured_at)->toIso8601String();
            $rate = (float) $row->rate;
            $timeLabel = Carbon::parse($row->measured_at)->format('H:i');
            
            // chartSeries: normalized % for primary chart (Y1)
            $chart[$row->therapy][] = [
                'x' => $tIso,
                'y' => $this->engine->normaliseRate($row->therapy, $rate),
            ];
            
            // For the dual-axis, we need a single, representative metric. We'll use MAP.
            // This is complex for a single chart, but we must plot *something*.
            // We'll use the raw MAP value for the secondary Y2 axis.
            if (isset($vitals[$timeLabel]['MAP'])) {
                $metrics['MAP'][] = [
                    'x' => $tIso,
                    'y' => $vitals[$timeLabel]['MAP'],
                ];
            }
        }
        
        // Ensure all metrics are unique and ordered by time for the line graph
        $this->triggerMetricSeries = $this->cleanMetricSeries($metrics);
        $this->chartSeries = $chart;
    }
    
    // Initialize metric series array for all unique time points
    private function initializeMetricSeries(): array
    {
        // Add other metrics (like Glucose) if you decide to plot them separately
        return ['MAP' => []];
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
        return view('livewire.icu-dashboard-new-2', [
            'chartSeries' => $this->chartSeries,
            'triggerMetricSeries' => $this->triggerMetricSeries,
            'ranges' => $this->ranges,
            'maxRates' => $this->maxRates,
            'units' => $this->units, 
             'therapyMaxJson' => json_encode($this->maxRates, JSON_THROW_ON_ERROR),
        ]);
    }
}