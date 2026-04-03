<?php

class RuleDecisionEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $decision;

    public function __construct($decision)
    {
        $this->decision = $decision;
    }

    public function broadcastOn()
    {
        return ['rule-decisions'];
    }
}
