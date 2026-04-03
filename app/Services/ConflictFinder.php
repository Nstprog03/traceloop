<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Conflicts;

class ConflictFinder
{
    public function detectRealtime(array $sensor, ?array $therapyReading = null): array
    {
        $logged = [];

        $cfg = config('lab_sim');
        $panelNames = !empty($cfg['panels']) ? array_column($cfg['panels'], 'name') : [];

        // Centralize lab_reading_id
        $labReadingId = $sensor['lab_reading_id'] ?? ($therapyReading['lab_reading_id'] ?? null);

        // 1) Build orders from rules + optional single live therapy reading
        $orders = array_merge(
            $this->collectOrdersFromFactors(),
            $this->collectFromTherapyReadings(50)   // small limit is fine for lab context
        );

        // 2) Define opposing therapies
        $therapyPairs = [
            ['Insulin', 'Dextrose'],
            ['Heparin', 'Protamine'],
            ['Loop diuretic', 'KCl'],
            ['Norepi', 'Vasodilator'],
        ];

        $name  = $sensor['name'];
        $value = self::f2($sensor['value'] ?? 0);

        // A. Therapy conflicts (only once for this single sensor)
        foreach ($therapyPairs as [$a, $b]) {
            if (!isset($orders[$a], $orders[$b])) {
                continue;
            }

            // 1. dedupe key – ONLY the pair + policy
            $signature = [
                'kind'  => 'therapy_conflict',
                'scope' => "{$a} ↔ {$b}",
            ];

            $scopeStr = "{$a} ↔ {$b}";
            $risk     = $this->computeRiskScoreForPatient('critical', $scopeStr);

            // 2. full payload – keep latest reading IDs here
            $isLab = $labReadingId !== null;
            $payload = [
                'severity'          => 'critical',
                'reason'            => "Opposing therapies active while reading {$name}={$value}",
                'orders'            => json_encode([$orders[$a], $orders[$b]]),
                'resolution'        => $this->resolveByLayer([$orders[$a], $orders[$b]]),
                'risk_score'        => $risk,
                'status'            => Conflicts::STATUS_ACTIVE,
                'created_at'        => now(),
                'updated_at'        => now(),
                'sensor_reading_id' => $isLab ? null : ($sensor['id'] ?? null),
                'lab_reading_id'    => $labReadingId,
            ];

            $conflict = DB::table('conflicts')->where($signature)->first();

            if (!empty($conflict)) {
                DB::table('conflict_events')->insert([
                    'conflict_id'       => $conflict->id,
                    'sensor_reading_id' => $isLab ? null : ($sensor['id'] ?? null),
                    'lab_reading_id'    => $labReadingId,
                    'reason'            => $payload['reason'],
                    'occurred_at'       => now(),
                ]);
            }

            // --- minimal debug here ---
            if ($labReadingId !== null) {
                $shouldEmit = $this->shouldEmitLab($signature, 'critical', [$orders[$a], $orders[$b]]);
            } else {
                $shouldEmit = $this->shouldEmit($signature, 'critical', [$orders[$a], $orders[$b]]);
            }

            if ($shouldEmit) {
                DB::table('conflicts')->updateOrInsert($signature, $payload);
                $logged[] = $signature + $payload;
            }
        }

        // B. Drug-guard factor rules (evaluate only the one incoming sensor)
        $factors = DB::table('factors')->get(['condition', 'actions', 'rationale']);
        foreach ($factors as $factor) {
            $parsed = $this->parseCondition($factor->condition);
            if (!$parsed) {
                continue;
            }

            [$rawTarget, $operator, $threshold] = $parsed;
            $target = $this->mapConditionNameToSensorName($rawTarget);

            if (strcasecmp($target, $name) !== 0) {
                continue;
            }

            if ($this->evaluate($value, $operator, $threshold)) {
                $actions   = json_decode($factor->actions, true) ?: [];
                $ordersArr = [$actions];  // or a richer structure if needed

                $signature = [
                    'kind'  => 'drug_guard',
                    'scope' => "{$target} {$operator} {$threshold}",
                ];

                $scopeStr = "{$target} {$operator} {$threshold}";
                $risk     = $this->computeRiskScoreForPatient('soft', $scopeStr);
                $isLab = $labReadingId !== null;

                $payload = [
                    'kind'              => 'drug_guard',
                    'scope'             => "{$target} {$operator} {$threshold}",
                    'severity'          => 'soft',
                    'sensor_reading_id' => $isLab ? null : ($sensor['id'] ?? null),
                    'lab_reading_id'    => $labReadingId,
                    'reason'            => "Triggered by {$name}={$value}",
                    'orders'            => json_encode($ordersArr),
                    'resolution'        => $factor->rationale ?? 'Check rule',
                    'risk_score'        => $risk,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                    'status'            => Conflicts::STATUS_ACTIVE,
                ];

                $conflict = DB::table('conflicts')->where($signature)->first();

                if (!empty($conflict)) {
                    DB::table('conflict_events')->insert([
                        'conflict_id'       => $conflict->id,
                        'sensor_reading_id' => $isLab ? null : ($sensor['id'] ?? null),
                        'lab_reading_id'    => $labReadingId,
                        'reason'            => $payload['reason'],
                        'occurred_at'       => now(),
                    ]);
                }

                // --- minimal debug here ---
                if ($labReadingId !== null) {
                    $shouldEmit = $this->shouldEmitLab($signature, 'soft', $ordersArr);
                } else {
                    $shouldEmit = $this->shouldEmit($signature, 'soft', $ordersArr);
                }

                if ($shouldEmit) {
                    DB::table('conflicts')->updateOrInsert($signature, $payload);
                    $logged[] = $signature + $payload;
                }
            }
        }

        return $logged;
    }

