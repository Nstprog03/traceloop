<?php

namespace App\Http\Livewire;

use Livewire\Component;

class DonorList extends Component
{
    public $search_type = "";
    public function render()
    {
        return view('donor.components.list');
    }
}
