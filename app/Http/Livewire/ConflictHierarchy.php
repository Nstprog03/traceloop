<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Conflict;
use Carbon\Carbon;

class ConflictHierarchy extends Component
{
    public int $decisionId;

    public array $pyramid = [];
    public array $tree    = [];

    public float $currentCutoff = 0.30;

    protected $listeners = ['conflicts:update' => 'loadData'];

    public function mount(int $decisionId): void
    {
        $this->decisionId    = $decisionId;
        $this->currentCutoff = $this->clamp01((float) config('traceloop.risk_cutoff', 0.30));
        $this->loadData();
    }

    public function setCutoff($val): void
    {
        $this->currentCutoff = $this->clamp01((float) $val);
        $this->loadData(); // rebuild with the new cutoff
    }

    public function updatedCurrentCutoff($val): void
    {
        // If you use wire:model on the slider, this will reactively rebuild
        $this->setCutoff($val);
    }

    private function clamp01(float $v): float
    {
        return max(0.0, min(1.0, $v));
    }

    public function loadData(): void
    {
        // Use live slider value, fallback to config if somehow empty
        $cutoff  = is_numeric($this->currentCutoff) ? $this->clamp01((float) $this->currentCutoff)
                                                    : $this->riskCutoff();
        $weights = config('traceloop.risk_weights', ['severity' => 0.7, 'scope' => 0.3]);

        // 1) Fetch recent conflicts
        $rows = Conflict::where('decision_id', $this->decisionId)
            ->where('created_at', '>', Carbon::now()->subHours(12))
            ->orderByDesc('created_at')
            ->groupBy('kind', 'scope')
            ->get();

        // 2) Compute risk and drop those below cutoff
        $rows = $rows->map(function ($c) use ($weights) {
                $sev   = $this->normalizeSeverity((string) $c->severity);
                $scope = $this->normalizeScope((string) ($c->scope ?? ''));

                // Weighted risk in 0..1
                $risk = ($weights['severity'] ?? 0.7) * $sev
                      + ($weights['scope']    ?? 0.3) * $scope;

                $c->computed_risk = $this->clamp01($risk);
                return $c;
            })
            ->filter(fn ($c) => $c->computed_risk >= $cutoff)
            ->values();

        // 3) Pyramid meta
        $this->pyramid = [
            2 => ['label' => 'Layer 2 – Optimizer',   'count' => 0, 'color' => 'bg-green-400'],
            1 => ['label' => 'Layer 1 – Guard-Rails', 'count' => 0, 'color' => 'bg-yellow-400'],
            0 => ['label' => 'Layer 0 – Reflex',      'count' => 0, 'color' => 'bg-red-400'],
        ];

        // 4) Build tree (and expose computed_risk to the UI)
        $this->tree = collect($rows)
            // If your model truly has a `layer` column (0/1/2), this is fine.
            // If not, adjust this grouping key accordingly.
            ->groupBy('layer')
            ->map(fn ($layerRows) =>
                $layerRows->map(function ($c) {
                    return [
                        'id'          => $c->id,
                        'kind'        => $c->kind,
                        'severity'    => $c->severity,
                        'scope'       => $c->scope,
                        'risk'        => round($c->computed_risk, 3),
                        'reason'      => $c->reason,
                        'resolution'  => $c->resolution,
                        'when'        => $c->created_at->diffForHumans(),
                    ];
                })->values()
            )->toArray();

        // apply roll-up counts
        foreach ($this->pyramid as $layer => &$meta) {
            $meta['count'] = isset($this->tree[$layer]) ? count($this->tree[$layer]) : 0;
        }
        unset($meta); // safety for reference
    }

    public function render()
    {
        return view('livewire.conflict-hierarchy');
    }

    // ── Helpers ────────────────────────────────────────────────────

    private function riskCutoff(): float
    {
        $v = (float) config('traceloop.risk_cutoff', 0.30);
        return $this->clamp01($v);
    }

    private function normalizeSeverity(string $raw): float
    {
        $map = array_change_key_case(config('traceloop.severity_map', []), CASE_LOWER);
        $s   = strtolower(trim($raw));

        if (isset($map[$s])) {
            return $this->clamp01((float) $map[$s]);
        }

        if (preg_match('/^\d*\.?\d+$/', $s)) {
            $n = (float) $s;
            if ($n <= 1.0) return $this->clamp01($n);
            if ($n <= 10.0) return $this->clamp01($n / 10.0);
            if ($n <= 100.0) return $this->clamp01($n / 100.0);
        }

        if (preg_match('/^s\s*([0-5])$/i', $s, $m)) {
            $n = (int) $m[1];              // S0..S5
            return $this->clamp01($n / 5);
        }

        return 0.4; // fallback
    }

    private function normalizeScope(string $raw): float
    {
        $map = array_change_key_case(config('traceloop.scope_map', []), CASE_LOWER);
        $s   = strtolower(trim($raw));

        if (isset($map[$s])) {
            return $this->clamp01((float) $map[$s]);
        }

        if (preg_match('/^\d*\.?\d+$/', $s)) {
            $n = (float) $s;
            if ($n <= 1.0) return $this->clamp01($n);
            if ($n <= 10.0) return $this->clamp01($n / 10.0);
            if ($n <= 100.0) return $this->clamp01($n / 100.0);
        }

        return 0.25; // fallback
    }
}
