<?php

namespace App\Services\TraceLoop;

use Illuminate\Support\Facades\Log;

class Rule 
{
    public int $id;
    public string $label;
    public string $layer;
    public string $conflictGroup;
    public float $riskScore;
    public array $triggers;       // e.g. sensor names or variables this rule watches
    public array $priorityOver = [];
    public array $requiresOk = [];
    public array $mutuallyExclusive = [];
    public array $synergyWith = [];
    protected $conditionCallback; // callable or object representing the trigger condition
    protected $actionCallback;    // callable to perform the action

    public function __construct(array $data) {
        $this->id           = $data['id'];
        $this->label        = $data['label'] ?? ('Rule'.$data['id']);
        $this->layer        = $data['layer'];
        $this->conflictGroup= $data['conflict_group'] ?? 'GLOBAL';
        $this->riskScore    = $data['risk'] ?? $this->computeRisk($data);
        $this->triggers     = $data['trigger_vars'] ?? [];
        $this->priorityOver = $data['priority_over'] ?? [];
        $this->requiresOk   = $data['requires_ok'] ?? [];
        $this->mutuallyExclusive = $data['mutually_exclusive'] ?? [];
        $this->synergyWith  = $data['synergy_with'] ?? [];
        // Store condition and action logic:
        $this->conditionCallback = $this->makeCondition($data['condition']);
        $this->actionCallback    = $this->makeAction($data['actions']);
    }

    protected function computeRisk(array $data): float {
        // Compute risk from harm_severity, time_to_harm, reversibility if provided
        // e.g., Risk = (harm_severity * τ(time_to_harm)) / ω(reversibility_window)
        // using predefined lookup tables [oai_citation:14‡file-kyjtkhc5fqnnlsfns42yuo](file://file-KYjTKHC5fQnnLSfNS42yUo#:~:text=Risk%28L%29%20%3D%20%28harm_severity%20%C3%97%20%CF%84,reversibility_window).
        if (isset($data['harm_severity'], $data['time_to_harm'], $data['reversibility'])) {
            $severity = $data['harm_severity']; 
            $timeFactor = $this->lookupTau($data['time_to_harm']);
            $revFactor  = $this->lookupOmega($data['reversibility']);
            return $severity * $timeFactor / $revFactor;
        }
        // Fallback: use layer or priority field as base if detailed fields not available
        return $data['priority'] ?? 0;
    }

    public function isTriggered(SensorSnapshot $snapshot): bool {
        // Evaluate condition against current sensor data
        if (is_callable($this->conditionCallback)) {
            return ($this->conditionCallback)($snapshot);
        }
        return false;
    }

    public function execute(ActuatorController $actuators): void {
        // Invoke the stored action callback to perform the actual actuation or effect
        if (is_callable($this->actionCallback)) {
            ($this->actionCallback)($actuators);
        }
        // Log the action (this could also be handled by the engine after arbitration)
        Log::info("Executed rule {$this->id} ({$this->label}) on {$this->conflictGroup}");
    }

    // ... (helper methods like makeCondition, makeAction, lookupTau, lookupOmega not shown for brevity)
}
