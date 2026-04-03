<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\SensorReading;
use App\Models\Conflicts;
use Illuminate\Support\Collection;

class HeatMapSensorDashboard extends Component
{
    /** Latest reading per sensor (with history & intensity attached). */
    public Collection $latest;

    public Collection $insulin;
    public Collection $glucose;
    public Collection $conflicts;

    /** Average intensity per domain (for header tint or summaries). */
    public Collection $domainIntensities;

    /** Sensors grouped by domain for the heatmap squares row. */
    public Collection $domainSensors;

    /** Domain base colors (RGB) for square coloring. */
    public array $domainColors = [
        'Cardiovascular' => [74, 144, 226],
        'Metabolic'      => [93, 183, 161],
        'Renal / CRRT'   => [155, 143, 193],
        'Inflammatory'   => [242, 139, 130],
        'Support'        => [122, 133, 147],
    ];

    /** Optional UI threshold for “high” indication on a square. */
    public float $threshold = 0.7;

    public function mount(): void
    {
        $this->loadData();
    }

    public function render()
    {
        return view('livewire.heat-map-sensor-dashboard');
    }

    public function refreshData(): void
    {
        $this->loadData();
    }

    protected function loadData(): void
    {
        // Get the most recent row *per sensor name*
        // channel -> domain map from config
        $domainMap = collect(config('icu_domains', []))
            ->flatMap(fn ($channels, $domain) =>
                collect($channels)->mapWithKeys(fn ($c) => [$c => $domain])
            )->toArray();

        $latest = SensorReading::select('name', 'value', 'pct_of_ref', 'measured_at')
        ->whereIn('name', ['IL6','MAP','SerumLactate','Glucose','INR'])
        ->whereIn('id', function ($query) {
            $query->selectRaw('MAX(id)')
                ->from('sensor_readings')
                ->groupBy('name');
        })
        ->orderBy('name')
        ->get();

        // 1️⃣ Map from config (channel → domain)
        $domainMap = collect(config('icu_domains', []))
            ->flatMap(fn ($channels, $domain) =>
                collect($channels)->mapWithKeys(fn ($c) => [$c => $domain])
            )
            ->toArray();

        // 2️⃣ Build therapy → domain map
        $therapyMap = \App\Models\TherapyReading::select('therapy')
            ->distinct()
            ->pluck('therapy')
            ->mapWithKeys(fn ($t) => [$t => $t]) // or map to your own domain name if needed
            ->toArray();

		foreach ($latest as $sensor) {
			// last 10 values
			$history = SensorReading::where('name', $sensor->name)
				->orderBy('measured_at', 'desc')
				->limit(10)
				->pluck('value')
				->reverse()
				->values();

			$sensor->history = $history;
			$series = $history->toArray();
			$idx    = count($series) - 1;

			$sev = $this->zScore($series, $idx);
			$sensor->intensity = max(0.0, min($sev / 3, 1.0));

			// Try config map first, then therapy map
			$domain = $domainMap[$sensor->name]
				?? $therapyMap[$sensor->name]
				?? 'Unmapped';
				
			$sensor->domain = $domain;
		}
		
		$domainIntensities = collect($latest)
			->groupBy('domain')
			->map(fn ($g) => $g->avg('intensity') ?? 0.0);

        // Sensors grouped by domain -> used to render the squares
        $domainSensors = collect($latest)->groupBy('domain');

        // Other series you already chart
        $insulin = SensorReading::where('name', 'Insulin dose')
            ->orderBy('measured_at', 'asc')
            ->limit(60)
            ->pluck('value');

        $glucose = SensorReading::where('name', 'Glucose')
            ->orderBy('measured_at', 'asc')
            ->limit(60)
            ->pluck('value');

        $conflicts = Conflicts::latest()->limit(50)->get();

        // Publish to view (reactive)
        $this->latest            = $latest;
        $this->insulin           = $insulin;
        $this->glucose           = $glucose;
        $this->conflicts         = $conflicts;
        $this->domainIntensities = $domainIntensities;
        $this->domainSensors     = $domainSensors;
    }

    /**
     * z-score helper (absolute)
     */
    protected function zScore(array $arr, int $i): float
    {
        $n = count($arr);
        if ($n === 0 || $i < 0 || $i >= $n) {
            return 0.0;
        }

        $mean = array_sum($arr) / $n;

        $variance = 0.0;
        foreach ($arr as $v) {
            $variance += ($v - $mean) ** 2;
        }
        $std = sqrt($variance / max($n, 1));

        return $std == 0.0 ? 0.0 : abs(($arr[$i] - $mean) / $std);
    }
}