    /* public function detect(): array
    {
        $loggedConflicts = [];

        $orders = array_merge(
            $this->collectOrdersFromFactors(),
            $this->collectFromTherapyReadings()
        );

        $sensors = $this->collectAllSensorReadings();

        $therapyPairs = [
            ['Insulin', 'Dextrose'],
            ['Heparin', 'Protamine'],
            ['Loop diuretic', 'KCl'],
            ['Norepi', 'Vasodilator'],
        ];

        foreach ($sensors as $sensor) {
            $name  = $sensor['name'];
            $value = self::f2($sensor['value'] ?? 0);

            // A. Therapy conflicts
            foreach ($therapyPairs as [$a, $b]) {
                if (isset($orders[$a], $orders[$b])) {
                    $policyTag = 'therapy_conflict';
                    $ordersArr = [$orders[$a], $orders[$b]];

                    $signature = [
                        'kind'              => $policyTag,
                        'scope'             => "{$a} ↔ {$b}",
                        'sensor_reading_id' => $sensor['id'] ?? null,
                    ];

                    $risk = self::r2($this->computeRiskScoreForPatient('critical', "{$a} ↔ {$b}", 6));
                    $payload = [
                        'severity'    => 'critical',
                        'reason'      => "Opposing therapies active while reading {$name}={$value}",
                        'orders'      => json_encode($ordersArr),
                        'resolution'  => $this->resolveByLayer($ordersArr),
                        'risk_score'  => $risk,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                        'status'      => Conflicts::STATUS_ACTIVE,
                    ];

                    if ($this->shouldEmit($signature, 'therapy_conflict', $ordersArr)) {
                        DB::table('conflicts')->updateOrInsert($signature, $payload);
                        $logged[] = $signature + $payload; // or $loggedConflicts[]
                    }
                }
            }

            // B. Drug-guard factor rules
            $factors = DB::table('factors')->get(['condition', 'actions', 'rationale']);
            foreach ($factors as $factor) {
                $parsed = $this->parseCondition($factor->condition);
                if (!$parsed) {
                    continue;
                }

                [$target, $operator, $threshold] = $parsed;
                if (strcasecmp($target, $name) !== 0) {
                    continue;
                }

                if ($this->evaluate($value, $operator, $threshold)) {

                    $policyTag = 'drug_guard';
                    $ordersArr = [$actions];

                    $actions = json_decode($factor->actions, true) ?: [];

                    $scopeStr = "{$target} {$operator} {$threshold}";
                    $risk = $this->computeRiskScoreForPatient('soft', $scopeStr);

                    $signature = [
                        'kind'              => $policyTag,
                        'scope'             => "{$target} {$operator} {$threshold}",
                        'sensor_reading_id' => $sensor['id'] ?? null,
                    ];
                    $payload = [
                        'kind'               => 'drug_guard',
                        'severity'           => 'soft',
                        'scope'              => "{$target} {$operator} {$threshold}",
                        'reason'             => "Triggered by {$name}={$value}",
                        'orders'             => json_encode([$actions]),
                        'resolution'         => $factor->rationale ?? 'Check rule',
                        'risk_score'         => $risk,
                        'sensor_reading_id'  => $sensor['id'],
                        'created_at'         => now(),
                        'updated_at'         => now(),
                        'status'      => Conflicts::STATUS_ACTIVE,
                    ];

                    if ($this->shouldEmit($signature, 'soft', $ordersArr)) {
                        DB::table('conflicts')->updateOrInsert($signature, $payload);
                        $logged[] = $signature + $payload; // or $loggedConflicts[]
                    }
                }
            }

            // C. Sensor-level contextual conflicts (e.g., glucose safety)
            if ($name === 'Glucose') {
                if ($value < 60 && isset($orders['Insulin'])) {
                    $policyTag = 'sensor_conflict';
                    $ordersArr = [$orders['Insulin']]; // or [$orders['Dextrose']] in the other branch
                    
                    $payload = [
                        'kind'               => 'sensor_conflict',
                        'severity'           => 'critical',
                        'scope'              => 'Hypoglycemia vs Insulin',
                        'reason'             => "Glucose {$value} mg/dL but Insulin therapy active",
                        'orders'             => json_encode([$orders['Insulin']]),
                        'resolution'         => 'Suspend insulin or administer dextrose',
                        'sensor_reading_id'  => $sensor['id'],
                        'created_at'         => now(),
                        'updated_at'         => now(),
                        'status'      => Conflicts::STATUS_ACTIVE,
                    ];

                    $signature = [
                        'kind' => $policyTag,
                        'scope'=> 'Hypoglycemia vs Insulin',
                        'sensor_reading_id' => $sensor['id'] ?? null,
                    ];

                    if ($this->shouldEmit($signature, 'critical', $ordersArr)) {
                        DB::table('conflicts')->updateOrInsert($signature, $payload);
                        $logged[] = $signature + $payload;
                    }
                }

                if ($value > 250 && isset($orders['Dextrose'])) {
                    $policyTag = 'sensor_conflict';
                    $ordersArr = [$orders['Dextrose']];
                    $payload = [
                        'kind'               => 'sensor_conflict',
                        'severity'           => 'critical',
                        'scope'              => 'Hyperglycemia vs Dextrose',
                        'reason'             => "Glucose {$value} mg/dL but Dextrose therapy active",
                        'orders'             => json_encode([$orders['Dextrose']]),
                        'resolution'         => 'Hold dextrose infusion or review glycemic control',
                        'sensor_reading_id'  => $sensor['id'],
                        'created_at'         => now(),
                        'updated_at'         => now(),
                        'status'      => Conflicts::STATUS_ACTIVE,
                    ];

                    $signature = [
                        'kind' => $policyTag,
                        'scope'=> 'Hyperglycemia vs Dextrose',
                        'sensor_reading_id' => $sensor['id'] ?? null,
                    ];

                    if ($this->shouldEmit($signature, 'soft', $ordersArr)) {
                        DB::table('conflicts')->updateOrInsert($signature, $payload);
                        $logged[] = $signature + $payload; // or $loggedConflicts[]
                    }
                }
            }
        }

        return $loggedConflicts;
    } */

