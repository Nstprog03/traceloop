<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Sim\SensorRegistry;
use App\Models\BetchModel;
use Carbon\Carbon;

class SimulateS4 extends Command
{
    protected $signature = 'sim:run-s4 {batch} {--interval=5}';
    protected $description = 'Simulate S4 (polishing) sensors for a specific batch';

    public function handle()
    {
        $batchId = (int) $this->argument('batch');
        $interval = (int) $this->option('interval');
        $sim = app(SensorRegistry::class);

        $batch = BetchModel::find($batchId);

        if (!$batch || $batch->stage !== 'polishing') {
            $this->error("Batch ID $batchId is not eligible for S4 simulation.");
            return;
        }

        while (true) {
            $sim->simulateS4Sensors(Carbon::now(), $batchId);
            sleep($interval);
        }
    }
}
