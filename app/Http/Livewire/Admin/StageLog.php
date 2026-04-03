<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\Stage;
use App\Models\BetchModel;

class StageLog extends Component
{
    public $batches = [];
    public $title = 'Batch Stage Logs';

    public function mount()
    {
        $this->batches = BetchModel::with(['stageLogs' => fn($q) => $q->orderBy('changed_at')])
            ->where('type', 'Qualified')
            ->get();
    }

    public function render()
    {
        
            // dd($batches);

        return view('livewire.admin.stage-log');
    }
}