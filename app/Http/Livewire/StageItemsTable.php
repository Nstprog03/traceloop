<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Stage;

class StageItemsTable extends Component
{
    public function render()
    {
        $stages = Stage::all();
        return view('livewire.stage-items-table', compact('stages'));
    }
}
