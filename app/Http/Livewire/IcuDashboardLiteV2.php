<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Carbon\Carbon;
use App\Models\TherapyReading;
use App\Models\Conflicts;
use App\Models\LabReading;
use App\Services\TherapyEngine;
use App\Models\SensorReading;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection; 
use Symfony\Component\Process\Process;
use Illuminate\Support\Str;
use App\Models\LabTrendVote;
use Illuminate\Support\Facades\Auth;

class IcuDashboardLiteV2 extends Component
{
    // The main chart series now holds normalized doses for ALL therapies
    public array $chartSeries = [];
    public string $patientId;
    protected array $labNames = [
        'Potassium',
        'Magnesium',
        'Calcium',
        'Sodium',
        'Lactate',
    ];

    protected array $doseNames = [
        'Dextrose',
        'Insulin',
        'KCl',
        'Norepi',
    ];

    protected array $sensorNames = [
        'Glucose',
        'MAP',
        'Temp',
        'SpO2',
        'Mg2',
    ];

     private array $sensorGapsMin = [
        'Glucose'       => 60,
        'Temp'          => 60,
        'MAP'           => 60,
        'SpO2'          => 15,
        'Mg2'           => 14400,
    ];

    protected array $required = [
        'Dextrose',
        'Insulin',
        'KCl',
        'Norepi',
        'Glucose',
        'MAP',
        'Temp',
        'SpO2',
        'Mg2',
        'Glucose',
        'Temp'   ,
        'MAP'    ,
        'SpO2',
        'Mg2',
        'Potassium',
        'Magnesium',
        'Calcium',
        'Sodium',
        'Lactate',
    ];
    
    // New: Holds the related metric series (e.g., MAP, Glucose) on the same time scale
    public array $triggerMetricSeries = []; 
    
    public array $ranges = [];
    public Collection $latest;
    
