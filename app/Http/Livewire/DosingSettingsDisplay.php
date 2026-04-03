<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\SensorSetting;

class DosingSettingsDisplay extends Component
{
    public $settings;

    public function mount()
    {
        $this->loadSettings();
    }

    public function loadSettings()
    {
        $this->settings = SensorSetting::all()->map(function ($item) {
            return [
                'sensor_slug' => $item->sensor_slug,
                'min' => $item->config['min'] ?? null,
                'max' => $item->config['max'] ?? null,
                'deviMag' => $item->config['deviMag'] ?? null,
                'stepPct' => $item->config['stepPct'] ?? null,
                'warnBand' => $item->config['warnBand'] ?? null,
                'doseScale' => $item->config['doseScale'] ?? null,
            ];
        });
    }

    public function render()
    {
        return view('livewire.dosing-settings-display');
    }
}