    /**
     * Decide which layer "wins" when two opposing therapies are detected.
     * Now: compare ICD-10 numeric risk first; if tie, use legacy layer weights.
    */
    protected function resolveByLayer(array $pumpOrders): string
    {
        $weights = [
            'failsafe' => 3,
            'safety'   => 2,
            'therapy'  => 1,
            'rule'     => 0,
        ];

        $winnerOrder = null;
        $winnerRisk  = -1.0;
        $winnerLayerScore = -1;

        foreach ($pumpOrders as $o) {
            // Pull factor_id when available (rule-derived orders will have it)
            $factorId = $o['factor_id'] ?? null;
            $risk     = $this->scoreFactor($factorId);

            // Legacy layer score for deterministic fallback
            $layer   = $o['layer'] ?? 'therapy';
            $lscore  = $weights[$layer] ?? 0;

            // 1) Prefer higher numeric risk
            if ($risk > $winnerRisk) {
                $winnerRisk       = $risk;
                $winnerLayerScore = $lscore;
                $winnerOrder      = $o;
                continue;
            }

            // 2) If numeric risk ties exactly, fall back to higher layer
            if ($risk === $winnerRisk && $lscore > $winnerLayerScore) {
                $winnerLayerScore = $lscore;
                $winnerOrder      = $o;
            }
        }

        // Human-readable reason: prefer 'reason', else 'rule', else 'therapy'
        $label = $winnerOrder['reason'] ?? $winnerOrder['rule'] ?? 'therapy';

        return $winnerOrder
            ? "Higher risk (ICD-10 weighted) kept: {$label}"
            : 'requires human override or escalation';
    }

