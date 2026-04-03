<?php
/*
|--------------------------------------------------------------------------
| Livewire Component: DoseDecision.php
|--------------------------------------------------------------------------
|
| Handles listing merged conflicts, real-time explainability tree, and nurse
| approval flow for TraceLoop dosing decisions.
|
*/

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Conflict;
use Illuminate\Support\Carbon;

class DoseDecision extends Component
{
    /** @var \Illuminate\Support\Collection */
    public $conflicts;

    /** Selected conflict for approval dialog */
    public $selectedConflict = null;

    /** Map of conflict-id => bool for expanded logic trees */
    public $expanded = [];

    public $showApprovalModal = false;

    protected $listeners = ['refreshConflicts' => 'loadConflicts'];

    public function mount(): void
    {
        $this->loadConflicts();
    }

    /** Pull latest conflicts – in production you may stream via Echo */
    public function loadConflicts(): void
    {
        $this->conflicts = Conflict::query()
            ->latest()
            ->limit(25)
            ->get();
    }

    public function toggle($id): void
    {
        $this->expanded[$id] = !($this->expanded[$id] ?? false);
    }

    public function requestApproval($id): void
    {
        $this->selectedConflict = $this->conflicts->firstWhere('id', $id);
        $this->showApprovalModal = true;
    }

    public function approve(): void
    {
        // TODO: persist nurse approver + timestamp
        $this->selectedConflict->approve(auth()->user());
        $this->showApprovalModal = false;
        $this->dispatchBrowserEvent('notify', 'Dose change approved');
    }

    public function render()
    {
        return view('livewire.dose-decision');
    }
}
