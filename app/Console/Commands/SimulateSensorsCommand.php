<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Sim\SensorRegistry;
use Illuminate\Support\Facades\Cache;

class SimulateSensorsCommand extends Command
{
    protected $signature = 'sim:run 
                            {--stop : Stop the simulation}
                            {--interval=3 : Seconds between ticks}';
    
    protected $description = 'Run the sensor simulation';

    public function handle()
    {
        if ($this->option('stop')) {
            Cache::forget('simulation_running');
            $this->info('Simulation stopped.');
            return;
        }

        $interval = (int)$this->option('interval');
        $registry = new SensorRegistry();

        Cache::forever('simulation_running', true);
        $this->info("Simulation started (tick every {$interval}s). Press Ctrl+C to stop.");

        while (Cache::get('simulation_running')) {
            $start = microtime(true);
            
            $registry->tickAll();
            $this->info('Tick completed at '.now()->toDateTimeString());
            
            $elapsed = microtime(true) - $start;
            $sleep = max(0, $interval - $elapsed);
            sleep($sleep);
        }
    }
}