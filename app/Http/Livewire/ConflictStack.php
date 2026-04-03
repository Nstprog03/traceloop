<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Collection;

class ConflictStack extends Component
{
    public float $riskCutoff = 0.10;

    /** @var array<string,int> */
    public array $triangles = ['sensor' => 0, 'kind' => 0, 'scope' => 0, 'severity' => 0, '+15m' => 0];

    /** @var array<int,float> */
    public array $debugDump = []; // for dev overlay

    /** @var array<int,array> shape: [{ key, label, count, color, conflicts: [{ id, rule, status, risk }] }] */
    public array $conflictStack = [];

    public function mount(array $conflictStack, float $riskCutoff = 0.10): void
    {
        $this->conflictStack = $conflictStack;
        $this->riskCutoff    = $riskCutoff;
        $this->recompute();
    }

    public function updatedRiskCutoff(): void
    {
        $this->recompute();
    }

    /** Main work-horse: rebuild conflict tallies from provided buckets */
    protected function recompute(): void
    {
        $this->triangles = ['sensor' => 0, 'kind' => 0, 'scope' => 0, 'severity' => 0, '+15m' => 0];

        /** @var Collection<int,float> $riskDist */
        $riskDist = collect();

        foreach ($this->conflictStack as $tier) {
            $key = $tier['key'] ?? '';
            // Map controller's 'time' tier to '+15m' UI slot
            $bucket = $key === 'time' ? '+15m' : $key;

            if (!isset($this->triangles[$bucket])) {
                continue;
            }

            foreach ($tier['conflicts'] as $c) {
                $risk = (float) ($c['risk'] ?? 0);
                $riskDist->push($risk);

                if ($risk >= $this->riskCutoff) {
                    $this->triangles[$bucket]++;
                }
            }
        }

        $this->debugDump = $riskDist->take(10)->all();
    }

    public function render()
    {
        return view('livewire.conflict-stack');
    }
}