    /**
     * Pull live therapy readings (current infusion states).
     */
    // protected function collectFromTherapyReadings(): array
    // {
    //     $orders = [];

    //     $readings = DB::table('therapy_readings')
    //         ->select('therapy', 'rate', 'reason', 'measured_at')
    //         ->orderByDesc('measured_at')
    //         ->get();

    //     foreach ($readings as $r) {
    //         if ($r->rate > 0 && !isset($orders[$r->therapy])) {
    //             $orders[$r->therapy] = [
    //                 'rate'  => self::f2($r->rate),
    //                 'rule'  => $r->reason ?? 'active therapy',
    //                 'reason'   => $r->reason ?? 'active therapy',
    //                 'factor_id'=> null,
    //                 'pump'  => $this->inferPump($r->therapy),
    //                 'source'=> 'live',
    //                 'layer' => 'therapy',
    //                 'factor_id' => null,
    //             ];
    //         }
    //     }

    //     return $orders;
    // }
    protected function collectFromTherapyReadings(int $limit = 100): array
    {
        $orders = [];

        // 1) Pull only the most recent N active readings
        $readings = DB::table('therapy_readings')
            ->select('therapy', 'rate', 'reason', 'measured_at')
            ->where('rate', '>', 0)
            ->orderByDesc('measured_at')
            ->limit($limit)
            ->get()
            // 2) Keep only the first (latest) row per therapy
            ->unique('therapy');

        foreach ($readings as $r) {
            $orders[$r->therapy] = [
                'rate'      => self::f2($r->rate),
                'rule'      => $r->reason ?? 'active therapy',
                'reason'    => $r->reason ?? 'active therapy',
                'factor_id' => null,
                'pump'      => $r->therapy,
                'source'    => 'live',
                'layer'     => 'therapy',
            ];
        }

        return $orders;
    }

    protected function mapPumpToTherapy(string $pump): string
    {
        return match (true) {
            str_contains($pump, 'Heparin')     => 'Heparin',
            str_contains($pump, 'Protamine')   => 'Protamine',
            str_contains($pump, 'Insulin')     => 'Insulin',
            str_contains($pump, 'KCl') || str_contains($pump, 'KCI') => 'KCl',
            str_contains($pump, 'Vasopressor') => 'Norepi',
            default => $pump,
        };
    }
	
	/**
	 * Pulls recent sensor readings (lab/vital data) for context or rule triggers.
	 * Only considers measurements from the past N minutes (default 30).
	*/
	protected function collectFromSensorReadings(int $windowMinutes = 30): array
	{
		$since = now()->subMinutes($windowMinutes);

		$rows = DB::table('sensor_readings')
			->select('name', 'value', 'measured_at')
			->where('measured_at', '>=', $since)
			->orderByDesc('measured_at')
			->get();

		$out = [];
		foreach ($rows as $r) {
			$out[$r->name] = [
				'value'       => self::f2($r->value),
				'measured_at' => $r->measured_at,
				'source'      => 'sensor',
			];
		}

		return $out;
	}
	
