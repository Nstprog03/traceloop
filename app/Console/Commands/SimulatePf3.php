<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Sim\SensorRegistry;
use App\Models\BetchModel;
use Carbon\Carbon;

class SimulatePf3 extends Command
{
    protected $signature = 'sim:run-pf3 {batch} {--interval=5}';
    protected $description = 'Simulate PF3 (chromatographic-fractionation) sensors for a specific batch';

    public function handle()
    {
        $batchId = (int) $this->argument('batch');
        $interval = (int) $this->option('interval');
        $sim = app(SensorRegistry::class);

        $batch = BetchModel::find($batchId);

        if (!$batch || $batch->stage !== 'chromatographic-fractionation') {
            $this->error("Batch ID $batchId is not eligible for PF3 simulation.");
            return;
        }

        while (true) {
            foreach ($sim->sensors as $sensor) {
                $sensor->tick();
                $dose = $sensor->maybeDose($batchId);
                $value = round($sensor->value(), 3);

                \App\Models\SensorLog::create([
                    'stage_slug'  => 'pf3',
                    'sensor_key'  => $sensor->slug(),
                    'value'       => $value,
                    'recorded_at' => Carbon::now(),
                    'betch_id'    => $batchId
                ]);

                // event(new \App\Events\SensorUpdate($sensor->slug(), $value));
            }

            sleep($interval);
        }
    }
}
