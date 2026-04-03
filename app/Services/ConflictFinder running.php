<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ConflictFinder
{
    public function detectRealtime(array $sensor, ?array $therapyReading = null): array
    {
        $logged = [];

        // 1) Build orders from rules + optional single live therapy reading
        $orders = $this->collectOrdersFromFactors();

        if ($therapyReading && ($therapyReading['rate'] ?? 0) > 0) {
            $therapy = $therapyReading['therapy'];
            $orders[$therapy] = [
                'therapy' => $therapy,
                'rate'    => (float) $therapyReading['rate'],
                'rule'    => $therapyReading['reason'] ?? 'active therapy',
                'reason'  => $therapyReading['reason'] ?? 'active therapy',
                'factor_id' => null,
                'pump'    => $this->inferPump($therapy),
                'source'  => 'live',
                'layer'   => 'therapy',
            ];
        }

        // 2) Define opposing therapies
        $therapyPairs = [
            ['Insulin', 'Dextrose'],
            ['Heparin', 'Protamine'],
            ['Loop diuretic', 'KCl'],
            ['Norepi', 'Vasodilator'],
        ];

        $name  = $sensor['name'];
        $value = (float) $sensor['value'];

        // A. Therapy conflicts (only once for this single sensor)
        foreach ($therapyPairs as [$a, $b]) {
            if (isset($orders[$a], $orders[$b])) {
                $signature = [
                    'kind'              => 'therapy_conflict',
                    'scope'             => "{$a} ↔ {$b}",
                    'sensor_reading_id' => $sensor['id'] ?? null,
                ];

                $payload = [
                    'severity'    => 'critical',
                    'reason'      => "Opposing therapies active while reading {$name}={$value}",
                    'orders'      => json_encode([$orders[$a], $orders[$b]]),
                    'resolution'  => $this->resolveByLayer([$orders[$a], $orders[$b]]),
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];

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

            [$target, $operator, $threshold] = $parsed;
            if (strcasecmp($target, $name) !== 0) {
                continue;
            }

            if ($this->evaluate($value, $operator, $threshold)) {
                $actions = json_decode($factor->actions, true) ?: [];

                $signature = [
                    'kind'              => 'drug_guard',
                    'scope'             => "{$target} {$operator} {$threshold}",
                    'sensor_reading_id' => $sensor['id'] ?? null,
                ];

                $payload = [
                    'severity'    => 'soft',
                    'reason'      => "Triggered by {$name}={$value}",
                    'orders'      => json_encode([$actions]),
                    'resolution'  => $factor->rationale ?? 'Check rule',
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];

                DB::table('conflicts')->updateOrInsert($signature, $payload);
                $logged[] = $signature + $payload;
            }
        }

        // C. Sensor-level contextual conflicts
        if ($name === 'Glucose') {
            if ($value < 60 && isset($orders['Insulin'])) {
                $signature = [
                    'kind'              => 'sensor_conflict',
                    'scope'             => 'Hypoglycemia vs Insulin',
                    'sensor_reading_id' => $sensor['id'] ?? null,
                ];

                $payload = [
                    'severity'    => 'critical',
                    'reason'      => "Glucose {$value} mg/dL but Insulin therapy active",
                    'orders'      => json_encode([$orders['Insulin']]),
                    'resolution'  => 'Suspend insulin or administer dextrose',
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];

                DB::table('conflicts')->updateOrInsert($signature, $payload);
                $logged[] = $signature + $payload;
            }

            if ($value > 250 && isset($orders['Dextrose'])) {
                $signature = [
                    'kind'              => 'sensor_conflict',
                    'scope'             => 'Hyperglycemia vs Dextrose',
                    'sensor_reading_id' => $sensor['id'] ?? null,
                ];

                $payload = [
                    'severity'    => 'critical',
                    'reason'      => "Glucose {$value} mg/dL but Dextrose therapy active",
                    'orders'      => json_encode([$orders['Dextrose']]),
                    'resolution'  => 'Hold dextrose infusion or review glycemic control',
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];

                DB::table('conflicts')->updateOrInsert($signature, $payload);
                $logged[] = $signature + $payload;
            }
        }

        return $logged;
    }
    public function detect(): array
    {
        $loggedConflicts = [];

        // 1️⃣ Fetch active therapy orders and rule-based actions
        $orders = array_merge(
            $this->collectOrdersFromFactors(),
            $this->collectFromTherapyReadings()
        );

        // 2️⃣ Fetch all recent sensor readings (not grouped)
        $sensors = $this->collectAllSensorReadings();

        // 3️⃣ Define opposing therapies
        $therapyPairs = [
            ['Insulin', 'Dextrose'],
            ['Heparin', 'Protamine'],
            ['Loop diuretic', 'KCl'],
            ['Norepi', 'Vasodilator'],
        ];

        // 4️⃣ Iterate through each sensor reading
        foreach ($sensors as $sensor) {
            $name  = $sensor['name'];
            $value = (float) $sensor['value'];

            // A. Therapy conflicts
            foreach ($therapyPairs as [$a, $b]) {
                if (isset($orders[$a], $orders[$b])) {
                    $signature = [
                        'kind'   => 'therapy_conflict',
                        'scope'  => "{$a} ↔ {$b}",
                        // if you want per-sensor uniqueness keep this, otherwise drop it:
                        'sensor_reading_id' => $sensor['id'] ?? null,
                    ];

                    $payload = $signature + [
                        'severity'          => 'critical',
                        'reason'            => "Opposing therapies active while reading {$name}={$value}",
                        'orders'            => json_encode([$orders[$a], $orders[$b]]),
                        'resolution'        => $this->resolveByLayer([$orders[$a], $orders[$b]]),
                        'created_at'        => now(),
                        'updated_at'        => now(),
                    ];

                    DB::table('conflicts')->updateOrInsert($signature, $payload);
                    $loggedConflicts[] = $payload;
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
                    $actions = json_decode($factor->actions, true) ?: [];

                    $row = [
                        'kind'               => 'drug_guard',
                        'severity'           => 'soft',
                        'scope'              => "{$target} {$operator} {$threshold}",
                        'reason'             => "Triggered by {$name}={$value}",
                        'orders'             => json_encode([$actions]),
                        'resolution'         => $factor->rationale ?? 'Check rule',
                        'sensor_reading_id'  => $sensor['id'],
                        'created_at'         => now(),
                        'updated_at'         => now(),
                    ];

                    DB::table('conflicts')->insert($row);
                    $loggedConflicts[] = $row;
                }
            }

            // C. Sensor-level contextual conflicts (e.g., glucose safety)
            if ($name === 'Glucose') {
                if ($value < 60 && isset($orders['Insulin'])) {
                    $row = [
                        'kind'               => 'sensor_conflict',
                        'severity'           => 'critical',
                        'scope'              => 'Hypoglycemia vs Insulin',
                        'reason'             => "Glucose {$value} mg/dL but Insulin therapy active",
                        'orders'             => json_encode([$orders['Insulin']]),
                        'resolution'         => 'Suspend insulin or administer dextrose',
                        'sensor_reading_id'  => $sensor['id'],
                        'created_at'         => now(),
                        'updated_at'         => now(),
                    ];

                    DB::table('conflicts')->insert($row);
                    $loggedConflicts[] = $row;
                }

                if ($value > 250 && isset($orders['Dextrose'])) {
                    $row = [
                        'kind'               => 'sensor_conflict',
                        'severity'           => 'critical',
                        'scope'              => 'Hyperglycemia vs Dextrose',
                        'reason'             => "Glucose {$value} mg/dL but Dextrose therapy active",
                        'orders'             => json_encode([$orders['Dextrose']]),
                        'resolution'         => 'Hold dextrose infusion or review glycemic control',
                        'sensor_reading_id'  => $sensor['id'],
                        'created_at'         => now(),
                        'updated_at'         => now(),
                    ];

                    DB::table('conflicts')->insert($row);
                    $loggedConflicts[] = $row;
                }
            }
        }

        return $loggedConflicts;
    }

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
    protected function collectFromTherapyReadings(): array
    {
        $orders = [];

        $readings = DB::table('therapy_readings')
            ->select('therapy', 'rate', 'reason', 'measured_at')
            ->orderByDesc('measured_at')
            ->get();

        foreach ($readings as $r) {
            if ($r->rate > 0) {
                $orders[$r->therapy] = [
                    'rate'  => $r->rate,
                    'rule'  => $r->reason ?? 'active therapy',
                    'reason'   => $r->reason ?? 'active therapy',
                    'factor_id'=> null,
                    'pump'  => $this->inferPump($r->therapy),
                    'source'=> 'live',
                    'layer' => 'therapy',
                    'factor_id' => null,
                ];
            }
        }

        return $orders;
    }

    protected function inferPump(string $therapy): string
    {
        return match (true) {
            str_contains($therapy, 'Heparin')     => 'Heparin pump',
            str_contains($therapy, 'Protamine')   => 'Heparin pump',
            str_contains($therapy, 'Insulin')     => 'Insulin pump',
            str_contains($therapy, 'KCl'),
            str_contains($therapy, 'KCI')         => 'KCl pump',
            str_contains($therapy, 'Norepi'),
            str_contains($therapy, 'Vasopressor') => 'Vasopressor pump',
            default                               => "{$therapy} pump",
        };
    }

    protected function mapPumpToTherapy(string $pump): string
    {
        return match (true) {
            str_contains($pump, 'Heparin')     => 'Heparin',
            str_contains($pump, 'Protamine')   => 'Protamine',
            str_contains($pump, 'Insulin')     => 'Insulin',
            str_contains($pump, 'KCl'),
            str_contains($pump, 'KCI')         => 'KCl',
            str_contains($pump, 'Vasopressor') => 'Norepi',
            default                            => $pump,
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
				'value'       => (float)$r->value,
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

			// Support both therapy failsafe rules and drug_guard actions
			$therapy = null;
			$intent  = null;
			$pump    = null;

			if (isset($actions['halt'])) {
				$pump    = $actions['halt'];
				$therapy = $this->mapPumpToTherapy($pump);
				$intent  = 'halt';
			} elseif (isset($actions['drug_guard_action'])) {
				$parsed = $this->parseDrugGuardAction($actions['drug_guard_action']);
				$therapy = $parsed['therapy'] ?? null;
				$intent  = $parsed['intent'] ?? null;
			}

			if ($therapy && $intent) {

                $icdCode   = isset($actions['icd10_code']) ? trim((string)$actions['icd10_code']) : null;
                $icdWeight = isset($actions['icd10_weight']) ? (float)$actions['icd10_weight'] : 1.0;
				$orders[$therapy] = [
                    'factor_id' => (int)$f->id,
					'therapy' => $therapy,
					'intent'  => $intent,
					'rule'    => $f->rationale,
					'layer'   => $f->layer ?? 'rule',
					'action'  => $actions,
					'source'  => 'rule',
                     // 🔹 embed ICD into the order JSON so the UI can show it
                    'icd10_code'   =>$icdCode,   // e.g. "E11.65"
                    // 'icd10_short'  => $meta['short'],  // FY2025 short description
                    // 'icd10_long'   => $meta['long'],   // FY2025 long description
                    'icd10_weight' => $icdWeight,
				];
			}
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
		preg_match('/^([\p{L}\d⁺⁻\s]+)\s*(<=|>=|<|>|==|=)\s*([\d.]+)/u', $expr, $match);

		if (!$match) return null;

		$name     = trim($match[1]);
		$operator = $match[2] === '=' ? '==' : $match[2];
		$threshold= floatval($match[3]);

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
}