	protected function collectOrdersFromFactors(): array
    {
        $orders = [];

        $factors = DB::table('factors')->get(['id', 'layer', 'condition', 'actions', 'rationale']);

        foreach ($factors as $f) {
            $actions = json_decode($f->actions, true) ?: [];

            $therapy = null;
            $intent  = null;
            $pump    = null;

            // 1) Hard "halt pump" rules (failsafe)
            if (isset($actions['halt'])) {
                // Example: "Heparin pump"
                $pump    = (string) $actions['halt'];
                $therapy = $this->mapPumpToTherapy($pump);   // Heparin pump → Heparin
                $intent  = 'halt';
            }
            // 2) Soft "drug_guard_action" style rules
            elseif (isset($actions['drug_guard_action'])) {
                $parsed  = $actions['drug_guard_action'];
                $therapy = $parsed['therapy'] ?? null;
                $intent  = $parsed['intent'] ?? null;
                $pump    = $therapy ? $therapy : null; // e.g. "Insulin pump"
            }

            // Optional ICD10 metadata (you already started this)
            $icdCode   = isset($actions['icd10_code'])   ? trim((string)$actions['icd10_code'])   : null;
            $icdWeight = isset($actions['icd10_weight']) ? (float)$actions['icd10_weight']        : 1.0;
            $meta      = $this->icdMeta($icdCode);

            $orders[$therapy] = [
                'factor_id'    => (int) $f->id,
                'therapy'      => $therapy,
                'pump'         => $pump ?: $therapy,
                'intent'       => $intent,               // 'halt', 'start', 'reduce', etc.
                'rule'         => $f->rationale,
                'layer'        => $f->layer ?? 'rule',
                'action'       => $actions,
                'source'       => 'rule',
                'icd10_code'   => $icdCode,
                'icd10_weight' => $icdWeight,
                'icd10_meta'   => $meta,
            ];
        }

        return $orders;
    }
	
	protected function parseDrugGuardAction(string $action): array
	{
		$action = strtolower($action);

		return match (true) {
			str_contains($action, 'halt diuretic')       => ['therapy' => 'Loop diuretic', 'intent' => 'halt'],
			str_contains($action, 'add kcl')             => ['therapy' => 'KCl', 'intent' => 'start'],
			str_contains($action, 'reduce milrinone')    => ['therapy' => 'Milrinone infusion', 'intent' => 'reduce'],
			str_contains($action, 'skip bolus')          => ['therapy' => 'Phenylephrine bolus', 'intent' => 'hold'],
			str_contains($action, 'increase insulin')    => ['therapy' => 'Insulin', 'intent' => 'increase'],
			str_contains($action, 'add phenyl')          => ['therapy' => 'Phenylephrine bolus', 'intent' => 'start'],
			str_contains($action, 'pause infusion')      => ['therapy' => 'Dexmedetomidine', 'intent' => 'pause'],
			// Add more mappings as needed
			default => ['therapy' => null, 'intent' => null],
		};
	}
	
	protected function parseCondition(string $expr): ?array
    {
        $expr = str_replace(["\u{202F}", "\u{00A0}"], " ", $expr);

        // Drop common unit tails after the numeric part
        // Example: "Glucose <60 mg/dL" -> "Glucose <60"
        $expr = preg_replace('/([<>]=?|==|=)\s*([\d.]+)\s*[^\d\s].*$/u', '$1 $2', $expr);

        // Normalize ions
        $expr = str_replace(['K⁺','Na⁺','Ca²⁺','Mg²⁺'], ['K','Na','Ca','Mg2'], $expr);

        preg_match('/^([\p{L}\d⁺⁻\s]+)\s*(<=|>=|<|>|==|=)\s*([\d.]+)/u', $expr, $match);
        if (!$match) return null;

        $name      = trim($match[1]);
        $operator  = $match[2] === '=' ? '==' : $match[2];
        $threshold = (float) $match[3];

        return [$name, $operator, $threshold];
    }
	
	protected function evaluate(float $value, string $operator, float $threshold): bool
	{
		return match ($operator) {
			'<'  => $value < $threshold,
			'<=' => $value <= $threshold,
			'>'  => $value > $threshold,
			'>=' => $value >= $threshold,
			'==' => $value == $threshold,
			default => false,
		};
	}
	
	/**
     * Fetch all sensor readings (not grouped) from the last N minutes.
     */
    protected function collectAllSensorReadings(int $windowMinutes = 30): array
    {
        $since = now()->subMinutes($windowMinutes);

        $rows = DB::table('sensor_readings')
            ->select('id', 'name', 'value', 'measured_at')
            ->where('measured_at', '>=', $since)
            ->orderBy('measured_at', 'asc')
            ->get();

        $out = [];
        foreach ($rows as $r) {
            $out[] = [
                'id'          => $r->id,
                'name'        => $r->name,
                'value'       => (float) $r->value,
                'measured_at' => $r->measured_at,
            ];
        }

        return $out;
    }

