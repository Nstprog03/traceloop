<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Arr;

class IcuDashboardHiten extends Component
{
    /**
     * Historian-style data
     * [
     *   'timestamps' => [..epoch-ms..],
     *   'channels'   => ['IL-6' => [...], 'Glucose' => [...], ...]
     * ]
     */
    public array $data = [];

    /** channel → domain */
    public array $domainMap = [];

    /** Five tiles on the top ribbon */
    public array $prioritySignals = [];

    /** 1-min or 5-min */
    public int $bucketMinutes = 1;

    /** UI state (drawer preselects signals by domain) */
    public ?string $selectedDomain = null;

    /** Toggle override state (e.g., CRRT manual) per domain/bucket for hatch overlay */
    public array $overrideFlags = []; // [bucketIdx => ['Renal/CRRT' => true]]

    // ---------------- Lifecycle ----------------

    public function mount(): void
    {
        // ---- DEMO stub ----
        $points = 61; // past 60 min, 1-min cadence
        $now = now();
        $this->data = [
            'timestamps' => collect(range(0, $points - 1))
                ->map(fn ($m) => $now->clone()->subMinutes(($points - 1) - $m)->timestamp * 1000)
                ->toArray(),
            'channels'   => [
                'IL-6'     => array_map(fn() => rand(8, 42), range(1, $points)),
				'Lactate'  => array_map(fn() => rand(1, 5), range(1, $points)),
				'MAP'      => array_map(fn() => rand(55, 85), range(1, $points)),
				'Glucose'  => array_map(fn() => rand(140, 195), range(1, $points)),
				'INR'      => array_map(fn() => Arr::random([1.1, 1.2, 3.9, 4.4]), range(1, $points)),
				'Insulin'  => array_map(fn() => rand(0, 12), range(1, $points)),
				'Creatinine' => array_map(fn() => rand(0, 3), range(1, $points)),
				'CRRT Dose'  => array_map(fn() => rand(0, 35), range(1, $points)),
            ],
        ];

        $this->domainMap = [
            'MAP'         => 'Cardiovascular',
            'IL-6'        => 'Inflammatory',
            'Lactate'     => 'Metabolic',
            'Glucose'     => 'Metabolic',
            'Insulin'     => 'Metabolic',
            'INR'         => 'Support',
            'Creatinine'  => 'Renal/CRRT',
            'CRRT Dose'   => 'Renal/CRRT',
        ];

        $this->prioritySignals = ['IL-6', 'Lactate', 'MAP', 'Glucose', 'INR'];

        // Demo: mark some override windows for Renal/CRRT
        $this->overrideFlags = [
            35 => ['Renal/CRRT' => true],
            36 => ['Renal/CRRT' => true],
            37 => ['Renal/CRRT' => true],
        ];
    }

    // ---------------- Stats helpers ----------------

    public function zScore(array $series, int $i): float
    {
        $n = count($series);
        if ($n === 0) return 0;
        $mu = array_sum($series) / $n;
        $var = 0.0;
        foreach ($series as $v) {
            $var += ($v - $mu) ** 2;
        }
        $sigma = sqrt($var / max($n, 1));
        if ($sigma == 0) return 0.0;
        return abs(($series[$i] - $mu) / $sigma);
    }

    /** Per-bucket domain severity + offenders.
     * Returns:
     * [
     *   bucketIdx => [
     *     'domainSev'  => ['Metabolic' => 2.4, ...],
     *     'offenders'  => ['Metabolic' => [ ['key'=>'Glucose','value'=>182,'z'=>2.8], ... ]],
     *   ]
     * ]
     */
    public function domainBuckets(): array
    {
        $buckets = [];
        if (empty($this->data['timestamps'])) return $buckets;

        $ts0 = $this->data['timestamps'][0];
        $bucketSize = $this->bucketMinutes * 60 * 1000;

        foreach ($this->data['timestamps'] as $idx => $ts) {
            $b = intdiv($ts - $ts0, $bucketSize);
            $domainSev = $buckets[$b]['domainSev'] ?? [];
            $offenders = $buckets[$b]['offenders'] ?? [];

            foreach ($this->data['channels'] as $ch => $series) {
                $dom = $this->domainMap[$ch] ?? 'Support';
                $z   = $this->zScore($series, $idx);

                // Threshold-breach flag (stub): treat z>=2 as breach
                $breach = $z >= 2 ? $z : 0;
                $sev = max($z, $breach);

                $domainSev[$dom] = isset($domainSev[$dom]) ? max($domainSev[$dom], $sev) : $sev;

                $offenders[$dom][] = [
                    'key'   => $ch,
                    'value' => $series[$idx] ?? null,
                    'z'     => round($z, 2),
                    // Stub intervention: pretend times for a couple drugs
                    'last_intervention' => $this->fakeIntervention($ch, $idx),
                ];
            }

            // Sort offenders in each domain by z desc & keep top 3
            foreach ($offenders as $dom => $list) {
                usort($list, fn($a, $b) => $b['z'] <=> $a['z']);
                $offenders[$dom] = array_slice($list, 0, 3);
            }

            $buckets[$b] = [
                'domainSev' => $domainSev,
                'offenders' => $offenders,
            ];
        }

        return $buckets;
    }

    /** Fake "last intervention" text for demo purposes */
    protected function fakeIntervention(string $channel, int $idx): ?string
    {
        $minsAgo = max(0, 45 - ($idx % 50)); // vary a bit
        return match ($channel) {
            'IL-6'       => "Tocilizumab 0 μg kg⁻¹ last {$minsAgo} min",
            'Glucose'    => "Insulin bolus 0 U last {$minsAgo} min",
            'Insulin'    => "Infusion rate check last {$minsAgo} min",
            'CRRT Dose'  => "CRRT setting review last {$minsAgo} min",
            default      => null,
        };
    }

    // ---------------- UI actions ----------------

    public function openDomain(string $domain): void
    {
        $this->selectedDomain = $domain;
    }

    public function closeDrawer(): void
    {
        $this->selectedDomain = null;
    }

    // ---------------- Render ----------------

    public function render()
    {
        $buckets = $this->domainBuckets();
        $domains = ['Cardiovascular','Metabolic','Renal/CRRT','Inflammatory','Support'];

        return view('livewire.icu-dashboard-hiten', [
            'buckets'        => $buckets,
            'domains'        => $domains,
            'bucketMinutes'  => $this->bucketMinutes,
            'overrideFlags'  => $this->overrideFlags,
        ]);
    }
}
