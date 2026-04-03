<?
namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Intervention;
use Illuminate\Support\Carbon;

class DoseLogTable extends Component
{
    public int $batchId;

    public function render()
    {
        $doses = Intervention::where('stage_slug', 'pf3')
            ->where('betch_id', $this->batchId)
            ->orderBy('timestamp', 'desc')
            ->get();

        return view('livewire.dose-log-table', compact('doses'));
    }
}
