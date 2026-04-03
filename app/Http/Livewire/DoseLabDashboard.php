<?php
/**
 * Livewire component + Blade view stripped of all sensor logic.
 * Only Therapy (dose) lines and Lab scatter-points remain.
 *
 * ────────────────────────────────────────────────────────────────────────────────
 * 1.  app/Http/Livewire/DoseLabDashboard.php  (drop into your app)
 * 2.  resources/views/livewire/dose-lab-dashboard.blade.php  (view)
 * ------------------------------------------------------------------------------
 */

// ────────────────────────────────────────────────────────────────────────────────
// 1 ▪ app/Http/Livewire/DoseLabDashboard.php
// ────────────────────────────────────────────────────────────────────────────────
namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\TherapyReading;   // ← make sure model names match your code-base
use App\Models\LabReading;
use Carbon\Carbon;

class DoseLabDashboard extends Component
{
    /** How many minutes of history to show */
    public int $windowMinutes = 15;

    /** Injected into the Blade view (initial page-load) */
    public array $doseSeries = [];
    public array $labSeries  = [];

    public function mount(): void
    {
        $this->loadSeries();
    }

    /** Pull fresh rows from DB and rebuild the two datasets */
    public function loadSeries(): void
    {
        $from = now()->subMinutes($this->windowMinutes);

        // ────────────── Dose lines ──────────────
        $doses = TherapyReading::query()
            ->where('measured_at', '>=', $from)
            ->orderBy('measured_at')
            ->get()
            ->groupBy('drug');          // assume a "drug" column exists

        $this->doseSeries = $doses->map(fn ($points, $drug) => [
            'label'       => $drug,
            'data'        => $points->map(fn ($p) => [
                'x' => Carbon::parse($p->measured_at)->toIso8601String(),
                'y' => $p->rate,     // or whatever numeric field you store
            ]),
            'borderWidth' => 2,
            'fill'        => false,
            'yAxisID'     => 'y-doses',
            'tension'     => 0.3,
        ])->values()->all();

        // ────────────── Lab scatter-points ──────────────
        $labs = LabReading::query()
            ->where('measured_at', '>=', $from)
            ->orderBy('measured_at')
            ->get()
            ->groupBy('metric');        // assume a "metric" column exists

        $this->labSeries = $labs->map(fn ($points, $metric) => [
            'label'       => $metric.' (Lab)',
            'data'        => $points->map(fn ($p) => [
                'x' => Carbon::parse($p->measured_at)->toIso8601String(),
                'y' => $p->value,
            ]),
            'type'        => 'scatter',
            'pointRadius' => 5,
            'yAxisID'     => 'y-labs',
        ])->values()->all();
    }

    /** Called by Alpine / Livewire poll-timer every second */
    public function pollNewData(): void
    {
        $this->loadSeries();

        $this->dispatchBrowserEvent('icu-data', [
            'doses' => $this->doseSeries,
            'labs'  => $this->labSeries,
        ]);
    }

    public function render()
    {
        return view('livewire.dose-lab-dashboard');
    }
}
