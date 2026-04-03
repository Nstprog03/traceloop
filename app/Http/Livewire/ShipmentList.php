<?php

namespace App\Http\Livewire;

use Livewire\Component;

class ShipmentList extends Component
{
    public $search_type = "";
    public function render()
    {
        return view('shipment.components.list');
    }
}
