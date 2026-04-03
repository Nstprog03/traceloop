<?php

namespace App\Http\Livewire\Admin;
use Livewire\Component;
use App\Models\DosingSetting;
class DosingSettingsEditor extends Component
{
    public $settings = [];
    protected $rules = [
        'settings.*.threshold_min' => 'required|numeric',
        'settings.*.threshold_max' => 'required|numeric',
        'settings.*.dosing_increment' => 'required|numeric',
    ];
    public function mount()
    {
        $this->settings = DosingSetting::all()->toArray();
    }
    public function save()
    {
        $this->validate();
        foreach ($this->settings as $setting) {
            DosingSetting::updateOrCreate(
                ['sensor_name' => $setting['sensor_name']],
                [
                    'threshold_min' => $setting['threshold_min'],
                    'threshold_max' => $setting['threshold_max'],
                    'dosing_increment' => $setting['dosing_increment'],
                ]
            );
        }
        session()->flash('message', 'Dosing settings updated.');
        $this->emit('refreshDosing');
    }
    public function render()
    {
        return view('livewire.admin.dosing-settings-editor');
    }
}