    /**
     * Compute numeric risk for a factor row using your actual schema.
     * Priority order:
     *  1) If icd10_weight is a real (non-default) value OR icd10_code present → use icd10_weight.
     *  2) Else fall back to derived risk from priority: 1.0 + (priority/10).
     *  3) Else 1.0 (neutral) so layer precedence decides.
    */
    private function scoreFactor(?int $factorId): float
    {
        if (!$factorId) return 0.0;

        // Look up factor.actions to see if an ICD weight was provided
        $f = DB::table('factors')->select('id', 'actions', 'priority')->where('id', $factorId)->first();
        if ($f) {
            $a = json_decode($f->actions ?? '[]', true) ?: [];
            if (!empty($a['icd10_code'])) {
                $w = isset($a['icd10_weight']) ? (float)$a['icd10_weight'] : 1.0;
                return max($w, 0.0);
            }
            if (isset($f->priority)) {
                return 1.0 + max(0, (int)$f->priority) / 10.0;
            }
        }

        return 1.0; // neutral; layer precedence decides
    }


    /** Treat 1.00 ± epsilon as default (i.e., "no special weight") */
    private static function isDefaultWeight(float $w): bool
    {
        return abs($w - 1.0) < 1e-6;
    }

    private function icdMeta(?string $code): array
    {
        if (!$code) {
            return ['code' => null, 'short' => null, 'long' => null];
        }

        $row = DB::table('icd10_codes')
            ->select([
                'code',
                DB::raw('short_description_valid_icd_10_fy2025 as short'),
                DB::raw('long_description_valid_icd_10_fy2025 as long'),
            ])
            ->where('code', $code)
            ->first();

        return [
            'code'  => $row->code  ?? $code,
            'short' => $row->short ?? null,
            'long'  => $row->long  ?? null,
        ];
    }

    /** Clamp to [0,1] */
    private static function clamp01(float $x): float
    {
        return max(0.0, min(1.0, $x));
    }

    /** Severity → [0..1] (your trigger buckets) */
    private static function sevPart(?string $severity): float
    {
        $s = strtolower(trim((string)$severity));
        if ($s !== '' && preg_match('/^[0-9]+(\.[0-9]+)?$/', $s)) {
            $v = (float)$s;
            if ($v <= 1)   return $v;
            if ($v <= 10)  return $v/10.0;
            if ($v <= 100) return $v/100.0;
            return 1.0;
        }
        return match ($s) {
            'none' => 0.00, 'soft' => 0.35, 'low' => 0.25,
            'medium', 'med' => 0.50, 'high' => 0.75,
            'critical', 'blocker' => 1.00, 'warning' => 0.40,
            'info', 'informational' => 0.10,
            default => (preg_match('/^s\s*[0-5]$/', $s) ? (int)str_replace('s','',$s)/5.0 : 0.40),
        };
    }

    /** Scope → [0..1] (your trigger buckets) */
    private static function scopePart(?string $scope): float
    {
        $t = strtolower(trim((string)$scope));
        if ($t !== '' && preg_match('/^[0-9]+(\.[0-9]+)?$/', $t)) {
            $v = (float)$t;
            if ($v <= 1)   return $v;
            if ($v <= 10)  return $v/10.0;
            if ($v <= 100) return $v/100.0;
            return 1.0;
        }
        return match ($t) {
            'local' => 0.25, 'user' => 0.40, 'session' => 0.50,
            'tenant' => 0.70,
            'org', 'organisation', 'organization' => 0.80,
            'global', 'system', 'all' => 1.00,
            default => 0.25,
        };
    }

    /** Base risk = 0.70*sev + 0.30*scope (clamped) */
    private static function computeRiskScoreBasic(?string $severity, ?string $scope): float
    {
        $wSev = 0.70; $wScp = 0.30;
        $base = $wSev * self::sevPart($severity) + $wScp * self::scopePart($scope);
        return round(self::clamp01($base), 2);
    }

