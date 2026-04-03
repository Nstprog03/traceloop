<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Carbon\Carbon;
use App\Models\TherapyReading;
use App\Services\TherapyEngine;

class IcuDashboardNew extends Component
{
    public array $chartSeries = [];
    public array $metricSeries = [];
    public array $ranges = [];
    public array $maxRates = [];

    protected int $windowMinutes = 60;
    private TherapyEngine $engine;

    public function mount(TherapyEngine $engine): void
    {
        $this->engine   = $engine;
        $this->ranges   = $engine->getDisplayRanges();
        $this->maxRates = $engine->getTherapyMax();

        $this->loadSeries();
    }

    private function loadSeries(): void
    {
        $since = Carbon::now()->subMinutes($this->windowMinutes);

        $rows = TherapyReading::where('measured_at', '>=', $since)
            ->orderBy('measured_at')
            ->get();

        $chart = [];
        $metrics = [];

        foreach ($rows as $row) {
            $tIso = Carbon::parse($row->measured_at)->toIso8601String();
            $rate = (float) $row->rate;

            // chartSeries: normalised %
            $chart[$row->therapy][] = [
                'x' => $tIso,
                'y' => $this->engine->normaliseRate($row->therapy, $rate),
            ];

            // metricSeries: attach raw metric values if available
            // (assuming you extend TherapyReading or join labs/vitals later)
            // For now just leave empty or fill when you have metric data.
        }

        $this->chartSeries = $chart;
        $this->metricSeries = $metrics;
    }

    public function render()
    {
        return view('livewire.icu-dashboard-new', [
            'chartSeries' => $this->chartSeries,
            'metricSeries'=> $this->metricSeries,
            'ranges'      => $this->ranges,
            'maxRates'    => $this->maxRates,
        ]);
    }
}
