<?php

namespace App\Providers;

use App\Http\Livewire\ShipmentTable;
use App\Http\Livewire\IcuDashboardHiten;
use App\Models\SensorLog;
use App\Models\Intervention;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Mariuzzo\LaravelJsLocalization\Commands\LangJsCommand;
use Mariuzzo\LaravelJsLocalization\Generators\LangJsGenerator;
use App\Services\PF3Controller;
use App\Events\SensorUpdate;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Cache;
use App\Models\DosingSetting;
use Carbon\Carbon;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */

     public array $sensors = [];
    public function register()
    {
        // Bind the Laravel JS Localization command into the app IOC.
        $this->app->singleton('localization.js', function ($app) {
            $app = $this->app;
            $laravelMajorVersion = (int) $app::VERSION;

            $files = $app['files'];

            if ($laravelMajorVersion === 4) {
                $langs = $app['path.base'].'/app/lang';
            } elseif ($laravelMajorVersion >= 5 && $laravelMajorVersion < 9) {
                $langs = $app['path.base'].'/resources/lang';
            } elseif ($laravelMajorVersion >= 9) {
                $langs = app()->langPath();
            }
            $messages = $app['config']->get('localization-js.messages');
            $generator = new LangJsGenerator($files, $langs, $messages);

            return new LangJsCommand($generator);
        });
        config(['smartstop.mode' => env('SMARTSTOP_MODE', false)]);
        $this->app->singleton(PF3Controller::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $def = fn(string $name, float|int $base, array $thr, float|int $mag, int $minSec, int $maxSec) => [
           'name'            => $name,
           'base'            => $base,
           'threshold'       => ['min' => $thr[0], 'max' => $thr[1]],
           'deviationMagnitude' => $mag,
           'isDeviating'     => false,
           'nextDeviation'   => now()->addSeconds(rand($minSec, $maxSec)),
           'deviationEnd'    => null,
           'value'           => $base,
       ];
       $this->sensors = [
           // 1 · Plasma thawing
           $def('Temperature (Cryo Chamber)',      4,   [2, 6],    3,    30,  90),
           $def('Agitation Speed',                 90,   [60,120],  40,   30,  60),
           // 2 · Centrifugation
           $def('Centrifuge RPM',                 4000, [3000,5000],1200, 30,  60),
           $def('Vibration Sensor',               0.5,  [0,2],      3,   20,  40),
           // 3 · Filtration
           $def('Pressure Differential',          1.2,  [0,2],      1.8, 20,  40),
           $def('Flow Rate (Filter)',             350,  [100,500],  250, 20,  45),
           // 4 · Ethanol fractionation
           $def('Ethanol Concentration',          10,   [9.5,10.5], 1.5, 15,  60),
           $def('Temperature (Ethanol)',          1,    [-5,5],     5,   30,  90),
           // 5 · Precipitation & separation
           $def('Optical Turbidity',              3,    [0,10],     40,  20,  40),
           $def('Settling Rate',                  100,  [85,115],   30,  60, 120),
           // 6 · Chromatography
           $def('UV Absorbance (280nm)',          1.0,  [0.95,1.05],0.15, 5,   20),
           $def('Conductivity',                   10,   [9.5,10.5], 1,   10,  30),
           // 7 · Viral inactivation
           $def('Chemical Dosing Accuracy',       100,  [98,102],   5,   30,  60),
           $def('pH Level',                       7.0,  [6.5,7.5],  1,   20,  40),
           // 8 · Dia/Ultrafiltration
           $def('TMP Pressure',                   2,    [1,3],      2,   15,  45),
           $def('Flow Rate (UF)',                 100,  [90,110],   20,  30,  60),
           // 9 · Final sterile filtration / fill‑finish
           $def('Sterile Filter Pressure',        1,    [0,2],      2,   10,  30),
           $def('Particulate Count',              2,    [0,10],     40,  10,  20),
       ];
        Livewire::component('shipment-table', ShipmentTable::class);
		Livewire::component('icu-dashboard-hiten', IcuDashboardHiten::class);
        Paginator::useBootstrap();
        // $this->app->singleton(PF3Controller::class);

        // Event::listen(SensorUpdate::class, function (SensorUpdate $event) {
        //     $vec = Cache::get('current_vec', collect());
        //     $vec->put($event->slug, $event->value);
        //     Cache::put('current_vec', $vec);

        //     if (now()->diffInSeconds(Cache::get('pf3_eval_ts', 0)) >= 5) {
        //         app(PF3Controller::class)->tick($vec);
        //         Cache::put('pf3_eval_ts', now());
        //     }
        //     SensorLog::create([
        //         'stage_slug'   => 'pf3',
        //         'sensor_key'   => $event->slug,
        //         'value'        => $event->value,
        //         'recorded_at'  => now(),
        //     ]);

        //     $this->simulateSensors();
        // });
        $sim = new \App\Sim\SensorRegistry();

        Event::listen(SensorUpdate::class, function () use ($sim) {
            if (now()->diffInSeconds(Cache::get('sim_pf3_ts', now()->subSeconds(4))) < 3) {
                return;
            }
            Cache::put('sim_pf3_ts', now());
            $sim->tickAll();
        });
    }

    
    public function simulateSensors(): void
   {
       foreach ($this->sensors as &$sensor) {
           /* ---------- 2·A  Determine state change ---------- */
           if (!$sensor['isDeviating'] && now()->greaterThanOrEqualTo($sensor['nextDeviation'])) {
               // Enter deviation
               $sensor['isDeviating']  = true;
               $sensor['deviationEnd'] = now()->addSeconds(rand(15, 90));
               $dir                     = rand(0, 1) ? 1 : -1;
               $sensor['value']         = $sensor['base'] + $dir * $sensor['deviationMagnitude'];
           } elseif ($sensor['isDeviating'] && now()->greaterThanOrEqualTo($sensor['deviationEnd'])) {
               // End deviation – reset to normal
               $sensor['isDeviating']  = false;
               $sensor['nextDeviation']= now()->addSeconds(rand(60, 180));
               $sensor['value']        = $sensor['base'];
           } else {
               // Minor noise around base / deviation value
               $sensor['value'] += rand(-5, 5) * 0.1;
               $sensor['value']  = max(min($sensor['value'], $sensor['threshold']['max']), $sensor['threshold']['min']);
           }
           /* ---------- 2·B  Optional: adaptive increment tracking ---------- */
           /*
           DosingSetting::updateOrCreate(
               ['sensor_name' => $sensor['name']],
               [
                   'threshold_min'   => $sensor['threshold']['min'],
                   'threshold_max'   => $sensor['threshold']['max'],
                   'is_deviating'    => $sensor['isDeviating'],
                   'dosing_increment'=> $sensor['isDeviating']
                       ? $this->calculateIncrement($sensor['name'], true)
                       : $this->calculateIncrement($sensor['name'], false),
               ]
           );
           */
           /* ---------- 2·C  Log a REAL dose event ---------- */
           if ($sensor['isDeviating']) {
               $dose = $this->calculateIncrement($sensor['name'], true);   // mL actually added
            //    Intervention::updateOrCreate(
            //        [
            //            'timestamp'  => Carbon::now()->floorSecond(),
            //            'stage_slug' => $this->inferStage($sensor['name']),
            //        ],
            //        ['dosage' => $dose]
            //    );
           }
       }
   }
   protected function calculateIncrement(string $sensorName, bool $isDeviating): float
   {
       $setting = DosingSetting::where('sensor_name', $sensorName)->first();
       if (!$setting) return 1.0;
       return $isDeviating
           ? $setting->dosing_increment + 0.5       // escalate
           : max(0.5, $setting->dosing_increment - 0.2); // de‑escalate but not below 0.5
   }
   /**
    * Map sensor name → stage slug so charts can filter on stage.
    */
   protected function inferStage(string $sensor): string
   {
       return match (true) {
           str_contains($sensor, 'Ethanol')        => 'pf3',  // ethanol fractionation
           str_contains($sensor, 'Centrifuge')     => 'pf2',  // centrifugation
           str_contains($sensor, 'Chromatography') => 'pf4',
           default                                 => 'misc',
       };
   }
}
