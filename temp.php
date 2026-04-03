<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ConflictFinder
{
    /**
     * Detect runtime therapy conflicts combining live readings and rule actions.
     */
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
                    $row = [
                        'kind'               => 'therapy_conflict',
                        'severity'           => 'critical',
                        'scope'              => "{$a} ↔ {$b}",
                        'reason'             => "Opposing therapies active while reading {$name}={$value}",
                        'orders'             => json_encode([$orders[$a], $orders[$b]]),
                        'resolution'         => $this->resolveByLayer([$orders[$a], $orders[$b]]),
                        'sensor_reading_id'  => $sensor['id'],
                        'created_at'         => now(),
                        'updated_at'         => now(),
                    ];

                    DB::table('conflicts')->insert($row);
                    $loggedConflicts[] = $row;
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

                    DB::table('conflicts').insert($row);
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
                    'rate'   => $r->rate,
                    'rule'   => $r->reason ?? 'active therapy',
                    'pump'   => $this->inferPump($r->therapy),
                    'source' => 'live',
                    'layer'  => 'therapy',
                ];
            }
        }

        return $orders;
    }

    /**
     * Choose which layer "wins" if multiple affect same pump.
     */
    protected function resolveByLayer(array $pumpOrders): string
    {
        // Assign numeric priority weights to layers
        $weights = [
            'failsafe' => 3,
            'safety'   => 2,
            'therapy'  => 1,
            'rule'     => 0,
        ];

        $max    = -1;
        $winner = null;

        foreach ($pumpOrders as $o) {
            $layer = $o['layer'] ?? 'rule';
            $w     = $weights[$layer] ?? 0;

            if ($w > $max) {
                $max    = $w;
                $winner = $o['rule'] ?? '';
            }
        }

        return $winner
            ? "Higher layer rule kept: {$winner}"
            : 'requires human override or escalation';
    }

    protected function inferPump(string $therapy): string
    {
        return match (true) {
            str_contains($therapy, 'Heparin')      => 'Heparin pump',
            str_contains($therapy, 'Protamine')    => 'Heparin pump',
            str_contains($therapy, 'Insulin')      => 'Insulin pump',
            str_contains($therapy, 'KCl'),
            str_contains($therapy, 'KCI')          => 'KCl pump',
            str_contains($therapy, 'Norepi'),
            str_contains($therapy, 'Vasopressor')  => 'Vasopressor pump',
            default                                => "{$therapy} pump",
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
            default                             => $pump,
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
                'value'       => (float) $r->value,
                'measured_at' => $r->measured_at,
                'source'      => 'sensor',
            ];
        }

        return $out;
    }

    protected function collectOrdersFromFactors(): array
    {
        $orders = [];

        $factors = DB::table('factors')
            ->get(['layer', 'condition', 'actions', 'rationale']);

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
                $parsed  = $this->parseDrugGuardAction($actions['drug_guard_action']);
                $therapy = $parsed['therapy'] ?? null;
                $intent  = $parsed['intent'] ?? null;
            }

            if ($therapy && $intent) {
                $orders[$therapy] = [
                    'therapy' => $therapy,
                    'intent'  => $intent,
                    'rule'    => $f->rationale,
                    'layer'   => $f->layer ?? 'rule',
                    'action'  => $actions,
                    'source'  => 'rule',
                ];
            }
        }

        return $orders;
    }

    protected function parseDrugGuardAction(string $action): array
    {
        $action = strtolower($action);

        return match (true) {
            str_contains($action, 'halt diuretic')     => ['therapy' => 'Loop diuretic',       'intent' => 'halt'],
            str_contains($action, 'add kcl')           => ['therapy' => 'KCl',                 'intent' => 'start'],
            str_contains($action, 'reduce milrinone')  => ['therapy' => 'Milrinone infusion',  'intent' => 'reduce'],
            str_contains($action, 'skip bolus')        => ['therapy' => 'Phenylephrine bolus', 'intent' => 'hold'],
            str_contains($action, 'increase insulin')  => ['therapy' => 'Insulin',             'intent' => 'increase'],
            str_contains($action, 'add phenyl')        => ['therapy' => 'Phenylephrine bolus', 'intent' => 'start'],
            str_contains($action, 'pause infusion')    => ['therapy' => 'Dexmedetomidine',     'intent' => 'pause'],
            // Add more mappings as needed
            default                                    => ['therapy' => null,                  'intent' => null],
        };
    }

    protected function parseCondition(string $expr): ?array
    {
        preg_match('/^([\p{L}\d⁺⁻\s]+)\s*(<=|>=|<|>|==|=)\s*([\d.]+)/u', $expr, $match);
        if (!$match) {
            return null;
        }

        $name      = trim($match[1]);
        $operator  = $match[2] === '=' ? '==' : $match[2];
        $threshold = (float) $match[3];

        return [$name, $operator, $threshold];
    }

    protected function evaluate(float $value, string $operator, float $threshold): bool
    {
        return match ($operator) {
            '<'   => $value < $threshold,
            '<='  => $value <= $threshold,
            '>'   => $value > $threshold,
            '>='  => $value >= $threshold,
            '=='  => $value == $threshold,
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
}


public function computeDoses(array $labs, array $vitals): array
    {
        $conflictFinder = new ConflictFinder();
        $readings = array_merge($labs, $vitals);
        $cand = [];
        // \Log::debug('sensore reading', $readings);
        foreach ($this->triggers as $p => [$lo,$hi,$tx]) {
            if (!isset($readings[$p])) continue;
            $v = $readings[$p];
            $breach = ($lo!==null && $v<$lo) || ($hi!==null && $v>$hi);
            if(!$breach) continue;

            $delta = ($lo!==null && $v<$lo)? $lo-$v : $v-$hi;
            // $cand[] = ['therapy'=>$tx, 'delta'=>$delta, 'sev'=>abs($delta),'param'=>$p,'val'=>$v];
        }

        usort($cand, function($a,$b){
            return $this->hierarchy[$a['therapy']] <=> $this->hierarchy[$b['therapy']]
                ?: $b['sev'] <=> $a['sev'];
        });

        $out=[];
        $therapyArray = [];
        foreach ($cand as $c) {
            $t = $c['therapy'];
            if(isset($out[$t])) continue;
            $base = $this->therapyBase[$t] ?? 0;
            $out[$t] = [
                'rate' => $this->doseAdjust($t, $c['delta'], $base),
                'reason' => $c['delta'] < 0 ? 'low' : 'high',
            ];
            $therapyArray[] = $out[$t];
            \Log::debug('output', [$c['val'],$c['param'],$t,$out[$t]['rate'],$out[$t]['reason']]);
        }
        \Log::debug('therapy array', $therapyArray);
        foreach ($readings as $name => $value) {
                // $out[$t] = ['rate' => $b, 'reason' => 'base'];
                $therapypayload = $therapyArray[$name] ?? [];
                \Log::debug('out', [$therapypayload,$name,$value]);
                // $conflicts = $conflictFinder->detectRealtime($readings);
        }
		
		// 🔍 Run conflict detection after computing doses
       

        return $out;
    }