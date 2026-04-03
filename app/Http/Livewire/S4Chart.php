<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\SensorLog;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class S4Chart extends Component
{
    /* ---------------------------------------------------------- */
    /*  tweak these two lists whenever you add a new tag          */
    /* ---------------------------------------------------------- */
    private array $lineKeys = [
        'ph_s4'          => ['label' => 'pH'                , 'color' => 'rgba(54,162,235,1)'],
        'cond_s4_ms'     => ['label' => 'Conductivity (mS)' , 'color' => 'rgba(75,192,192,1)'],
        'foam_level_pct' => ['label' => 'Foam level (%)'    , 'color' => 'rgba(255,99,132,1)'],
    ];

    private array $barKeys = [
        'dose_peg_ml'   => ['label' => 'PEG bulk dose'  , 'color' => 'rgba(255,206,86,1)',  'bg' => 'rgba(255,206,86,.25)'],
        'dose_capry_ml' => ['label' => 'Caprylate dose' , 'color' => 'rgba(153,102,255,1)', 'bg' => 'rgba(153,102,255,.25)'],
    ];

    /* ---------------------------------------------------------- */
    /*  Public state driven by the buttons in the view            */
    /* ---------------------------------------------------------- */
    public int     $timeframe  = 30;            // minutes
    public ?Carbon $currentEnd = null;          // right-hand edge of window

    /* ---------------------------------------------------------- */
    /*  Blade for this component                                  */
    /* ---------------------------------------------------------- */
    public function render() { return view('livewire.s4-chart'); }

    /* ---------------------------------------------------------- */
    /*  JSON endpoint that the JS fetches                         */
    /* ---------------------------------------------------------- */
    public function getChartPayload(Request $request)
    {
        /* -------- 1. time window + nav handling --------------- */
         $id = request()->query('id');
        $tf  = (int) $request->query('timeframe', $this->timeframe);
        $nav = $request->query('nav');

         $end =                              // always returns a Carbon|null
            $this->currentEnd                             // ← already Carbon when it’s set
            ?? Carbon::make(SensorLog::where('stage_slug', 's4')
                ->where('betch_id', $id)
                ->latest('recorded_at')
                ->value('recorded_at')                    // ← string, so wrap it
        ) ?? now();  
            // dd([$end,now()]);
        if ($nav === 'previous') $end = $end->copy()->subMinutes($tf);
        elseif ($nav === 'next') $end = $end->copy()->addMinutes($tf);

        $this->currentEnd = $end;
        $start            = $end->copy()->subMinutes($tf);

        /* -------- 2. ONE query for *everything* --------------- */
        $laneKeys = array_map(fn ($n) => "dose_pegclr_{$n}_ml", range(1, 21));

        $allKeys = array_merge(
            array_keys($this->lineKeys),
            array_keys($this->barKeys),
            $laneKeys
        );

        $rows = SensorLog::where('stage_slug', 's4')
        ->where('betch_id',$id)
            ->whereBetween('recorded_at', [$start, $end])
            ->whereIn('sensor_key', $allKeys)
            ->orderBy('recorded_at')
            ->get()
            ->groupBy('sensor_key');
        // print_r($rows);
        // die;
        /* -------- 3. build li bbne datasets ---------------------- */
        $datasets = collect();
        foreach ($this->lineKeys as $key => $meta) {
            if (! $rows->has($key)) continue;

            $datasets->push([
                'label'           => $meta['label'],
                'yAxisID'         => 'yMain',
                'borderColor'     => $meta['color'],
                'backgroundColor' => 'rgba(0,0,0,0)',
                'borderWidth'     => 2,
                'data'            => $rows[$key]->map(fn ($r) => [
                    'x' => Carbon::parse($r->recorded_at)->valueOf(),
                    'y' => (float) $r->value,
                ]),
            ]);
        }

        /* -------- 4. build bar datasets ----------------------- */
        foreach ($this->barKeys as $key => $meta) {
            if (! $rows->has($key)) continue;

            $datasets->push([
                'type'            => 'bar',
                'label'           => $meta['label'],
                'yAxisID'         => 'yDose',
                'borderColor'     => $meta['color'],
                'backgroundColor' => $meta['bg'],
                'borderWidth'     => 1,
                'data'            => $rows[$key]->map(fn ($r) => [
                    'x' => Carbon::parse($r->recorded_at)->valueOf(),
                    'y' => (float) $r->value,
                ]),
            ]);
        }

        /* -------- 5. lane pulses → heat-map ------------------- */
        $lanes = [];
        foreach ($laneKeys as $key) {
            if (! $rows->has($key)) continue;
            // extract lane number from key
            preg_match('/dose_pegclr_(\d+)_ml/', $key, $m);
            $lane = (int) ($m[1] ?? 0);
            $lanes[$lane] = $rows[$key]->map(fn ($r) => [
                'x' => Carbon::parse($r->recorded_at)->valueOf(),
                'y' => (float) $r->value,
            ]);
        }

        /* -------- 6. send to client --------------------------- */
        return response()->json([
            'datasets' => $datasets->values(),
            'id' => $id,
            'meta'     => ['lanes' => $lanes],
        ]);
    }
}