    public array $overrides = [
        // IL-6: often spans orders of magnitude; be tolerant, only flag big deviations.
        'IL6' => [
            'critical'      => ['low' => 40,  'high' => 300],   // <40% or >300% -> critical
            'less_critical' => ['low' => 70,  'high' => 180],   // <70% or >180% -> less_critical
        ],

        // MAP (Mean Arterial Pressure): tighter control around normal.
        'MAP' => [
            'critical'      => ['low' => 70,  'high' => 130],   // <70% or >130%
            'less_critical' => ['low' => 85,  'high' => 115],   // <85% or >115%
        ],

        // Serum Lactate: mainly concerned with high; keep low tolerances wider.
        'SerumLactate' => [
            'critical'      => ['low' => 50,  'high' => 220],   // very low or very high
            'less_critical' => ['low' => 80,  'high' => 150],   // mild low/high
        ],

        // Glucose: both hypo and hyper matter; use asymmetric-ish bands.
        'Glucose' => [
            'critical'      => ['low' => 60,  'high' => 200],   // <60% or >200%
            'less_critical' => ['low' => 80,  'high' => 140],   // <80% or >140%
        ],

        // INR: mostly worried about high, but low can be risky too; keep fairly tight.
        'INR' => [
            'critical'      => ['low' => 60,  'high' => 180],   // <60% or >180%
            'less_critical' => ['low' => 80,  'high' => 120],   // <80% or >120%
        ],
    ];
    public array $heatmapViewData  = [];
    public $conflicts;
    public array $maxRates = [];
    public array $labHoldSeries = [];
    public array $units = []; // Added for clinical unit display
    protected $listeners = ['refreshChart' => 'loadSeries'];
    protected int $windowMinutes = 720;
     public Collection $domainIntensities;
    public Collection $domainSensors;
    public array $domainColors = [
        'Cardiovascular' => [74, 144, 226],
        'Metabolic'      => [93, 183, 161],
        'Renal / CRRT'   => [155, 143, 193],
        'Inflammatory'   => [242, 139, 130],
        'Support'        => [122, 133, 147],
    ];
    public float $threshold = 0.7;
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
        $this->patientId = 6; 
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
    ];

    public function loadSeries(): void
    {

        $since = Carbon::now()->subMinutes($this->windowMinutes);
        $since1 = Carbon::now()->subMinutes(1);
        $this->neededSensors = array_keys($this->sensorGapsMin);
        $sensorGapCaseSecs  = $this->buildGapCaseSeconds('name',     $this->sensorGapsMin);

         $sensorRows = SensorReading::query()
                    // ->leftJoin('conflicts', 'conflicts.sensor_reading_id', '=', 'sensor_readings.id')
                    ->where('sensor_readings.measured_at', '>=', $since1)
                    ->select([
                        'sensor_readings.id',
                        'sensor_readings.name',
                        'sensor_readings.value',
                        'sensor_readings.pct_of_ref',
                        'sensor_readings.measured_at',
                        // DB::raw('MAX(conflicts.id) as conflict_id'),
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

        $sensorGroups = $sensorRows->groupBy('name');
        $this->lastSensorId = $sensorRows->max('id') ?: null;

        $chart = [];

       
        $metrics = $this->initializeMetricSeries();

       $labRows = LabReading::query()
        ->select([
            'lab_readings.id',
            'lab_readings.name',
            'lab_readings.value',
            'lab_readings.pct_of_ref',
            'lab_readings.measured_at',
            'lab_readings.is_aging',
            'conflicts.id as conflict_id',
            'conflicts.reason',
        ])
        ->leftJoin('conflicts', 'conflicts.lab_reading_id', '=', 'lab_readings.id')
        ->where('lab_readings.measured_at', '>=', $since)
        // ->where('lab_readings.is_aging', '=', 0)
        ->whereIn('lab_readings.name', $this->required)
        // ->where('lab_readings.is_recommendation', 0)
        ->orderBy('lab_readings.measured_at')
        ->get();
    //   $labRows = LabReading::query()
    //     ->select([
    //         'lab_readings.id',
    //         'lab_readings.name',
    //         'lab_readings.value',
    //         'lab_readings.pct_of_ref',
    //         'lab_readings.measured_at',
    //         DB::raw('(
    //             SELECT MAX(c.id)
    //             FROM conflicts c
    //             WHERE c.lab_reading_id = lab_readings.id
    //         ) AS conflict_id'),
    //     ])
    //     ->where('measured_at', '>=', $since)
    //     // ->whereIn('name', $neededLabs)
    //     ->orderBy('lab_readings.measured_at')
    //     ->get();
        $labGroups = $labRows->groupBy('name');
        $labHoldSeries = [];
        $nowIso   = Carbon::now()->toIso8601String();
        $windowStartIso = $since->toIso8601String();
        foreach ($labGroups as $name => $group) {
            //  $sorted = $group->sortBy('measured_at')->values();
            //  if ($sorted->isEmpty()) {
            //         continue;
            //     }
            // if (!array_key_exists($name, $metrics)) continue;

            $metrics[$name] = $group->map(static function ($s) {
                return [
                    'id'          => (int) $s->id,
                    'x'           => $s->measured_at->toIso8601String(),
                    'y'           => (float) $s->value,
                    'pct'         => $s->pct_of_ref !== null ? (float) $s->pct_of_ref : null,
                    'conflict_id' => $s->conflict_id !== null ? (int) $s->conflict_id : null,
                     'is_aging'    => (bool) $s->is_aging,
                ];
            })->values()->toArray();
            $sorted = $group->sortBy('measured_at')->values();
            // if ($sorted->isEmpty()) {
            //     continue;
            // }

            // $series = [];

            // // 1) extend first lab backwards to window start
            // $first = $sorted->first();
            // $firstVal = (float) $first->value;
            // $firstPct = $first->pct_of_ref !== null ? (float) $first->pct_of_ref : null;

            // $series[] = [
            //     'x'   => $windowStartIso,
            //     'y'   => $firstVal,
            //     'pct' => $firstPct,
            // ];
            // $series[] = [
            //     'x'   => $first->measured_at->toIso8601String(),
            //     'y'   => $firstVal,
            //     'pct' => $firstPct,
            // ];

            // // 2) step between labs: hold value until next sample time
            // for ($i = 0; $i < $sorted->count() - 1; $i++) {
            //     $cur  = $sorted[$i];
            //     $next = $sorted[$i + 1];

            //     $curVal = (float) $cur->value;
            //     $curPct = $cur->pct_of_ref !== null ? (float) $cur->pct_of_ref : null;

            //     $series[] = [
            //         'x'   => $cur->measured_at->toIso8601String(),
            //         'y'   => $curVal,
            //         'pct' => $curPct,
            //     ];
            //     $series[] = [
            //         'x'   => $next->measured_at->toIso8601String(),
            //         'y'   => $curVal,
            //         'pct' => $curPct,
            //     ];
            // }

            // // 3) extend last lab forward to "now"
            // $last = $sorted->last();
            // $lastVal = (float) $last->value;
            // $lastPct = $last->pct_of_ref !== null ? (float) $last->pct_of_ref : null;

            // $series[] = [
            //     'x'   => $last->measured_at->toIso8601String(),
            //     'y'   => $lastVal,
            //     'pct' => $lastPct,
            // ];
            // $series[] = [
            //     'x'   => $nowIso,
            //     'y'   => $lastVal,
            //     'pct' => $lastPct,
            // ];

            // $labHoldSeries[$name] = $series;
        }
        // $this->labHoldSeries = $labHoldSeries;

        /** 4️⃣ Heatmap from same groups (unchanged usage) **/
        $heatmapData = $this->computeHeatmapFromGroups($sensorGroups);
        $this->heatmapViewData = $this->formatDomainForView($heatmapData['domainSensors'], $this->domainColors);

        /** 5️⃣ Latest + last 10 history in a single query using window functions **/
        // Names to show
        $names = $this->allowedNames();

        $subQueries = [];
        foreach ($names as $n) {
            $subQueries[] = LabReading::query()
                ->select(['name','value','pct_of_ref','measured_at'])
                ->where('name', $n)
                ->where('is_aging', '=', 0)
                ->orderByDesc('measured_at')
                ->limit(10);
        }

        // Build a single UNION ALL query
        $base = array_shift($subQueries);
        foreach ($subQueries as $sq) {
            $base->unionAll($sq);
        }

        // Final fetch (ORDER BY applies to the unioned result)
        $latestAndHistory = DB::query()->fromSub($base, 't')
            ->orderBy('name')
            ->orderByDesc('measured_at')
            ->get();

        // Build latest & history (oldest→newest for sparkline)
        $grouped = $latestAndHistory->groupBy('name');

        $latest = collect();
        foreach ($grouped as $name => $items) {
            $items = $items->values();
            $latestRow = $items->first(); // already desc by measured_at
            $history  = $items->sortBy('measured_at')->pluck('value')->values();

            $latest->push((object)[
                'name'        => $name,
                'value'       => round((float)$latestRow->value,2),
                'pct_of_ref'  => $latestRow->pct_of_ref,
                'measured_at' => Carbon::parse($latestRow->measured_at),
                'history'     => $history,
            ]);
        }

        $this->latest = $latest->sortBy('name')->values();

        $this->chartSeries        = $chart;
        $this->triggerMetricSeries = $metrics;

        // Pick a primary lab for trend voting – potassium by default
       $primaryLabName = $this->labNames[0] ?? 'Potassium';

        $trend = $this->latestTrend($primaryLabName);

        $trendPayload = $trend ? [
            'lab'    => $primaryLabName,
            'dir'    => $trend->direction,
            'author' => optional($trend->user)->name,
            'until'  => optional($trend->expires_at)->toIso8601String(),
        ] : null;

        $this->dispatchBrowserEvent('icu-delta-lite', [
            // full snapshot
            'chartSeries'         => $this->chartSeries,
            'triggerMetricSeries' => $this->triggerMetricSeries,
            'heatmapViewData'     => $this->heatmapViewData,
            // 'latest'              => $this->latest->toArray(),
            // 'windowMinutes'       => $this->windowMinutes,
            'trend'               => $trendPayload,
            // 'conflicts'           => $this->conflicts ?? [],
        ]);

        // $this->dispatchBrowserEvent('icu-delta-lite', [
        //     'chartSeries'        => $this->chartSeries,
        //     'triggerMetricSeries'=> $this->triggerMetricSeries,
        //     'heatmapViewData' => $this->heatmapViewData,
        //     // 'labHoldSeries'       => $this->labHoldSeries,
        //     // 'conflicts'       => $this->conflicts,
        // ]);
    }


    protected function computeHeatmapFromGroups(Collection $sensorGroups): array
	{
		$since = Carbon::now()->subMinutes(1);
        $sensorRows = SensorReading::query()
        // ->leftJoin('conflicts', 'conflicts.sensor_reading_id', '=', 'sensor_readings.id')
        ->where('sensor_readings.measured_at', '>=', $since)
        ->select([
            'sensor_readings.id',
            'sensor_readings.name',
            'sensor_readings.value',
            'sensor_readings.pct_of_ref',
            'sensor_readings.measured_at',
            // DB::raw('MAX(conflicts.id) as conflict_id'),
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

        $sensorGroups = $sensorRows->groupBy('name');
		// 1) Build domain map from config (normalize "MAP (Sensor)" → "MAP")
		$rawConfig = config('icu_domains', []);
		$domainMap = collect($rawConfig)->flatMap(function ($channels, $domain) {
			$normDomain = $this->normalizeDomainLabel($domain);
			return collect($channels)->mapWithKeys(function ($name) use ($normDomain) {
				return [$this->normalizeName($name) => $normDomain];
			});
		})->toArray();

		$latest = collect();

		// 2) Add only configured sensors that have data
		foreach ($sensorGroups as $name => $group) {
			$key = $this->normalizeName($name);
			if (!isset($domainMap[$key])) {
				continue; // show only sensors that are defined in icu_domains
			}

			$history     = $group->sortBy('measured_at')->pluck('value')->values();
			$latestValue = $history->last() ?? 0.0;      // default 0
			$intensity   = 0.0;

			if ($history->count() > 1) {
				$arr = $history->toArray();
				$idx = count($arr) - 1;
				$sev = $this->zScore($arr, $idx);
				$intensity = max(0.0, min($sev / 3, 1.0));
			}

			$latest->push((object) [
				'name'      => $key.' (Sensor)',
				'value'     => $latestValue,
				'intensity' => $intensity,
				'domain'    => $domainMap[$key],
			]);
		}

		// 3) Back-fill any configured sensors missing from the data with value=0, intensity=0
		$seen = $latest->pluck('name')->map(fn ($n) => $this->normalizeName($n))->all();
		$allConfigured = array_keys($domainMap);
		$missing = array_diff($allConfigured, $seen);

		foreach ($missing as $key) {
			$latest->push((object) [
				'name'      => $key,
				'value'     => 0.0,
				'intensity' => 0.0,
				'domain'    => $domainMap[$key],
			]);
		}

		// 4) (Optional) Add therapies if you still want them on the heatmap; default 0s if no data
		$therapyGroups = \App\Models\TherapyReading::query()
			->select('therapy', 'rate', 'normalised', 'measured_at')
			->where('measured_at', '>=', $since)
			->get()
			->groupBy('therapy');

		foreach ($therapyGroups as $therapy => $rows) {
			$key         = $this->normalizeName($therapy);
			$history     = $rows->sortBy('measured_at')->pluck('rate')->values();
			$latestValue = $history->last() ?? 0.0; // default 0
			$intensity   = 0.0;

			if ($history->count() > 1) {
				$arr = $history->toArray();
				$idx = count($arr) - 1;
				$sev = $this->zScore($arr, $idx);
				$intensity = max(0.0, min($sev / 3, 1.0));
			}

			// Domain only if therapy name appears in config (e.g., Norepi, Insulin, Protamine, KCl, Tocilizumab)
            if(isset($domainMap[$key])) {
                $domain = $domainMap[$key];
                $latest->push((object) [
                    'name'      => $therapy,
                    'value'     => $latestValue,
                    'intensity' => $intensity,
                    'domain'    => $domain,
                ]);
            }
		}

		// 5) Ensure all UI domains exist and compute averages
		$allUiDomains = collect(array_keys($this->domainColors))
			->map(fn ($d) => $this->normalizeDomainLabel($d))
			->unique()
			->values();

		$grouped = $latest->groupBy('domain');

		// Pre-seed empty domains so they show with 0 intensity
		foreach ($allUiDomains as $d) {
			if (!isset($grouped[$d])) {
				$grouped[$d] = collect([
					(object)[
						'name'      => '—',
						'value'     => 0.0,
						'intensity' => 0.0,
						'domain'    => $d,
					],
				]);
			}
		}

		$domainSensors     = $grouped;
		$domainIntensities = $domainSensors->map(fn ($g) => $g->avg('intensity') ?? 0.0);
        // dd($domainSensors);
		return [
			'domainSensors'     => $domainSensors,
			'domainIntensities' => $domainIntensities,
		];
	}
	
    protected function zScore(array $arr, int $i): float
    {
        $n = count($arr);
        if ($n === 0 || $i < 0 || $i >= $n) return 0.0;
        $mean = array_sum($arr) / $n;
        $variance = array_sum(array_map(fn($v) => ($v - $mean) ** 2, $arr));
        $std = sqrt($variance / max($n, 1));
        return $std == 0.0 ? 0.0 : abs(($arr[$i] - $mean) / $std);
    }


    
    // Initialize metric series array for all unique time points
    private function initializeMetricSeries(): array
    {
        // Add other metrics (like Glucose) if you decide to plot them separately
        return [
            'Glucose'        => [],
            'MAP'            => [],
            'Temp' => [], // rename to your actual DB name if needed
            'SpO2'           => [],   // or 'SpO2' / 'SpO₂' etc.
        ];
    }
    public function pollNewData5s(): void
    {
        $since = Carbon::now()->subMinutes($this->windowMinutes);
        $conflicts = Conflicts::query()
        ->where('created_at', '>=', $since)
        ->latest('created_at')
        ->where('lab_reading_id', '!=', null)
        ->limit(40)
        ->get();

        $loopIds = $conflicts->pluck('id')->map(fn($x) => (string)$x)->all();
        // dd($loopIds);
        $acks = collect();
        if (!empty($loopIds)) {
            // Subquery: latest occurred_at per loop_id
            $sub = DB::table('ack_events_lab')
                ->select('loop_id', DB::raw('MAX(occurred_at) AS max_at'))
                ->whereIn('loop_id', $loopIds)
                ->groupBy('loop_id');

            // Join latest row + LEFT JOIN users for names
            $acks = DB::table('ack_events_lab as ae')
                ->joinSub($sub, 'm', function ($join) {
                    $join->on('m.loop_id', '=', 'ae.loop_id')
                        ->on('m.max_at',  '=', 'ae.occurred_at');
                })
                ->leftJoin('users as u', function ($join) {
                    // If ae.user_id is numeric, join to users.id; otherwise leave NULL
                    $join->on(DB::raw('u.id'), '=', DB::raw('CAST(ae.user_id AS UNSIGNED)'));
                })
                ->select(
                    'ae.loop_id',
                    'ae.event as latest_event',
                    'ae.occurred_at as latest_at',
                    'ae.user_id as latest_user_id',
                    DB::raw("COALESCE(NULLIF(TRIM(CONCAT(u.first_name, ' ', u.last_name)), ''), ae.user_id) as latest_user_name")
                )
                ->get()
                ->keyBy('loop_id');
        }

        $result = $conflicts->map(function ($c) use ($acks) {
            $orders = collect($c->orders ?? [])->map(function ($raw) {
                if (isset($raw['action']) && is_array($raw['action'])) {
                    $raw = array_merge($raw, $raw['action']);
                    unset($raw['action']);
                }

                $therapy = $raw['therapy'] ?? $raw['pump'] ?? null;
                $therapy = is_string($therapy) ? trim($therapy) : $therapy;
                $therapy = preg_replace('/ pump$/i', '', $therapy ?? '');
                if (!$therapy || strcasecmp($therapy, 'UNKNOWN') === 0) {
                    $therapy = '';
                }

                $command = $raw['drug_guard_action'] ?? ($raw['halt'] ?? '');
                if ($command === '' && isset($raw['rate'])) {
                    $command = 'set rate → ' . $raw['rate'];
                }

                $intent = match (true) {
                    Str::contains($command, 'halt', true),
                    Str::contains($command, 'stop', true) => 'halt',
                    Str::contains($command, 'wean', true),
                    Str::contains($command, 'titrate', true) => 'wean',
                    Str::contains($command, 'set rate', true) => 'set',
                    default => 'alarm',
                };

                return [
                    'therapy' => $therapy,
                    'layer'   => $raw['layer'] ?? '',
                    'rule'    => $raw['rule'] ?? '',
                    'intent'  => $intent,
                    'command' => $command,
                    'meta'    => $raw,
                ];
            })->values()->all();

            $row = $acks->get((string)$c->id);
            $ackState = $row ? strtoupper($row->latest_event) : null;

            return [
                'id'             => $c->id,
                'status'         => $c->status,
                'created_at'     => $c->created_at,
                'severity'       => $c->severity,
                'scope'          => $c->scope,
                'risk_score'     => $c->risk_score,
                'sensor_reading' => $c->sensorReading,
                'orders'         => $orders,
                'reason'         => $c->reason,
                // Ack info (now includes human name)
                'ack_state'      => $ackState,
                'ack_user'       => $row->latest_user_name ?? null,  // e.g., "Asha Kumar" (falls back to user_id)
                'ack_user_id'    => $row->latest_user_id   ?? null,  // raw id if you need it
                'ack_time'       => $row->latest_at        ?? null,
            ];
        });

        $this->conflicts = $result->toArray();

        $this->dispatchBrowserEvent('icu-delta-5', [
            'conflicts' => $this->conflicts,
        ]);
    }
    
    public function pollNewData(): void
    {
        $since = Carbon::now()->subSeconds(60);
        $since1 = Carbon::now()->subSeconds(60);

        // $newTherapy = TherapyReading::select('therapy', 'normalised', 'measured_at')
        //     ->where('measured_at', '>=', $since)
        //     ->orderBy('measured_at')
        //     ->get();

        $newSensors = SensorReading::query()
            // ->leftJoin('conflicts', 'conflicts.sensor_reading_id', '=', 'sensor_readings.id')
            ->where('sensor_readings.measured_at', '>=', $since1)
            // ->whereIn('sensor_readings.name', $this->allowedNames())
            ->select([
                'sensor_readings.id',
                'sensor_readings.name',
                'sensor_readings.value',
                'sensor_readings.pct_of_ref',
                'sensor_readings.measured_at',
                // DB::raw('MAX(conflicts.id) as conflict_id'),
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

        $chartDelta = [];
        // foreach ($newTherapy as $row) {
        //     $chartDelta[$row->therapy][] = [
        //         'x' => $row->measured_at->toIso8601String(),
        //         'y' => (float)$row->normalised,
        //     ];
        // }

        $metricDelta = [];
        // foreach ($newSensors as $s) {
        //     $metricDelta[$s->name][] = [
        //         'id' => (int)$s->id,
        //         'x' => $s->measured_at->toIso8601String(),
        //         'y' => (float)$s->value,
        //         'pct' => $s->pct_of_ref ? (float)$s->pct_of_ref : null,
        //         'conflict_id' => $s->conflict_id ? (int)$s->conflict_id : null,
        //     ];
        // }
        //  $labRows = LabReading::query()
        // ->select([
        //     'lab_readings.id',
        //     'lab_readings.name',
        //     'lab_readings.value',
        //     'lab_readings.pct_of_ref',
        //     'lab_readings.measured_at',
        //     DB::raw('(
        //         SELECT MAX(c.id)
        //         FROM conflicts c
        //         WHERE c.lab_reading_id = lab_readings.id
        //     ) AS conflict_id'),
        // ])
        // ->where('measured_at', '>=', $since)
        // // ->whereIn('name', $neededLabs)
        // ->orderBy('lab_readings.measured_at')
        // ->get();
        $labRows = LabReading::query()
        ->select([
            'lab_readings.id',
            'lab_readings.name',
            'lab_readings.value',
            'lab_readings.pct_of_ref',
            'lab_readings.measured_at',
            'conflicts.id as conflict_id',
            'lab_readings.is_aging',
            'conflicts.reason',
        ])
        ->leftJoin('conflicts', 'conflicts.lab_reading_id', '=', 'lab_readings.id')
        ->where('lab_readings.measured_at', '>=', $since)
        ->whereIn('lab_readings.name', $this->required)
        // ->where('lab_readings.is_recommendation',0)
        // ->where('lab_readings.is_aging', '=', 0)
        // ->whereIn('lab_readings.name', $neededLabs)
        ->orderBy('lab_readings.measured_at')
        ->get();
        $labGroups = $labRows->groupBy('name');

        foreach ($labGroups as $name => $group) {
            // if (!array_key_exists($name, $metrics)) continue;

            $metricDelta[$name] = $group->map(static function ($s) {
                return [
                    'id'          => (int) $s->id,
                    'x'           => $s->measured_at->toIso8601String(),
                    'y'           => (float) $s->value,
                    'pct'         => $s->pct_of_ref !== null ? (float) $s->pct_of_ref : null,
                    'conflict_id' => $s->conflict_id !== null ? (int) $s->conflict_id : null,
                    'is_aging'    => (bool) $s->is_aging,  
                ];
            })->values()->toArray();
        }

        // incremental heatmap refresh
        // $this->loadHeatmapData();
        $sensorGroups = $newSensors->groupBy('name');
        //  $heatmapData = $this->computeHeatmapFromGroups($sensorGroups);
        //  $this->domainSensors = $heatmapData['domainSensors'];
        // $this->domainIntensities = $heatmapData['domainIntensities'];
        //  $this->domainSensors = [];
        // $this->domainIntensities = [];
        $heatmapData = $this->computeHeatmapFromGroups($sensorGroups);
        $this->heatmapViewData = $this->formatDomainForView($heatmapData['domainSensors'], $this->domainColors);
        $names = $this->allowedNames();

        $subQueries = [];
        foreach ($names as $n) {
            $subQueries[] = LabReading::query()
                ->select(['name','value','pct_of_ref','measured_at'])
                ->where('name', $n)
                ->orderByDesc('measured_at')
                ->where('is_aging', '=', 0)
                ->limit(10);
        }

        // Build a single UNION ALL query
        $base = array_shift($subQueries);
        foreach ($subQueries as $sq) {
            $base->unionAll($sq);
        }

        // Final fetch (ORDER BY applies to the unioned result)
        $latestAndHistory = DB::query()->fromSub($base, 't')
            ->orderBy('name')
            ->orderByDesc('measured_at')
            ->get();

        // Build latest & history (oldest→newest for sparkline)
        $grouped = $latestAndHistory->groupBy('name');

        $latest = collect();
        foreach ($grouped as $name => $items) {
            $items = $items->values();
            $latestRow = $items->first(); // already desc by measured_at
            $history  = $items->sortBy('measured_at')->pluck('value')->values();
            $severity = $this->classifyPctOfRef((float)$latestRow->pct_of_ref, $name);
            $latest->push((object)[
                'name'        => $name,
                'value'       => round((float)$latestRow->value,2),
                'pct_of_ref'  => $latestRow->pct_of_ref,
                'measured_at' => Carbon::parse($latestRow->measured_at),
                'history'     => $history,
                'severity'     => $severity,
            ]);
        }

        $this->latest = $latest->sortBy('name')->values();
        $primaryLabName = $this->labNames[0] ?? 'Potassium';
        $trend = $this->latestTrend($primaryLabName);

        $trendPayload = $trend ? [
            'lab'    => $primaryLabName,
            'dir'    => $trend->direction,
            'author' => optional($trend->user)->name,
            'until'  => optional($trend->expires_at)->toIso8601String(),
        ] : null;

         
        $this->dispatchBrowserEvent('icu-delta-lite', [
            'chartDelta' => $chartDelta,
            'metricDelta' => $metricDelta,
            'heatmapViewData' => $this->heatmapViewData,
            'latest'        => $this->latest->toArray(), 
            'windowMinutes' => $this->windowMinutes,
            'trend'           => $trendPayload,
        ]);
    }

    public function render()
    {
        // Pass the new metric series and units
        return view('livewire.icu-dashboard-live-optimized-heat-2', [
            'chartSeries' => $this->chartSeries,
            'triggerMetricSeries' => $this->triggerMetricSeries,
            'ranges' => $this->ranges,
            'maxRates' => $this->maxRates,
            'units' => $this->units,
            'heatmapViewData' => $this->heatmapViewData,
            'therapyMaxJson' => json_encode($this->maxRates, JSON_THROW_ON_ERROR),
            'combination' => json_encode($this->combination, JSON_THROW_ON_ERROR),
            'labNames'           => $this->labNames,
            'doseNames'           => $this->doseNames,
            // 'labHoldSeries'       => $this->labHoldSeries,
        ]);
    }
	
	private function normalizeName(string $name): string
	{
		// Trim "(Sensor)" / "(Therapy)" and whitespace
		return trim(preg_replace('/\s*\((?:Sensor|Therapy)\)\s*$/i', '', $name));
	}

	/**
	 * Infer a therapy's domain from its configured trigger sensors.
	 * Majority vote across the sensors' domains; falls back to first match.
	 */
	private function inferTherapyDomain(string $therapy, array $domainMap): ?string
	{
		$sensors = $this->combination[$therapy] ?? [];

		$domains = collect($sensors)
			->map(fn ($s) => $this->normalizeName($s))
			->map(fn ($s) => $domainMap[$s] ?? null)
			->filter();

		if ($domains->isEmpty()) {
			return null;
		}

		// Majority domain wins (ties resolved by order)
		return $domains->countBy()->sortDesc()->keys()->first();
	}

    function classifyPctOfRef(float $pct, string $name): string
    {
        // Normalize to 0–100 if needed
        $pct100 = $pct <= 1 ? $pct * 100 : $pct;
        if (isset($this->overrides[$name])) {
            $bands = $this->overrides[$name];

            if ($pct100 < $bands['critical']['low'] || $pct100 > $bands['critical']['high']) {
                return 'critical';
            }
            if ($pct100 < $bands['less_critical']['low'] || $pct100 > $bands['less_critical']['high']) {
                return 'less_critical';
            }
        }

        return 'normal';
    }
	
	private function normalizeDomainLabel(string $domain): string
	{
		// Align config key 'Renal/CRRT' to your $domainColors key 'Renal / CRRT'
		$map = [
			'Renal/CRRT' => 'Renal / CRRT',
		];
		return $map[$domain] ?? $domain;
	}

   private function formatDomainForView(Collection $domainSensors, array $domainColors): array
    {
        // Define your preferred order
        $domainOrder = [
            'Cardiovascular',
            'Metabolic',
            'Renal / CRRT',   // <-- note the space, same as in domainColors
            'Inflammatory',
            'Support',
        ];

        return collect($domainOrder)
            ->filter(fn($key) => isset($domainSensors[$key])) // only keep existing ones
            ->map(function ($labelKey) use ($domainSensors, $domainColors) {
                $sensors = $domainSensors[$labelKey];
                [$r, $g, $b] = $domainColors[$labelKey] ?? [120,120,120];
                $count = $sensors->count();
                $avgI = $count ? max(min($sensors->avg('intensity'), 1), 0) : 0;

                $lum = 0.2126*$r + 0.7152*$g + 0.0722*$b;
                $headerText = $lum > 160 ? '#111' : '#fff';

                return [
                    'label' => $labelKey,
                    'headerColor' => "rgb($r,$g,$b)",
                    'headerText' => $headerText,
                    'sensors' => $sensors->take(6)->map(function ($sensor) use ($r, $g, $b) {
                        $f = 0.6 + ($sensor->intensity * 0.4);
                        $rF = intval($r * $f);
                        $gF = intval($g * $f);
                        $bF = intval($b * $f);

                        return [
                            'name' => $sensor->name,
                            'value' => round($sensor->value, 2),
                            'intensity' => round($sensor->intensity, 2),
                            'color' => "rgb($rF,$gF,$bF)",
                            'border' => $sensor->intensity >= $this->threshold
                                ? "2px solid rgba($rF,$gF,$bF,0.55)"
                                : "1px solid rgba($rF,$gF,$bF,0.25)",
                        ];
                    })->values()->toArray(),
                ];
            })
            ->values()
            ->toArray();
    }
    public function status()
    {
        $statusFile = storage_path('app/therapy.status.json');
        $status = null;

        if (is_file($statusFile)) {
            $data = json_decode((string) file_get_contents($statusFile), true) ?: [];
            $pid = (int) ($data['pid'] ?? 0);

            // Verify process is actually running
            $running = false;
            if ($pid > 0) {
                $check = Process::fromShellCommandline("ps -p {$pid} -o pid=");
                $check->run();
                $running = trim($check->getOutput()) !== '';
            }

            // Optional: if yaml missing, try to read it from Linux /proc cmdline
            if ($running && empty($data['yaml']) && is_file("/proc/{$pid}/cmdline")) {
                $cmdline = str_replace("\0", ' ', @file_get_contents("/proc/{$pid}/cmdline") ?: '');
                if (preg_match('/--file=([^\s]+)/', $cmdline, $m)) {
                    $data['yaml'] = basename($m[1]);
                    $data['yaml_path'] = $m[1];
                }
            }

            $status = [
                'running'    => $running,
                'pid'        => $pid ?: null,
                'yaml'       => $data['yaml'] ?? null,
                'yaml_path'  => $data['yaml_path'] ?? null,
                'started_at' => $data['started_at'] ?? null,
                'log'        => $data['log'] ?? storage_path('logs/therapy.log'),
            ];
        }

        return $status;
    }

    protected function formatConflictStack(Collection $conflicts)
    {
        $tiers = ['sensor','kind','scope','severity','time'];   // desired order
        return collect($tiers)->map(function ($key) use ($conflicts) {
            return [
                'label'     => Str::title($key),
                'count'     => $conflicts->where('tier',$key)->count(),
                'conflicts' => $conflicts->where('tier',$key)->values(),
            ];
        });
    }

    protected function allowedNames(): array
    {
        // All signals we care about (labs + sensors)
        return $this->sensorNames;
    }

     private function buildGapCaseSeconds(string $col, array $gapsMin, int $defaultMin = 5): string
    {
        $parts = [];
        foreach ($gapsMin as $name => $min) {
            $sec = (int)($min);
            $safe = addslashes($name); // static values, but be safe
            $parts[] = "WHEN '{$safe}' THEN {$sec}";
        }
        $defaultSec = (int)($defaultMin * 60);
        return "CASE {$col} " . implode(' ', $parts) . " ELSE {$defaultSec} END";
    }

    public function castTrend(string $lab, string $dir): void
    {
        $now = now();

        LabTrendVote::updateOrCreate(
            [
                'patient_id' => $this->patientId,
                'lab_name'   => $lab,
                'user_id'    => Auth::id(),
            ],
            [
                'direction'  => $dir,
                'created_at' => $now,
                'expires_at' => $now->copy()->addMinutes(30),
            ]
        );

        // Recompute + push new trend payload
        $this->loadSeries();
    }

    protected function latestTrend(string $lab): ?LabTrendVote
    {
        $trend = LabTrendVote::where('patient_id', $this->patientId)
            ->where('lab_name', $lab)
            ->where('expires_at', '>', now())
            ->latest('created_at')
            ->first();

        if (! $trend) {
            return null;
        }

        // Optional: auto-expire when a newer lab arrives
        $latestLab = LabReading::query()
            ->where('patient_id', $this->patientId)
            ->where('name', $lab)
            ->latest('measured_at')
            ->first();

        if ($latestLab && $latestLab->measured_at->gt($trend->created_at)) {
            return null;
        }

        return $trend;
    }
}