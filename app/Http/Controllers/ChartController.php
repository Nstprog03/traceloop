<?php

namespace App\Http\Controllers;

use App\Models\SensorLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ChartController extends Controller
{
    protected array $sensorLabels = [
        'qcmd_df_hz' => 'QCMD Frequency (Hz)',
        'endotoxin_eu' => 'Endotoxin (EU)',
        'orp_mv' => 'ORP (mV)',
        'cv_fold' => 'Mixing CV (fold)',
        'agg_dose_l' => 'Aggregate Dose (L)',
        'hold_time_min' => 'Hold-time (min)',
    ];

    protected array $sensorColors = [
        'qcmd_df_hz' => 'rgba(75, 192, 192, 1)',
        'endotoxin_eu' => 'rgba(255, 99, 132, 1)',
        'orp_mv' => 'rgba(54, 162, 235, 1)',
        'cv_fold' => 'rgba(255, 87, 34, 1)',
        'agg_dose_l' => 'rgba(255, 152, 0, 1)',
        'hold_time_min' => 'rgba(121, 85, 72, 1)',
    ];

    protected array $mainKeys = [
        'qcmd_df_hz', 'endotoxin_eu', 'orp_mv',
        'cv_fold', 'agg_dose_l', 'hold_time_min'
    ];

    public function getChartPayload()
    {
        $tf = (int) request('timeframe', 30);
        $id = request('id');
        $nav = request('nav');
        $cacheKey = 'chart_payload_' . md5(serialize([$tf, $nav, now()->format('Y-m-d H:i')]));

        return Cache::remember($cacheKey, now()->addMinutes(5), function () use ($tf, $nav) {
            $id = request('id');
            $end = now();
            $end = Carbon::make(SensorLog::where('stage_slug', 's3')
            ->where('betch_id', $id)
            ->latest('recorded_at')
            ->value('recorded_at')) ?? now();
            if ($nav === 'previous') $end->subMinutes($tf);
            elseif ($nav === 'next') $end->addMinutes($tf);
            $start = clone $end;
            $start->subMinutes($tf);
            // dd([$end,$start]);

            // Get all data in a single query
            $allLogs = SensorLog::where('stage_slug', 's3')
                ->where(function ($query) {
                    $query->whereIn('sensor_key', $this->mainKeys)
                          ->orWhere('sensor_key', 'like', 'dose_virclr_%_ml');
                })->where('betch_id',$id)
                ->whereBetween('recorded_at', [$start, $end])
                ->orderBy('recorded_at')
                ->get(['sensor_key', 'value', 'recorded_at']);

            // Process main datasets
            $mainLogs = $allLogs->whereIn('sensor_key', $this->mainKeys)
                ->groupBy('sensor_key');

            $datasets = $mainLogs->map(function ($g, $k) {
                return [
                    'label' => $this->sensorLabels[$k],
                    'yAxisID' => match ($k) {
                        'cv_fold' => 'yCV',
                        'agg_dose_l' => 'yAggDose',
                        'hold_time_min' => 'yHold',
                        default => 'yMain',
                    },
                    'borderColor' => $this->sensorColors[$k],
                    'data' => $g->map(function ($r) {
                        return [
                            'x' => Carbon::parse($r->recorded_at)->valueOf(),
                            'y' => (float)$r->value
                        ];
                    }),
                    'borderWidth' => 2
                ];
            })->values();

            // Process lane data
            $lanes = [];
            $laneLogs = $allLogs->filter(function ($item) {
                return str_starts_with($item->sensor_key, 'dose_virclr_');
            })->groupBy('sensor_key');

            foreach ($laneLogs as $key => $points) {
                $laneNumber = (int)str_replace(['dose_virclr_', '_ml'], '', $key);
                $lanes[$laneNumber] = $points->map(function ($r) {
                    return [
                        'x' => Carbon::parse($r->recorded_at)->valueOf(),
                        'y' => (float)$r->value
                    ];
                });
            }

            return response()->json([
                'id' => $id,
                'datasets' => $datasets,
                'meta' => ['lanes' => $lanes]
            ]);
        });
    }
}