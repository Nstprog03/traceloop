<?php

/* -----------------------------------------------------------------
 * 3.  LAB-VALUE AUTO-RESOLUTION
 * ----------------------------------------------------------------- */
namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\Conflicts;
use App\Models\AckEventLab;
use App\Models\AckEvent;
use App\Services\ConflictFinder;

class ConflictResolver
{
    /** check pump *and* lab criteria periodically */
    public function runAllAutoResolves(): void
    {
        $this->autoResolveFromPumps();
        $this->autoResolveFromLabs();   // ← new
    }

    /** NEW: close conflicts when lab back in range */
    public function autoResolveFromLabs(): void
    {
        // configurable resolution rules (keys are LOWERCASE lab names)
        $labRules = [
            'potassium' => ['max' => 5.5, 'min' => 3.0],
            'inr'       => ['max' => 3.5],
            'lactate'   => ['max' => 2.5],
            // add IL-6, etc. as needed
        ];

        // join conflicts with their initial lab_reading row
        $open = DB::table('conflicts as c')
            ->leftJoin('lab_readings as lr', 'lr.id', '=', 'c.lab_reading_id')
            ->whereIn('c.status', [Conflicts::STATUS_ACTIVE, Conflicts::STATUS_ACKED])
            ->where('c.kind', 'lab_conflict')
            ->select(
                'c.*',
                'lr.patient_id as lab_patient_id',
                'lr.name as lab_name'
            )
            ->get();

        foreach ($open as $c) {
            // lab name from lab_readings (e.g. "Potassium", "Lactate")
            $labName = $c->lab_name;
            if (!$labName) {
                continue; // no lab attached → nothing to auto-resolve
            }

            // normalize to lowercase for rule lookup
            $labKey = strtolower($labName);
            if (!isset($labRules[$labKey])) {
                continue; // we don't have auto-resolution rules for this lab
            }

            // prefer lab_patient_id from the join, fall back to conflict.patient_id if present
            $patientId = $c->lab_patient_id ?? $c->patient_id;
            if (!$patientId) {
                continue;
            }

            // latest value of this lab for this patient
            $lastVal = $this->latestLab($patientId, $labName); // uses lab_readings.name
            if ($lastVal === null) {
                continue;
            }

            $rule = $labRules[$labKey];
            $ok   = (!isset($rule['max']) || $lastVal <= $rule['max'])
                && (!isset($rule['min']) || $lastVal >= $rule['min']);

            // build orderKey only if we actually need it
            $orderKey = null;
            if ($ok) {
                $conflictFinder = ConflictFinder::new();
                $ordersArr      = $conflictFinder->getOrderArray();
                if (!empty($ordersArr[0] ?? null)) {
                    $orderKey = $this->buildOrderKey($ordersArr[0]);
                }
            }

            if ($ok) {
                DB::table('conflicts')
                    ->where('id', $c->id)
                    ->update([
                        'status'      => Conflicts::STATUS_ACKED,
                        'resolved_at' => now(),
                        'updated_at'  => now(),
                    ]);

                // common payload for the audit event
                $payload = [
                    'conflict_id' => $c->id,
                    'user_id'     => null,      // system
                    'event'       => 'RESOLVED',
                    'order_key'   => $orderKey,
                    'created_at'  => now(),
                ];

                if ($c->lab_reading_id !== null) {
                    AckEventLab::create($payload);
                } else {
                    AckEvent::create($payload);
                }
            }
        }
    }

    /**
     * Auto-resolve conflicts when all involved therapies are effectively off
     * according to pump / therapy_readings.
    */
    public function autoResolveFromPumps(): void
    {
        // 1) Look at the last N minutes of therapy readings
        $since = now()->subMinutes(30);

        // Latest row per therapy (no patient_id filter, because the column does not exist)
        $rows = DB::table('therapy_readings')
            ->select(
                'therapy',
                'rate',
                DB::raw('ROW_NUMBER() OVER (PARTITION BY therapy ORDER BY measured_at DESC) as rn')
            )
            ->where('measured_at', '>=', $since)
            ->orderBy('therapy')
            ->orderByDesc('measured_at')
            ->get()
            ->where('rn', 1); // keep only latest per therapy

        // Build current pump state: therapy => latest rate
        $pumpState = [];
        foreach ($rows as $row) {
            $pumpState[$row->therapy] = (float) $row->rate;
        }

        // If we have no recent pump data at all, nothing to do
        if (empty($pumpState)) {
            return;
        }

        // 2) Fetch open conflicts that might be pump-related
        //    - status = NULL or 0 means "still active"
        //    - limit to last 24h to avoid hammering ancient conflicts
        $openConflicts = DB::table('conflicts')
            ->whereIn('status', [Conflicts::STATUS_ACTIVE, Conflicts::STATUS_ACKED])
            ->where('created_at', '>=', now()->subDay())
            ->get();

        foreach ($openConflicts as $conflict) {
            $orders = json_decode($conflict->orders ?? '[]', true) ?: [];

            if (empty($orders)) {
                continue;
            }

            // 3) Extract therapies involved in this conflict
            $therapies = [];

            foreach ($orders as $o) {
                // Our normalized conflict-building code usually stores 'therapy'
                if (!empty($o['therapy'])) {
                    $therapies[] = $o['therapy'];
                    continue;
                }

                // If only pump name is present, map pump → therapy (using your helper)
                if (!empty($o['pump'])) {
                    $therapies[] = $this->mapPumpToTherapy($o['pump']);
                }
            }

            // No therapies found → nothing for pumps to resolve
            if (empty($therapies)) {
                continue;
            }

            // 4) Decide if the "threat" is gone:
            //    here: all therapies involved now have rate <= 0 (or are missing from pumpState)
            $allOff = true;
            foreach ($therapies as $therapy) {
                $rate = $pumpState[$therapy] ?? 0.0;
                if ($rate > 0) {
                    $allOff = false;
                    break;
                }
            }

            if (!$allOff) {
                continue; // still running somewhere → don't auto-resolve
            }

            $already = str_contains($conflict->resolution ?? '', 'Auto-resolved by pump state');

            if ($already) {
                continue;
            }

            // 5) Mark conflict as resolved by pump state
            $nowStr = now()->toDateTimeString();
            $newResolution = $conflict->resolution
                ? $conflict->resolution . " | Auto-resolved by pump state @ {$nowStr} (all therapies off)"
                : "Auto-resolved by pump state @ {$nowStr} (all therapies off)";

            DB::table('conflicts')
                ->where('id', $conflict->id)
                ->update([
                    'status'     => 1,           // 1 = resolved
                    'resolution' => $newResolution,
                    'updated_at' => now(),
                ]);
        }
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

    protected function latestLab(int $patientId, string $labName): ?float
    {
        $row = DB::table('lab_readings')
            ->where('patient_id', $patientId)
            // case-insensitive match on name ("Potassium" vs "potassium")
            ->whereRaw('LOWER(name) = ?', [strtolower($labName)])
            ->orderByDesc('measured_at')
            ->first();

        return $row ? (float) $row->value : null;
    }
}
