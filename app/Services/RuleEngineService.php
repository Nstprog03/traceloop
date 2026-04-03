<?php

namespace App\Services;

use App\Models\Factor;
use App\Models\RuleDecision;
use Carbon\Carbon;

class RuleEngineService
{
    public function runCycle(array $snapshot): void
    {
        $factors = Factor::all();

        foreach ($factors as $factor) {
            if ($this->shouldTrigger($factor, $snapshot)) {
                RuleDecision::create([
                    'timestamp' => Carbon::now(),
                    'group'     => $factor->layer,
                    'winner'    => $this->resolveWinner($factor),
                    'losers'    => json_encode([]),
                    'risk'      => json_encode([
                        'priority' => $factor->priority,
                        'risk_score' => $factor->risk_score ?? 0,
                    ]),
                    'edge'      => $factor->rationale,
                ]);
            }
        }
    }

    private function shouldTrigger(Factor $factor, array $snapshot): bool
    {
        return strtolower($factor->condition) === 'always';
    }

    private function resolveWinner(Factor $factor): string
    {
        $a = $factor->actions ?? [];
        return $a['derive'] ?? $a['actuator'] ?? $a['monitor'] ?? 'unknown';
    }
}
