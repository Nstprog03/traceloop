<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\SensorReading;
use App\Models\Conflicts;
use App\Models\TherapyReading;
use Illuminate\Support\Collection;

class HeatMaps extends Component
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
        'Cardiovascular' => [95, 177, 255],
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
        return view('livewire.heat-maps');
    }

    public function refreshData(): void
    {
        $this->loadData();
    }

    protected function loadData(): void
{
    // Get the most recent row *per sensor name*
    $latest = SensorReading::select('name', 'value', 'pct_of_ref', 'measured_at')
        ->whereIn('id', function ($query) {
            $query->selectRaw('MAX(id)')
                ->from('sensor_readings')
                ->groupBy('name');
        })
        ->orderBy('name')
        ->get();

    // channel -> domain map from config
    $domainMap = collect(config('icu_domains', []))
        ->flatMap(fn ($channels, $domain) =>
            collect($channels)->mapWithKeys(fn ($c) => [$c => $domain])
        )
        ->toArray();

    // Limit therapy readings to recent ones to avoid memory overload
    $therapyRows = \App\Models\TherapyReading::where('measured_at', '>=', now()->subHours(12))
        ->select('therapy', 'measured_at')
        ->get();

    foreach ($latest as $sensor) {
        // last N values per sensor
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

        // --- Determine domain ---
        $domain = $domainMap[$sensor->name] ?? null;

        if (!$domain) {
            // Fallback from therapy_readings: pick the closest in time
            $closest = $therapyRows
                ->map(function ($row) use ($sensor) {
                    try {
                        $t1 = \Carbon\Carbon::parse($row->measured_at);
                        $t2 = \Carbon\Carbon::parse($sensor->measured_at);
                        $row->time_diff = abs($t1->diffInSeconds($t2));
                    } catch (\Throwable $e) {
                        $row->time_diff = PHP_INT_MAX;
                    }
                    return $row;
                })
                ->sortBy('time_diff')
                ->first();

            $domain = $closest?->therapy ?? 'Unmapped';
        }

        $sensor->domain = $domain;
    }

    // Average intensity per domain
    $domainIntensities = collect($latest)
        ->groupBy('domain')
        ->map(fn ($group) => $group->avg('intensity') ?? 0.0);

    // Sensors grouped by domain
    $domainSensors = collect($latest)->groupBy('domain');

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
