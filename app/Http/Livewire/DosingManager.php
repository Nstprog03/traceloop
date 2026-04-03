<?php

namespace App\Http\Livewire;
use Livewire\Component;
use App\Models\DosingSetting;
class DosingManager extends Component
{
    public $settings;
    public $sensorValues = []; // Simulated sensor data (could be real-time)
    protected $listeners = ['refreshDosing' => '$refresh'];
    public function mount()
    {
        $this->settings = DosingSetting::all();
        $this->simulateSensorValues();
    }
    public function simulateSensorValues()
    {
        foreach ($this->settings as $setting) {
            $this->sensorValues[$setting->sensor_name] = $setting->threshold_min + rand(-10, 10) * 0.1;
        }
    }
    public function adjustDosing($sensorName)
    {
        $setting = $this->settings->where('sensor_name', $sensorName)->first();
        $value = $this->sensorValues[$sensorName];
        if ($value < $setting->threshold_min) {
            return "Increase dosing by {$setting->dosing_increment} units.";
        } elseif ($value > $setting->threshold_max) {
            return "Decrease dosing by {$setting->dosing_increment} units.";
        } else {
            return "Dosing optimal—no adjustment required.";
        }
    }
    public function render()
    {
        $this->simulateSensorValues();
        return view('livewire.dosing-manager');
    }
}
