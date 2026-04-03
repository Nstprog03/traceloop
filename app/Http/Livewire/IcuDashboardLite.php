<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Carbon\Carbon;
use App\Models\TherapyReading;
use App\Services\TherapyEngine;
use App\Models\LabReading;
use App\Models\SensorReading;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection; 
use Symfony\Component\Process\Process;

class IcuDashboardLite extends Component
{
    // The main chart series now holds normalized doses for ALL therapies
    public array $chartSeries = [];
    
    // New: Holds the related metric series (e.g., MAP, Glucose) on the same time scale
    public array $triggerMetricSeries = []; 
    
    public array $ranges = [];
    public array    $neededSensors = [
        'Glucose',
        'K',
        'Na',
        'SerumLactate',
        'MAP',
        'Temp',
    ];

    public array $neededDoses = [
            'Insulin',
            'KCl',
            'Norepi',
        ];

        // 1) Configure per-field gaps (in minutes)
    private array $sensorGapsMin = [
        'Glucose'       => 5,
        'K'             => 60,
        'Na'            => 60,
        'SerumLactate'  => 30,
        'MAP'           => 1,
        'Temp'          => 10,
    ];

    private array $doseGapsMin = [
        'Insulin' => 5,   // tweak as needed
        'KCl'     => 15,  // tweak as needed
        'Norepi'  => 1,   // tweak as needed
    ];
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
    public array $maxRates = [];
    public array $units = []; // Added for clinical unit display
    protected $listeners = ['refreshChart' => 'loadSeries'];
    protected int $windowMinutes = 1;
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
        $this->loadSeries();
    }

    public array $combination = [
        'Insulin Dose'     => ['Glucose (Sensor)','Glucose (Sensor) Dots','Insulin Dose Dots'],
        'KCl Dose'         => ['K (Sensor)','pH (Sensor)','K (Sensor) Dots','pH (Sensor) Dots','KCl Dose Dots'],
        // 'Heparin Dose'     => ['antiXa (Sensor)','INR (Sensor)','Platelets (Sensor)'],
        // 'Protamine Dose'   => ['antiXa (Sensor)','INR (Sensor)'],
        'CRRT Dose'        => ['Creatinine (Sensor)','SerumLactate (Sensor)','K (Sensor)','Na (Sensor)','Creatinine (Sensor) Dots','SerumLactate (Sensor) Dots','K (Sensor) Dots','Na (Sensor) Dots','CRRT Dose Dots'],
        'HTS Dose'         => ['Na (Sensor)','MAP (Sensor)','Na (Sensor) Dots','MAP (Sensor) Dots','HTS Dose Dots'],
        'Norepi Dose'      => ['MAP (Sensor)','SerumLactate (Sensor)','MAP (Sensor) Dots','SerumLactate (Sensor) Dots','Norepi Dose Dots'],
        'Tocilizumab Dose' => ['IL6 (Sensor)','Temp (Sensor)','CRP (Sensor)','IL6 (Sensor) Dots','Temp (Sensor) Dots','CRP (Sensor) Dots','Tocilizumab Dose Dots'],
        // 'ABX Dose'         => ['Pct (Sensor)','IL6 (Sensor)','Temp (Sensor)'],
    ];

    public function loadSeries(): void
    {
        $since = Carbon::now()->subMinutes(720);

        /** 1️⃣ Sensor readings (chart + heatmap base) — single query, no GROUP BY  **/
        // Requires MySQL 8+ / Postgres for good perf; otherwise still fine.
        // $sensorRows = SensorReading::query()
        //     ->where('sensor_readings.measured_at', '>=', $since)
        //     ->whereIn('sensor_readings.name', $this->neededSensors)
        //     ->select([
        //         'sensor_readings.id',
        //         'sensor_readings.name',
        //         'sensor_readings.value',
        //         'sensor_readings.pct_of_ref',
        //         'sensor_readings.measured_at',
        //         // scalar subquery avoids join+group
        //         DB::raw('(SELECT MAX(c.id) FROM conflicts c WHERE c.sensor_reading_id = sensor_readings.id) AS conflict_id'),
        //     ])
        //     ->orderBy('sensor_readings.measured_at')
        //     ->get();

        // /** 2️⃣ Therapy chart data — single query, simple transform **/
        // $rows = TherapyReading::select('therapy', 'rate', 'measured_at', 'normalised')
        //     ->whereIn('therapy', $this->neededDoses)
        //     ->where('measured_at', '>=', $since)
        //     ->orderBy('measured_at')
        //     ->get();
        // $latestPerBucket = DB::table('sensor_readings')
        //     ->select([
        //         'name',
        //         DB::raw('FLOOR(UNIX_TIMESTAMP(measured_at)/300) AS bucket15'),
        //         // if id increases with time, MAX(id) gives the most recent row in that bucket
        //         DB::raw('MAX(id) AS pick_id'),
        //     ])
        //     ->where('measured_at', '>=', $since)
        //     ->whereIn('name', $this->neededSensors)
        //     ->groupBy('name', 'bucket15');
        // $sensorRows = SensorReading::query()
        //     ->joinSub($latestPerBucket, 'b', fn ($j) => $j->on('sensor_readings.id', '=', 'b.pick_id'))
        //     ->select([
        //         'sensor_readings.id',
        //         'sensor_readings.name',
        //         'sensor_readings.value',
        //         'sensor_readings.pct_of_ref',
        //         'sensor_readings.measured_at',
        //         DB::raw('(SELECT MAX(c.id) FROM conflicts c WHERE c.sensor_reading_id = sensor_readings.id) AS conflict_id'),
        //     ])
        //     ->orderBy('sensor_readings.measured_at')
        //     ->get();
        // $latestDosePerBucket = DB::table('therapy_readings')
        //     ->select([
        //         'therapy',
        //         DB::raw('FLOOR(UNIX_TIMESTAMP(measured_at)/300) AS bucket15'),
        //         DB::raw('MAX(id) AS pick_id'),
        //     ])
        //     ->whereIn('therapy', $this->neededDoses)
        //     ->where('measured_at', '>=', $since)
        //     ->groupBy('therapy', 'bucket15');

        // $rows = TherapyReading::query()
        //     ->joinSub($latestDosePerBucket, 'b', function ($join) {
        //         $join->on('therapy_readings.id', '=', 'b.pick_id');
        //     })
        //     ->select('therapy_readings.therapy', 'therapy_readings.rate', 'therapy_readings.measured_at', 'therapy_readings.normalised')
        //     ->orderBy('therapy_readings.measured_at')
        //     ->get();

        $this->neededSensors = array_keys($this->sensorGapsMin);
        // $this->neededDoses   = array_keys($this->doseGapsMin);

        // Build CASE expressions (note the column names used in each subquery)
        $sensorGapCaseSecs  = $this->buildGapCaseSeconds('name',     $this->sensorGapsMin);
        // $therapyGapCaseSecs = $this->buildGapCaseSeconds('therapy',  $this->doseGapsMin);
         $latestPerBucket = DB::table('sensor_readings')
        ->select([
            'name',
            // bucket is UNIX time / per-field gap (seconds)
            DB::raw("FLOOR(UNIX_TIMESTAMP(measured_at) / ({$sensorGapCaseSecs})) AS bucket"),
            // MAX(id) as "latest" within that name+bucket
            DB::raw('MAX(id) AS pick_id'),
        ])
        ->where('measured_at', '>=', $since)
        ->whereIn('name', $this->neededSensors)
        ->groupBy('name', 'bucket');

        $sensorRows = SensorReading::query()
        ->joinSub($latestPerBucket, 'b', fn ($j) => $j->on('sensor_readings.id', '=', 'b.pick_id'))
        ->select([
            'sensor_readings.id',
            'sensor_readings.name',
            'sensor_readings.value',
            'sensor_readings.pct_of_ref',
            'sensor_readings.measured_at',
            DB::raw('(SELECT MAX(c.id) FROM conflicts c WHERE c.sensor_reading_id = sensor_readings.id) AS conflict_id'),
        ])
        ->orderBy('sensor_readings.measured_at')
        ->get();

    // -------- Therapies (per-therapy gap) --------
    // $latestDosePerBucket = DB::table('therapy_readings')
    //     ->select([
    //         'therapy',
    //         DB::raw("FLOOR(UNIX_TIMESTAMP(measured_at) / ({$therapyGapCaseSecs})) AS bucket"),
    //         DB::raw('MAX(id) AS pick_id'),
    //     ])
    //     ->whereIn('therapy', $this->neededDoses)
    //     ->where('measured_at', '>=', $since)
    //     ->groupBy('therapy', 'bucket');

        // $rows = TherapyReading::query()
        // ->joinSub($latestDosePerBucket, 'b', function ($join) {
        //     $join->on('therapy_readings.id', '=', 'b.pick_id');
        // })
        // ->select(
        //     'therapy_readings.therapy',
        //     'therapy_readings.rate',
        //     'therapy_readings.measured_at',
        //     'therapy_readings.normalised'
        // )
        // ->orderBy('therapy_readings.measured_at')
        // ->get();
        //     // dd($sensorRows);

        // $chart = [];
        // foreach ($rows as $row) {
        //     $chart[$row->therapy][] = [
        //         'x' => $row->measured_at->toIso8601String(),
        //         'y' => (float) $row->normalised,
        //     ];
        // }
        $chart = [];
        /** 3️⃣ Sensor metrics grouped by name (in-PHP) **/
        $sensorGroups = $sensorRows->groupBy('name');
        $labRows = LabReading::query()
        ->select([
            'lab_readings.id',
            'lab_readings.name',
            'lab_readings.value',
            'lab_readings.pct_of_ref',
            'lab_readings.measured_at',
            DB::raw('(
                SELECT MAX(c.id)
                FROM conflicts c
                WHERE c.lab_reading_id = lab_readings.id
            ) AS conflict_id'),
        ])
        ->where('measured_at', '>=', $since)
        ->where('is_aging', '=', 0)
        // ->whereIn('name', $neededLabs)
        ->orderBy('lab_readings.measured_at')
        ->get();
        $labGroups = $labRows->groupBy('name');
        $metrics = $this->initializeMetricSeries();
        foreach ($labGroups as $name => $group) {
            // if (!array_key_exists($name, $metrics)) continue;

            $metrics[$name] = $group->map(static function ($s) {
                return [
                    'id'          => (int) $s->id,
                    'x'           => $s->measured_at->toIso8601String(),
                    'y'           => (float) $s->value,
                    'pct'         => $s->pct_of_ref !== null ? (float) $s->pct_of_ref : null,
                    'conflict_id' => $s->conflict_id !== null ? (int) $s->conflict_id : null,
                ];
            })->values()->toArray();
        }
        // dd($metrics);

        /** 4️⃣ Heatmap from same groups (unchanged usage) **/
        $heatmapData = $this->computeHeatmapFromGroups($sensorGroups);
        $this->heatmapViewData = $this->formatDomainForView($heatmapData['domainSensors'], $this->domainColors);

        /** 5️⃣ Latest + last 10 history in a single query using window functions **/
        // Names to show
    // 5️⃣ Latest + last 10 history without window functions or big temp tables
        $names = ['Calcium',
            'Magnesium',
            'Potassium',
            'Lactate',
            'Sodium'];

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


        /** 6️⃣ Bind outputs + dispatch **/
        $this->chartSeries        = $chart;
        $this->triggerMetricSeries = $metrics;
        // $this->latest             = $latest;

        $this->dispatchBrowserEvent('icu-data', [
            'chartSeries'        => $this->chartSeries,
            'triggerMetricSeries'=> $this->triggerMetricSeries,
            'heatmapViewData' => $this->heatmapViewData,
        ]);
    }


    protected function computeHeatmapFromGroups(Collection $sensorGroups): array
	{
		$since = Carbon::now()->subMinutes($this->windowMinutes);
        $sensorRows = SensorReading::query()
                    ->leftJoin('conflicts', 'conflicts.sensor_reading_id', '=', 'sensor_readings.id')
                    ->where('sensor_readings.measured_at', '>=', $since)
                    ->select([
                        'sensor_readings.id',
                        'sensor_readings.name',
                        'sensor_readings.value',
                        'sensor_readings.pct_of_ref',
                        'sensor_readings.measured_at',
                        DB::raw('MAX(conflicts.id) as conflict_id'),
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
            // 'MAP' => [],
            // 'K'            =>[],            // 3.0 – 5.5
            // 'Na'           => [],               // 125 – 155
            // 'IL6'          => [],                 // 0 – 100
            // 'Pct'          => [],                   // 0 – 5
            // 'Glucose'      => [],                // 70 – 250
            // 'pH'           => [], // 7.00 – 7.60
            // 'antiXa'       => [],             // 0.0 – 1.5
            // 'SerumLactate' => [],             // 0.0 – 5.0
            // 'Creatinine'   => [],             // 0.0 – 4.0
            // 'Platelets'    => [],                // 20 – 250
            // 'INR'          => [],          // 0.8 – 4.0
            // 'PaO2_FiO2'    => [],                // 80 – 400
            // 'Temp'         => [],          // 34.0 – 40.0
            'Calcium'=> [],
            'Magnesium'=> [],
            'Potassium'=> [],
            'Lactate'=> [],
            'Sodium'=> [],
        ];
    }
    public function pollNewData(): void
    {
        $since = Carbon::now()->subSeconds(1);

        $newTherapy = TherapyReading::select('therapy', 'normalised', 'measured_at')
            ->where('measured_at', '>=', $since)
            ->orderBy('measured_at')
            ->get();

        $newSensors = SensorReading::query()
            ->leftJoin('conflicts', 'conflicts.sensor_reading_id', '=', 'sensor_readings.id')
            ->where('sensor_readings.measured_at', '>=', $since)
            ->select([
                'sensor_readings.id',
                'sensor_readings.name',
                'sensor_readings.value',
                'sensor_readings.pct_of_ref',
                'sensor_readings.measured_at',
                DB::raw('MAX(conflicts.id) as conflict_id'),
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
        foreach ($newTherapy as $row) {
            $chartDelta[$row->therapy][] = [
                'x' => $row->measured_at->toIso8601String(),
                'y' => (float)$row->normalised,
            ];
        }

        $metricDelta = [];
        foreach ($newSensors as $s) {
            $metricDelta[$s->name][] = [
                'id' => (int)$s->id,
                'x' => $s->measured_at->toIso8601String(),
                'y' => (float)$s->value,
                'pct' => $s->pct_of_ref ? (float)$s->pct_of_ref : null,
                'conflict_id' => $s->conflict_id ? (int)$s->conflict_id : null,
            ];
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
        $names = ['IL6','MAP','SerumLactate','Glucose','INR'];

        $subQueries = [];
        foreach ($names as $n) {
            $subQueries[] = SensorReading::query()
                ->select(['name','value','pct_of_ref','measured_at'])
                ->where('name', $n)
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
        $this->dispatchBrowserEvent('icu-delta', [
            'chartDelta' => $chartDelta,
            'metricDelta' => $metricDelta,
            'heatmapViewData' => $this->heatmapViewData,
            'latest'        => $this->latest->toArray(), 
            'windowMinutes' => $this->windowMinutes,
        ]);
    }

    public function render()
    {
        // Pass the new metric series and units
        return view('livewire.icu-dashboard-lite', [
            'chartSeries' => $this->chartSeries,
            'triggerMetricSeries' => $this->triggerMetricSeries,
            'ranges' => $this->ranges,
            'maxRates' => $this->maxRates,
            'units' => $this->units,
            'heatmapViewData' => $this->heatmapViewData,
            'therapyMaxJson' => json_encode($this->maxRates, JSON_THROW_ON_ERROR),
            'combination' => json_encode($this->combination, JSON_THROW_ON_ERROR),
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
        }

        if ($pct100 < $bands['critical']['low'] || $pct100 > $bands['critical']['high']) {
            return 'critical';
        }
        if ($pct100 < $bands['less_critical']['low'] || $pct100 > $bands['less_critical']['high']) {
            return 'less_critical';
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
    private function buildGapCaseSeconds(string $col, array $gapsMin, int $defaultMin = 5): string
    {
        $parts = [];
        foreach ($gapsMin as $name => $min) {
            $sec = (int)($min * 60);
            $safe = addslashes($name); // static values, but be safe
            $parts[] = "WHEN '{$safe}' THEN {$sec}";
        }
        $defaultSec = (int)($defaultMin * 60);
        return "CASE {$col} " . implode(' ', $parts) . " ELSE {$defaultSec} END";
    }

}