    /** Full risk = clamp( base * patient_icd_multiplier ) */
    private function computeRiskScoreForPatient(?string $severity, ?string $scope, ?int $patientId = 6): float
    {
        // Always compute the base score
        $base = self::computeRiskScoreBasic($severity, $scope);

        // If no patient id provided, or multiplier not available, use base only
        if ($patientId === null) {
            return $base;
        }

        $mult = $this->patientIcd10Multiplier($patientId); // may return null
        if ($mult === null) {
            return $base;
        }

        // Apply multiplier and clamp
        return round(self::clamp01($base * $mult), 2);
    }

    /** Try several possible column names for the multiplier in icd10_risk_scores */
    /** Try several possible column names for the multiplier in icd10_risk_scores.
     *  Returns float if a row exists; returns null if no row or no column found.
    */
    private function icd10RiskMultiplierByCode(string $code): ?float
    {
        $table = 'icd10_risk_scores';

        $candidates = [
            'multiplier', 'weight', 'risk_weight', 'risk_multiplier',
            'score', 'risk_score', 'factor', 'value',
        ];

        $col = null;
        foreach ($candidates as $cand) {
            if (Schema::hasColumn($table, $cand)) { $col = $cand; break; }
        }
        if (!$col) {
            return null; // no suitable column at all
        }

        // NOTE: use the correct key column for your table: 'icd10_code' vs 'code'
        // If your table uses 'icd10_code', keep this line as-is; otherwise change to ->where('code', $code)
        $val = DB::table($table)->where('code', $code)->value($col);

        if ($val === null) {
            return null; // no row for this code
        }

        $m = (float)$val;
        return max(0.0, min(10.0, $m));
    }

    /** Latest ICD-10 multiplier for a patient (defaults to 1.0) */
    private function patientIcd10Multiplier(int $patientId): ?float
    {
        $pd = DB::table('patient_diagnoses as pd')
            ->leftJoin('icd10_codes as c', 'c.code', '=', 'pd.icd10_code') // works even if icd10_code_id doesn’t exist
            ->select([
                'pd.icd10_code',
                DB::raw('COALESCE(c.code, pd.icd10_code) AS code_str'),
            ])
            ->where('pd.patient_id', $patientId)
            ->where('pd.status', 'active')
            ->orderByDesc(DB::raw('COALESCE(pd.recorded_at, pd.id)'))
            ->first();

        // No patient row or no code → signal "no ICD weighting"
        $code = $pd->code_str ?? null;
        if (!$code) {
            return null;
        }

        // Look up a risk weight from icd10_risk_scores (robust column detection)
        $m = $this->icd10RiskMultiplierByCode($code);

        // If table/column/code not found, helper returns 1.0 by default — but to honor
        // your “don’t calculate when not found” rule, treat "no record" as null.
        // To do that, tweak icd10RiskMultiplierByCode to return null when row missing.
        return $m;
    }

    private static function f2(null|float|string $x): float
    {
        return round((float)$x, 2);
    }

    private static function r2(null|float $x): ?float
    {
        return is_null($x) ? null : $x;
    }

    protected function severityRank(string $sev): int
    {
        return match (strtolower($sev)) {
            'none' => 0, 'info' => 1, 'soft' => 2, 'low' => 3,
            'warning' => 4, 'medium', 'med' => 5,
            'high' => 6, 'critical','blocker' => 7,
            default => 4,
        };
    }

    protected function passesSeverityFloor(string $sev): bool
    {
        $floor = config('alerts.min_severity', 'high');
        // Quiet mode bumps the floor by one notch
        if (config('alerts.quiet_mode')) {
            $bump = [
                'none'=> 'low', 'low'=>'medium', 'medium'=>'high', 'high'=>'critical', 'critical'=>'critical'
            ];
            $floor = $bump[strtolower($floor)] ?? $floor;
        }
        return $this->severityRank($sev) >= $this->severityRank($floor);
    }

    protected function isAcked(string $kind, array $ordersArr, ?string $scope = null): bool
    {
        // how long an ACK/OVERRIDE keeps suppressing new conflicts
        $hours = 6; // <— just hard-code for now

        $query = DB::table('ack_events')
            ->where('policy_tag', $kind)
            ->whereIn('event', ['ACK'])
            ->where('occurred_at', '>=', now()->subHours($hours));

        if (!empty($ordersArr) && !empty($ordersArr[0])) {
            $first    = $ordersArr[0];
            $orderKey = $this->buildOrderKey($first);
            $query->where('order_key', $orderKey);
        }

        return $query->exists();
    }

