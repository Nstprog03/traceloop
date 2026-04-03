<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\Stage;

class StageDurationEditor extends Component
{
    public $stages = [];

    public function mount()
    {
        $this->stages = Stage::all()->toArray();
    }

    public function save()
    {
        foreach ($this->stages as $stage) {
            Stage::where('id', $stage['id'])->update([
                'duration_hours' => $stage['duration_hours'],
                'duration_minutes' => $stage['duration_minutes'],
            ]);
        }

        session()->flash('message', 'Stage durations updated successfully.');
    }

    public function render()
    {
        return view('livewire.admin.stage-duration-editor');
    }
}
