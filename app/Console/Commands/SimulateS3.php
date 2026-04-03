<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Sim\SensorRegistry;
use App\Models\BetchModel;
use Carbon\Carbon;

class SimulateS3 extends Command
{
    protected $signature = 'sim:run-s3 {batch} {--interval=5}';
    protected $description = 'Simulate S3 (viral-inactivation) sensors for a specific batch';

    public function handle()
    {
        $batchId = (int) $this->argument('batch');
        $interval = (int) $this->option('interval');
        $sim = app(SensorRegistry::class);

        $batch = BetchModel::find($batchId);

        if (!$batch || $batch->stage !== 'viral-inactivation') {
            $this->error("Batch ID $batchId is not eligible for S3 simulation.");
            return;
        }

        while (true) {
            $sim->simulateS3Sensors(Carbon::now(), $batchId);
            sleep($interval);
        }
    }
}
