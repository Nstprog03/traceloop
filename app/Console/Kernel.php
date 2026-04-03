<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Services\ConflictFinder;
use App\Services\ConflictResolver;
use Illuminate\Support\Facades\DB;

class Kernel extends ConsoleKernel
{
     /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        Commands\UpdateSampleStatusAfter6MonthsCommand::class,
        Commands\SimulatePF3::class,
        Commands\SimulateSensorsCommand::class,
        Commands\GenerateTherapyReadings::class,
		Commands\PruneOldRecordsSimple::class,
        Commands\ValidateIcd10Weights::class,
        Commands\ImportIcd10Weights::class,
        Commands\GenerateIcd10Weights::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        //$schedule->command('bloodbank:update_sample_status_after_6months_3years')->dailyAt('00:00');
        //$schedule->command('batch:advance-stage')->everyMinute();
        //$schedule->command('therapy:generate')->everyMinute();
		//$schedule->call(fn() => app(RuleEngineService::class)->runCycle(app(TherapyEngine::class)->getCurrentSnapshot()))
          //->everyMinute();
	    //$schedule->command('ruleengine:cycle')->everyMinute();
        $schedule->command(
            'prune:simple --independent --table=sensor_readings --column=measured_at ' .
            '--child=therapy_readings --child=conflicts ' .
            '--child-date=therapy_readings:measured_at --child-date=conflicts:created_at ' .
            '--hours=15 --batch=10000'
        )
        ->dailyAt('00:00')                 // <-- FIX: daily/dailyAt, not everyDay
        ->evenInMaintenanceMode()
        ->withoutOverlapping(10);
        // ->onOneServer();                // enable if you have multiple app servers

        $schedule->command('pump:ingest')
            ->everyMinute()
            ->withoutOverlapping();

        $schedule->command('labs:tick --patientId=6 --burst=5')
            ->everyMinute()
            ->withoutOverlapping();

        $schedule->call(function () {
            app(\App\Services\ConflictResolver::class)->runAllAutoResolves();
        })
        ->name('conflict-resolver:auto-resolve')
        ->everyTwoMinutes()
        ->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
