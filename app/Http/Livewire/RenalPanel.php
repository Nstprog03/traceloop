<?php

namespace App\Http\Livewire;

use Livewire\Component;

class RenalPanel extends Component
{
    public $patient;

    public function mount($patient)
    {
        $this->patient = $patient;
    }

    public function render()
    {
        return view('livewire.renal-panel');
    }
}
