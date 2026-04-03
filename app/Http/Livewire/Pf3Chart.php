<?php
namespace App\Http\Livewire;
use Livewire\Component;
use App\Models\SensorLog;
use App\Models\Intervention;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
class Pf3Chart extends Component
{
/** JSON blob consumed by the Blade view */

   public string $chartPayload;
   public int $timeframe = 30;
   public ?Carbon $currentStart = null;

    public function updatedTimeframe()
    {
        $this->mount(); // reload chart data
    }
    public function previous()
    {
        $this->currentStart = $this->currentStart?->subMinutes($this->timeframe) ?? now()->subMinutes($this->timeframe * 2);
        // $this->mount();
    }

    public function next()
    {
        $this->currentStart = $this->currentStart?->addMinutes($this->timeframe);
        // $this->mount();
    }
   public function mount(): void
   {
        $datasets =  $this->generateChartData($this->timeframe);
        // print_r($datasets);
        /* ---------------------------------------------------------
        * 3)  PACKAGE → JSON
        * --------------------------------------------------------- */
        $this->chartPayload = json_encode([
            'datasets' => $datasets,
        ]);
   }
   public function render()
   {
       return view('livewire.pf3-chart');
   }
   public function getChartPayload(Request $request)
    {
        $timeframe = $request->query('timeframe', 30);
        $nav = $request->query('nav');
        if($nav){
            if($nav == 'previous'){
                $this->previous();
            }else{
                $this->next();
            }
        }
        $this->timeframe = $timeframe;
        return response()->json(['datasets' => $this->generateChartData($timeframe)]);
    }
    public  function generateChartData($timeframe) {

        //    $start = now()->subDays(7);
    // $start = now()->subMinutes(30);
        $id = request()->query('id');
        // $end = $this->currentStart ?? now();
        $end =                              // always returns a Carbon|null
            $this->currentStart                             // ← already Carbon when it’s set
            ?? Carbon::make(SensorLog::where('stage_slug', 'pf3')
                ->where('betch_id', $id)
                ->latest('recorded_at')
                ->value('recorded_at')                    // ← string, so wrap it
        ) ?? now();  
            // dd([$end,now()]);
        $start = $end->copy()->subMinutes($timeframe);
        // print_r([$end,$start]);
    /* ---------------------------------------------------------
        * 1)  SENSOR TRACES (same five keys you already chart)
        * --------------------------------------------------------- */
       $logs = SensorLog::where('stage_slug', 'pf3')
            ->where('betch_id',$id)
           ->whereIn('sensor_key', ['alb_purity', 'igg_loss',
                                    'precip_percent', 'pH_pf3', 'tmp_pf3'])
           ->whereBetween('recorded_at', [$start, $end])
           ->orderBy('recorded_at')
           ->get()
           ->groupBy('sensor_key');
           
        // fixed colour map you already use
       $col = [
           'alb_purity'      => 'rgba(75, 192, 192, 1)',
           'igg_loss'        => 'rgba(255, 99, 132, 1)',
           'precip_percent'  => 'rgba(255, 159, 64, 1)',
           'pH_pf3'          => 'rgba(153, 102, 255, 1)',
           'tmp_pf3'         => 'rgba(54, 162, 235, 1)',
       ];
       $datasets = $logs->map(function ($pts, $key) use ($col) {
           return [
                'label'           => $key,
                'data' => $pts->filter(function ($row) use ($key) {
                    // Filter out tmp_pf3 values > 60
                    return !($key === 'tmp_pf3' && $row->value > 60);
                })
                ->map(fn($row) => [
                    'x' => Carbon::parse($row->recorded_at)->getTimestampMs(),
                    'y' => (float) $row->value
                ]),
                'yAxisID' => $key === 'pH_pf3' ? 'yFine' : 'yMain',
               'borderColor'     => $col[$key] ?? 'rgba(100,100,100,1)',
               'backgroundColor' => 'rgba(0,0,0,0)',
               'borderWidth'     => 2,
               'tension'         => 0.3,
           ];
       })->values();
        // dd($datasets);

        /* ---------------------------------------------------------
        * 2)  DOSAGE EVENTS (bars on a second Y-axis)
        * --------------------------------------------------------- */
       $doses = Intervention::where('stage_slug', 'pf3')->where('betch_id',$id)->whereBetween('timestamp', [$start, $end])
           ->orderBy('timestamp')
           ->get()
           ->map(fn($row) => [
                 'x' => Carbon::parse($row->timestamp)->getTimestampMs(),
                 'y' => $row->dosage          // mL or % — whatever you store
           ]);
           //    dd($doses);
           //    $datasets->push([
        //        'type'            => 'bar',
        //        'label'           => 'Dosage (mL)',
        //        'data'            => $doses,
        //        'borderColor'     => 'rgba(255, 206, 86, 1)',
        //        'backgroundColor' => 'rgba(255, 206, 86, 0.35)',
        //        'borderWidth'     => 1,
        //        'yAxisID'         => 'yDose',
        //    ]);
        $datasets->push([
            'type'            => 'line',
            'label'           => 'Dosage (mL)',
            'data'            => $doses,
            'borderColor'     => 'rgba(255, 206, 86, 1)',
            'backgroundColor' => 'rgba(255, 206, 86, 0.2)',
            'borderWidth'     => 2,
            'tension'         => 0.3,
            'fill'            => false,
            'yAxisID'         => 'yDose',
        ]);

        return  $datasets;
        
    }
}