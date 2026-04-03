<?php
namespace App\Services\TraceLoop;

use Illuminate\Support\Collection;

class ArbitrationEngine 
{
    /** @var Collection|Rule[] */
    protected $rules;
    protected $conflictGroups; 
    protected $activeRules; // track currently running rules per group (if persistent actions)

    public function __construct(Collection $rules) {
        $this->rules = $rules;
        $this->conflictGroups = $rules->groupBy(fn($r) => $r->conflictGroup);
        $this->activeRules = collect();  // e.g., ['IV_PUMP_1' => $ruleIdCurrentlyRunning, ...]
        // Additional initialization: build graph indices for relations...
    }

    public function runCycle(SensorSnapshot $snapshot, ActuatorController $actuator) {
        $now = time();
        $enabled = $this->rules->filter(fn(Rule $r) => $r->isTriggered($snapshot));
        $groups = $enabled->groupBy(fn(Rule $r) => $r->conflictGroup);

        foreach ($groups as $group => $ruleGroup) {
            // Step 2: remove mutual exclusions if any active
            if ($this->activeRules->has($group)) {
                $runningId = $this->activeRules->get($group);
                $ruleGroup = $ruleGroup->reject(function(Rule $r) use ($runningId, $group) {
                    return in_array($runningId, $r->mutuallyExclusive) 
                        || in_array($r->id, $this->getRuleById($runningId)->mutuallyExclusive);
                });
            }
            // Step 3: remove unsatisfied requires_ok
            $ruleGroup = $ruleGroup->reject(function(Rule $r) use ($enabled) {
                foreach ($r->requiresOk as $requiredId) {
                    // If a rule that this one requires to be OK is currently triggered (in enabled list), gate off $r
                    if ($enabled->contains(fn($other) => $other->id === $requiredId)) {
                        return true; // skip this rule
                    }
                }
                return false;
            });
            if ($ruleGroup->isEmpty()) {
                continue; // no rule left for this group
            }
            // Step 4: sort by Risk (desc), then topo (asc), then timestamp (asc)
            $ruleGroup = $ruleGroup->sort(function(Rule $a, Rule $b) use ($now) {
                if ($a->riskScore !== $b->riskScore) {
                    return $b->riskScore <=> $a->riskScore; // higher first
                }
                // If risk equal, use topo order if available (could be precomputed rank)
                // Assume we have a topoRank map for rules:
                $topoRankA = $a->topoRank ?? 0;
                $topoRankB = $b->topoRank ?? 0;
                if ($topoRankA !== $topoRankB) {
                    return $topoRankA <=> $topoRankB; // lower topo rank first (meaning higher priority in DAG)
                }
                // If still equal, older (earlier enabled) first. Could track lastEnabledTime for each rule.
                $tA = $a->lastEnabledTime ?? $now;
                $tB = $b->lastEnabledTime ?? $now;
                return $tA <=> $tB;
            });
            /** @var Rule $winner */
            $winner = $ruleGroup->first();
            // Step 5: execute the winner
            $winner->execute($actuator);
            $this->activeRules->put($group, $winner->id);
            // Step 6: check synergy
            foreach ($winner->synergyWith as $partnerId) {
                /** @var Rule $partner */
                $partner = $ruleGroup->first(fn(Rule $r) => $r->id === $partnerId);
                if ($partner && $partner !== $winner) {
                    // Co-schedule partner if it was also enabled and not yet executed
                    $partner->execute($actuator);
                    // (We might mark the partner as executed too; and log accordingly)
                }
            }
            // Step 7: log the outcome
            $losers = $ruleGroup->skip(1)->map->label->all();
            $this->logDecision($now, $group, $winner, $losers);
        }
    }

    protected function getRuleById($id): ?Rule {
        return $this->rules->first(fn($r) => $r->id === $id);
    }

    protected function logDecision($timestamp, $group, Rule $winner, array $losers) {
        $entry = [
            'timestamp' => $timestamp,
            'group' => $group,
            'winner' => $winner->label,
            'losers' => $losers,
            'risk'   => [$winner->label => $winner->riskScore] + 
                        collect($losers)->mapWithKeys(function($label) {
                            $rule = $this->rules->first(fn($r) => $r->label === $label);
                            return [$label => $rule->riskScore];
                        })->all(),
            'edge' => $this->determineEdgeReason($winner, $losers)
        ];
        // e.g., write $entry as JSON to file or DB...
    }

    protected function determineEdgeReason(Rule $winner, array $loserLabels): string {
        // Determine if priority_over or mutual_exclusion or requires_ok caused the losers to drop.
        // (For simplicity, just return 'priority_over' if any loser is directly linked from winner)
        foreach ($loserLabels as $label) {
            $loser = $this->rules->first(fn($r) => $r->label === $label);
            if ($loser && in_array($loser->id, $winner->priorityOver)) {
                return 'priority_over';
            }
            if ($loser && in_array($loser->id, $winner->mutuallyExclusive)) {
                return 'mutually_exclusive';
            }
        }
        return 'n/a';
    }
}