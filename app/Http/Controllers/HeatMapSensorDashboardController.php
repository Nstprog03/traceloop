<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SensorReading;
use DB;
use Carbon\Carbon;
use App\Models\Conflicts;

class HeatMapSensorDashboardController extends Controller
{
    /**
     * Show the Heat Map Sensor Dashboard
     */
    public function index()
	{
		$latest = SensorReading::select('name', 'value', 'pct_of_ref', 'measured_at')
			->whereIn('id', function ($query) {
				$query->selectRaw('MAX(id)')
					  ->from('sensor_readings')
					  ->groupBy('name');
			})
			->orderBy('name')
			->limit(1)->get();

		$domainMap = collect(config('icu_domains'))
			->flatMap(fn ($channels, $domain) =>
				 collect($channels)->mapWithKeys(fn ($c) => [$c => $domain]))
			->toArray();

		foreach ($latest as $sensor) {
			$history = SensorReading::where('name', $sensor->name)
				->orderBy('measured_at', 'desc')
				->limit(10)
				->pluck('value')
				->reverse()
				->values();

			$sensor->history = $history;
			$series = $history->toArray();
			$idx = count($series) - 1;
			$sev = $this->zScore($series, $idx);
			$sensor->intensity = min($sev / 3, 1);
			if(isset($domainMap[$sensor->name])){
				$sensor->domain = $domainMap[$sensor->name];
			}
		}

		$domainIntensities = collect($latest)
			->groupBy('domain')
			->map(fn ($group) => $group->avg('intensity') ?? 0);

		$insulin = SensorReading::where('name', 'Insulin dose')
			->orderBy('measured_at', 'asc')
			->limit(60)
			->pluck('value');

		$glucose = SensorReading::where('name', 'Glucose')
			->orderBy('measured_at', 'asc')
			->limit(60)
			->pluck('value');

		$conflicts = Conflicts::latest()->limit(50)->get();

		return view('dashboard.heat-map-sensor', compact(
			'latest', 'insulin', 'glucose', 'conflicts', 'domainIntensities'
		));
	}
	
	 public function zScore(array $arr, int $i): float
    {
        $mean = array_sum($arr) / count($arr);
        $variance = 0;
        foreach ($arr as $v) $variance += pow($v - $mean, 2);
        $std = sqrt($variance / count($arr));
        return $std == 0 ? 0 : abs(($arr[$i] - $mean) / $std);
    }
}
