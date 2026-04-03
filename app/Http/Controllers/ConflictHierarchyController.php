<?php
// app/Http/Controllers/ConflictHierarchyController.php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\PatientDiagnosis;

class ConflictHierarchyController extends Controller
{
    public function show(Request $request, $id)
    {
        $windowMin = (int) $request->query('window', 30);
        $lab_reading = $request->query('lab_reading');
        $windowMin = max(1, min(240, $windowMin)); // clamp 1..240 minutes

        $end   = Carbon::now(); // "now" in app timezone
        $start = $end->copy()->subMinutes($windowMin);
        
        // Resolve model (Conflicts vs Conflict)
        $modelClass = class_exists(\App\Models\Conflicts::class)
            ? \App\Models\Conflicts::class
            : \App\Models\Conflict::class;

        $table = (new $modelClass)->getTable();

        // Cache column listing (forever)
        $cols = Cache::rememberForever("cols:{$table}", function () use ($table) {
            return Schema::getColumnListing($table);
        });
        $has  = static fn (string $c) => in_array($c, $cols, true);

        // Optional column
        if($lab_reading){
            $sensorCol = $has('lab_reading_id') ? 'lab_reading_id' : null;
        }
        else{
            $sensorCol = $has('sensor_reading_id') ? 'sensor_reading_id' : null;
        }

        // Fetch root (tiny projection)
        /** @var \Illuminate\Database\Eloquent\Model $root */
        $root = $modelClass::query()
            ->select(array_merge(
                ['id','created_at','severity','kind','scope', 'risk_score', 'reason', 'resolution'],
                $sensorCol ? [$sensorCol] : []
            ))
            ->findOrFail($id);

        // ---- cutoff from request/cache/config, clamp 0..1
        $defaultCut = (float) config('traceloop.risk_cutoff', 0.30);
        $cutoff = $this->clamp01((float) ($request->query('cutoff', Cache::get("cutoff:{$table}", $defaultCut))));
        Cache::put("cutoff:{$table}", $cutoff, 3600);

        $cut   = number_format($cutoff, 2);
        $cacheKey = "cf-hierarchy:{$table}:{$id}:c{$cut}";

        // Short response cache (60s); includes cutoff in key
        return Cache::remember($cacheKey, 60, function () use (
            $table, $sensorCol, $root, $request, $cutoff
        ) {
            $limit = 10;

            // Root timestamp for ±15m window
            $ts = $root->getAttribute('created_at') instanceof \DateTimeInterface
                ? Carbon::instance($root->getAttribute('created_at'))
                : Carbon::parse($root->getAttribute('created_at'));

            $start = $ts->copy()->subMinutes(15);
            $end   = $ts->copy()->addMinutes(15);

            // ---- UNION ALL pieces (index-friendly), then cap
            $base = DB::table($table)
                ->select(array_merge(
                    ['id','created_at','severity','kind','scope','risk_score', 'reason', 'resolution'],
                    $sensorCol ? [$sensorCol] : []
                ))
                ->where('id', '!=', $root->id);

            $pieces = [];

            if ($sensorCol && ($sid = $root->{$sensorCol})) {
                $pieces[] = (clone $base)->where($sensorCol, $sid)->orderByDesc('created_at')->limit(300);
            }
            if ($root->kind) {
                $pieces[] = (clone $base)->where('kind', $root->kind)->orderByDesc('created_at')->limit(300);
            }
            if ($root->scope) {
                $pieces[] = (clone $base)->where('scope', $root->scope)->orderByDesc('created_at')->limit(300);
            }
            if ($root->severity) {
                $pieces[] = (clone $base)->where('severity', $root->severity)->orderByDesc('created_at')->limit(300);
            }
            // Time window piece
            $pieces[] = (clone $base)
                ->whereBetween('created_at', [$start, $end])
                ->orderByDesc('created_at')
                ->limit(300);

            // Build UNION ALL chain
            $union = array_shift($pieces);
            foreach ($pieces as $p) {
                $union->unionAll($p);
            }

            // Wrap, select, cap
            $query = DB::query()
                ->fromSub($union, 'u')
                ->select('u.*')
                ->orderByDesc('u.created_at')
                ->groupBy('kind', 'scope')
                ->limit(600);

            $rows = collect($query->get());

            // ---- Compute risk and filter by cutoff
            $weights = config('traceloop.risk_weights', ['severity' => 0.7, 'scope' => 0.3]);

            $rows = $rows->map(function ($c) use ($weights) {
                // Prefer DB-provided risk
                if (isset($c->risk_score)) {
                    $c->risk = (float) $c->risk_score;
                    return $c;
                }
                if (isset($c->computed_risk)) {
                    $c->risk = (float) $c->computed_risk;
                    return $c;
                }

                // Derive from severity/scope if needed
                $sev   = isset($c->severity) ? $this->normalizeSeverity((string) $c->severity) : null;
                $scope = isset($c->scope)    ? $this->normalizeScope((string) $c->scope)       : null;

                $risk = 0.0; $wSum = 0.0;
                if ($sev !== null)   { $risk += ($weights['severity'] ?? 0) * $sev; $wSum += ($weights['severity'] ?? 0); }
                if ($scope !== null) { $risk += ($weights['scope']    ?? 0) * $scope; $wSum += ($weights['scope']    ?? 0); }

                $c->risk = $wSum > 0 ? round($risk / $wSum, 3) : null;
                return $c;
            })
            ->filter(function ($c) use ($cutoff) {
                // exclude unknown-risk rows; change policy here if desired
                return isset($c->risk) ? ($c->risk >= $cutoff) : false;
            })
            ->values();

            // ---- Buckets from filtered rows
            $similarBySensor   = ($sensorCol && $root->{$sensorCol})
                ? $rows->where($sensorCol, $root->{$sensorCol})->take($limit)
                : collect();
            $similarByKind     = $rows->where('kind', $root->kind)->take($limit);
            $similarByScope    = $rows->where('scope', $root->scope)->take($limit);
            $similarBySeverity = $rows->where('severity', $root->severity)->take($limit);
            $nearInTime        = $rows->filter(fn ($c) =>
                $c->created_at && Carbon::parse($c->created_at)->between($start, $end)
            )->take($limit);

            $pyramid = [
                'sensor'   => ['label' => 'Sensor',    'count' => $similarBySensor->count(),   'color' => 'rgb(74, 144, 226)'],
                'kind'     => ['label' => 'Kind',      'count' => $similarByKind->count(),     'color' => 'rgb(93, 183, 161)'],
                'scope'    => ['label' => 'Scope',     'count' => $similarByScope->count(),    'color' => 'rgb(155, 143, 193)'],
                'severity' => ['label' => 'Severity',  'count' => $similarBySeverity->count(), 'color' => 'rgb(242, 139, 130)'],
                'time'     => ['label' => '±15m',      'count' => $nearInTime->count(),        'color' => 'rgb(122, 133, 147)'],
            ];

            $tree = [
                'sensor'   => $similarBySensor,
                'kind'     => $similarByKind,
                'scope'    => $similarByScope,
                'severity' => $similarBySeverity,
                'time'     => $nearInTime,
            ];

            $conflictStack = collect($pyramid)->map(function ($tier, $key) use ($tree) {
                return [
                    'key'       => $key,
                    'label'     => $tier['label'],
                    'count'     => $tier['count'],
                    'color'     => $tier['color'],
                    'conflicts' => $tree[$key]->map(function ($c) {
                        return [
                            'id'     => $c->id,
                            'rule'   => $c->kind ?? $c->scope ?? '—',
                            'status' => $c->severity ?? 'N/A',
                            'risk'   => isset($c->risk) ? round((float) $c->risk, 3) : null,
                        ];
                    })->values(),
                ];
            })->values()->all();

            $decisionId = $root->id;

            // Controller (or wherever you build the query)
            $diagnoses = PatientDiagnosis::query()
                ->join('patients', 'patients.id', '=', 'patient_diagnoses.patient_id')
                ->leftJoin('icd10_codes', 'icd10_codes.code', '=', 'patient_diagnoses.icd10_code')
                ->select([
                    'patient_diagnoses.*',
                    DB::raw("COALESCE(
                        patients.full_name,
                        TRIM(CONCAT(
                            patients.first_name,' ',
                            NULLIF(patients.middle_name,''),
                            CASE WHEN patients.middle_name IS NULL OR patients.middle_name='' THEN '' ELSE ' ' END,
                            patients.last_name
                        ))
                    ) AS patient_name"),
                    // Pull the ICD-10 long description for FY2025
                    'icd10_codes.long_description_valid_icd_10_fy2025 AS icd10_description',
                ])
                ->orderByDesc('patient_diagnoses.recorded_at') // qualify to avoid ambiguity
                ->limit(1)
                ->get(); // <- actually execute the query

            $html = view('conflict-hierarchy', compact(
                'root', 'pyramid', 'tree', 'decisionId', 'sensorCol',
                'similarBySensor', 'similarByKind', 'similarByScope', 'similarBySeverity', 'nearInTime',
                'conflictStack', 'cutoff', 'diagnoses'
            ))->render();

            if ($request->wantsJson()) {
                return response()->json(['html' => $html], 200);
            }

            return response($html, 200)->header('Content-Type', 'text/html; charset=UTF-8');
        });
    }

