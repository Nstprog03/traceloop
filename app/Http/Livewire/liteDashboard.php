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
use App\Models\InfusionPoint;

class liteDashboard extends Component
{
    // The main chart series now holds normalized doses for ALL therapies
    public array $chartSeries = [];

    public array $pumpSeries = [];   // points for chart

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
        $this->engine     = $engine;

        $this->ranges   = $engine->getDisplayRanges();
        $this->maxRates = $engine->getTherapyMax();
        $this->units    = $engine->getTherapyBase();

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

        $since = Carbon::now()->subSeconds(6000);
        $pumpOut = $this->buildPumpSeriesFromDb($since);
        $this->pumpSeries = $pumpOut['series'];
        
        $this->dispatchBrowserEvent('icu-delta-mock', [
            'pumpSeries'          => $this->pumpSeries,
        ]);
    }

    public function pollNewData(): void
    {
        $since = Carbon::now()->subSeconds(60);
        $sincePump = Carbon::now()->subSeconds(6000);
        $pumpOut = $this->buildPumpSeriesFromDb($sincePump);
        $this->pumpSeries = $pumpOut['series'];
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
        ->orderBy('lab_readings.measured_at')
        ->get();

        $sensorGroups = $newSensors->groupBy('name');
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
         
        $this->dispatchBrowserEvent('icu-delta-mock', [
            'pumpSeries'    => $this->pumpSeries,
            'windowMinutes' => $this->windowMinutes,
        ]);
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

    public function render()
    {
        // Pass the new metric series and units
        return view('livewire.lite-dashboard', [
            'chartSeries' => $this->chartSeries,
            'therapyMaxJson' => json_encode($this->maxRates, JSON_THROW_ON_ERROR),
            'labNames'           => $this->labNames,
            'pumpSeries'          => $this->pumpSeries,     // <--- NEW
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

    private function buildPumpSeriesFromDb(Carbon $since): array
    {
        $sinceMs = method_exists($since, 'getTimestampMs')
            ? (int) $since->getTimestampMs()
            : (int) ($since->timestamp * 1000);

        $rows = InfusionPoint::query()
            ->where('ts', '>=', $sinceMs)
            ->orderBy('ts')
            ->get([
                'ts','pump_serial','channel','mode','drug_code','alarm_code','rate','vtbi','source',
            ]);

        $points = $rows->map(function ($r) {
            $dt = method_exists(Carbon::class, 'createFromTimestampMs')
                ? Carbon::createFromTimestampMs((int)$r->ts)
                : Carbon::createFromTimestamp(((int)$r->ts) / 1000);

            return [
                'x'         => $dt->toIso8601String(),
                'ts'        => (int)$r->ts,
                'y'         => $r->rate !== null ? (float)$r->rate : null,
                'drugCode'  => $r->drug_code ?? 'UNKNOWN',
                'channel'   => $r->channel ?? 'NA',
                'mode'      => $r->mode,
                'pumpSerial'=> $r->pump_serial,
                'alarmCode' => $r->alarm_code,
                'vtbi'      => $r->vtbi !== null ? (float)$r->vtbi : null,
                'source'    => $r->source,
            ];
        });

        $series = $points
            ->groupBy(fn ($p) => ($p['drugCode'] ?? 'UNKNOWN') . ':' . ($p['channel'] ?? 'NA'))
            ->map(function ($group, $key) {
                $sorted = $group->sortBy('ts')->values();

                return [
                    'name' => 'Pump ' . $key,
                    'type' => 'line',
                    'data' => $sorted->map(fn ($p) => [
                        'x' => $p['x'],
                        'y' => $p['y'],
                        'meta' => [
                            'pumpSerial' => $p['pumpSerial'],
                            'mode'       => $p['mode'],
                            'alarmCode'  => $p['alarmCode'],
                            'vtbi'       => $p['vtbi'],
                            'source'     => $p['source'],
                        ],
                    ])->toArray(),
                ];
            })
            ->values()
            ->toArray();

        return [
            'series' => $series,
            'debug'  => ['stderr' => null, 'ignored_lines' => []],
        ];
    }
}