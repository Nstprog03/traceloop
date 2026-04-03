<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;

class RiskScore
{
    /** cache <factor-id, numericRisk> per request */
    private static array $memo = [];

    /**
     * Risk logic:
     * - If icd10_weight differs from 1.0, use it (honor any future real weights).
     * - Else, fall back to 1.0 + priority/10 (priority may be NULL).
     * - Else 1.0 (so layer precedence remains the tiebreaker).
     */
    public static function of(?int $factorId): float
    {
        if (!$factorId) return 0.0; // live orders or unknown id
        if (isset(self::$memo[$factorId])) return self::$memo[$factorId];

        $f = DB::table('factors')
            ->where('id', $factorId)
            ->first();

        if (!$f) return self::$memo[$factorId] = 0.0;

        $rawWeight = isset($f->icd10_weight) ? (float)$f->icd10_weight : 1.0;
        $code      = trim((string)($f->icd10_code ?? ''));
        $priority  = $f->priority; // may be null

        // If a real (non-default) ICD-10 weight is present, trust it
        if (!self::isDefaultWeight($rawWeight) || $code !== '') {
            return self::$memo[$factorId] = max($rawWeight, 0.0);
        }

        // Fallback: derive a simple, monotonic risk from priority
        if ($priority !== null) {
            // Scale: priority 0 -> 1.0, 5 -> 1.5, 10 -> 2.0, etc.
            $derived = 1.0 + max(0, (int)$priority) / 10.0;
            return self::$memo[$factorId] = $derived;
        }

        // Last resort: neutral risk so layer precedence decides
        return self::$memo[$factorId] = 1.0;
    }

    private static function isDefaultWeight(float $w): bool
    {
        // treat 1.00 +/- tiny epsilon as default
        return abs($w - 1.0) < 1e-6;
    }
}
