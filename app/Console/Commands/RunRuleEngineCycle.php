<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RuleEngineService;
use App\Services\TherapyEngine;

class RunRuleEngineCycle extends Command
{
    protected $signature = 'ruleengine:cycle';
    protected $description = 'Run arbitration cycle (TraceLoop)';

    public function handle(RuleEngineService $ruleEngine, TherapyEngine $therapy)
    {
        $snapshot = $therapy->getCurrentSnapshot();
        $ruleEngine->runCycle($snapshot);

        $this->info('✅ Arbitration cycle complete.');
    }
}