    // ---------- helpers ----------
    private function clamp01(float $v): float
    {
        return max(0.0, min(1.0, $v));
    }

    private function normalizeSeverity(string $raw): float
    {
        $map = array_change_key_case(config('traceloop.severity_map', []), CASE_LOWER);
        $s   = strtolower(trim($raw));

        if (isset($map[$s])) return $this->clamp01((float) $map[$s]);

        if (preg_match('/^\d*\.?\d+$/', $s)) {
            $n = (float) $s;
            if ($n <= 1.0) return $this->clamp01($n);
            if ($n <= 10.0) return $this->clamp01($n / 10.0);
            if ($n <= 100.0) return $this->clamp01($n / 100.0);
        }
        if (preg_match('/^s\s*([0-5])$/i', $s, $m)) {
            $n = (int) $m[1]; // S0..S5
            return $this->clamp01($n / 5);
        }
        return 0.4;
    }

    private function normalizeScope(string $raw): float
    {
        $map = array_change_key_case(config('traceloop.scope_map', []), CASE_LOWER);
        $s   = strtolower(trim($raw));

        if (isset($map[$s])) return $this->clamp01((float) $map[$s]);

        if (preg_match('/^\d*\.?\d+$/', $s)) {
            $n = (float) $s;
            if ($n <= 1.0) return $this->clamp01($n);
            if ($n <= 10.0) return $this->clamp01($n / 10.0);
            if ($n <= 100.0) return $this->clamp01($n / 100.0);
        }
        return 0.25;
    }
}
