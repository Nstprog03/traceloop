<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Intervention;
use Carbon\Carbon;

class SensorGraph extends Component
{
    // public $sensorData = [];
    // public $timestamps = [];
    // public $dosages = [];

    // public $acceptableMin = 30;
    // public $acceptableMax = 70;

    // protected $listeners = ['sensorReadingUpdated'];

    // public function mount()
    // {
    //     $interventions = Intervention::orderBy('timestamp', 'asc')->take(100)->get();

    //     foreach ($interventions as $intervention) {
    //         $this->sensorData[] = $intervention->dosage;
    //         $this->timestamps[] = Carbon::parse($intervention->timestamp)->toIso8601String();
    //         $this->dosages[] = $intervention->dosage;
    //     }

    //     $this->dispatchBrowserEvent('update-chart', [
    //         'sensorData' => $this->sensorData,
    //         'timestamps' => $this->timestamps,
    //         'interventions' => $interventions->map(function ($item) {
    //             return [
    //                 'timestamp' => Carbon::parse($item->timestamp)->toIso8601String(),
    //                 'dosage' => $item->dosage,
    //             ];
    //         }),
    //         'acceptableMin' => $this->acceptableMin,
    //         'acceptableMax' => $this->acceptableMax,
    //     ]);
    // }

    // public function sensorReadingUpdated($reading)
    // {
    //     dd($reading);
    //     $this->sensorData[] = $reading['value'];
    //     $this->timestamps[] = $reading['timestamp'];
    //     $this->dosages[] = $reading['dosage'] ?? null;

    //     if (count($this->sensorData) > 100) {
    //         array_shift($this->sensorData);
    //         array_shift($this->timestamps);
    //         array_shift($this->dosages);
    //     }

    //     $this->dispatchBrowserEvent('update-chart', [
    //         'sensorData' => $this->sensorData,
    //         'timestamps' => $this->timestamps,
    //         'interventions' => collect($this->timestamps)->map(function ($timestamp, $i) {
    //             return [
    //                 'timestamp' => $timestamp,
    //                 'dosage' => $this->dosages[$i] ?? null,
    //             ];
    //         }),
    //         'acceptableMin' => $this->acceptableMin,
    //         'acceptableMax' => $this->acceptableMax,
    //     ]);
    // }

    public function render()
    {
        $interventions = Intervention::orderBy('timestamp', 'asc')->take(100)->get();

        $sensorData = $interventions->map(function ($item) {
            return [
                'x' => \Carbon\Carbon::parse($item->timestamp)->toIso8601String(),
                'y' => $item->dosage
            ];
        });

        return view('livewire.sensor-graph', [
            'chartDataJson' => $sensorData->toJson()
        ]);
    }

    // public function render()
    // {
    //     return view('livewire.sensor-graph');
    // }
}