    protected function isAckedLab(string $kind, array $ordersArr, ?string $scope = null): bool
    {
        // how long an ACK/OVERRIDE keeps suppressing new conflicts
        $hours = 6; // <— just hard-code for now

        $query = DB::table('ack_events_lab')
            ->where('policy_tag', $kind)
            ->whereIn('event', ['ACK'])
            ->where('occurred_at', '>=', now()->subHours($hours));

        if (!empty($ordersArr) && !empty($ordersArr[0])) {
            $first    = $ordersArr[0];
            $orderKey = $this->buildOrderKey($first);
            $query->where('order_key', $orderKey);
        }

        return $query->exists();
    }

    // Call this from your controller when a user acknowledges in UI.
    // Keep here for completeness.
    public function acknowledge(string $kind, ?string $scope, array $ordersArr, ?int $userId): void
    {
        $hours = (int) config('alerts.post_ack_snooze_hr', 6);
        DB::table('conflicts_acks')->insert([
            'kind'      => $kind,
            'scope'     => $scope,
            'orders'    => json_encode($ordersArr),
            'acked_by'  => $userId,
            'ack_until' => now()->addHours($hours),
            'created_at'=> now(),
            'updated_at'=> now(),
        ]);
    }

    // --- Organ-system aggregation key -------------------------------------------
    protected function organForTherapy(string $therapy): string
    {
        $t = strtolower($therapy);
        return match (true) {
            str_contains($t, 'insulin'),
            str_contains($t, 'dextrose') => 'endocrine',

            str_contains($t, 'heparin'),
            str_contains($t, 'protamine') => 'hematologic',

            str_contains($t, 'kcl'),
            str_contains($t, 'diuretic') => 'renal',

            str_contains($t, 'norepi'),
            str_contains($t, 'vasodilator'),
            str_contains($t, 'vasopressor') => 'cardiovascular',

            default => 'general',
        };
    }

    // --- Single gate to decide emission -----------------------------------------
    protected function shouldEmit(array $signature, string $severity, array $ordersArr, ?string $scopeOverride = null): bool
    {
        if (!$this->passesSeverityFloor($severity)) return false;

        $kind  = $signature['kind'] ?? '';
        $scope = $scopeOverride ?? ($signature['scope'] ?? null);
        if ($this->isAcked($kind, $ordersArr, $scope)) return false;

        return true;
    }

    protected function shouldEmitLab(array $signature, string $severity, array $ordersArr, ?string $scopeOverride = null): bool
    {
        if (!$this->passesSeverityFloor($severity)) return false;

        $kind  = $signature['kind'] ?? '';
        $scope = $scopeOverride ?? ($signature['scope'] ?? null);
        if ($this->isAckedLab($kind, $ordersArr, $scope)) return false;

        return true;
    }

    /**
     * Reproduce the same key as the dashboard's orderKey() JS helper.
    */
    protected function buildOrderKey(array $o): string
    {
        $payload = [
            'therapy' => (string) ($o['therapy'] ?? ''),
            'command' => (string) ($o['command'] ?? ''),
            'rule'    => (string) ($o['rule'] ?? ''),
            'layer'   => (string) ($o['layer'] ?? ''),
            'intent'  => (string) ($o['intent'] ?? ''),
        ];

        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        // TextEncoder + btoa in JS === base64_encode on UTF-8 JSON in PHP
        return base64_encode($json);
    }

    public function getOrderArray(){
        return array_merge(
            $this->collectOrdersFromFactors(),
            $this->collectFromTherapyReadings()
        );
    }

    protected function mapConditionNameToSensorName(string $target): string
    {
        $t = strtolower(trim($target));

        return match (true) {
            $t === 'potassium'        => 'K',
            $t === 'sodium'           => 'Na',
            $t === 'magnesium'        => 'Mg2',
            $t === 'calcium'          => 'Ca',
            $t === 'lactate'          => 'SerumLactate',
            $t === 'temperature'      => 'Temp',
            $t === 'map'              => 'MAP',
            $t === 'spo2'             => 'SpO2',
            $t === 'heart rate',
            $t === 'hr'               => 'HR',
            default                   => $target, // fallback: unchanged
        };
    }
}
