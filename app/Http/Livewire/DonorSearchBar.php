<?php
 
namespace App\Http\Livewire;
 
use App\Models\Donor;
use Livewire\Component;
 
class DonorSearchBar extends Component
{
    public $term = "";

    public function render()
    {
        $donors = Donor::where(function($q){
            $q->where('donorID', 'like', '%'. $this->term . '%');
        })
        // ->orWhereHas('screening_visitor', function($q){
        //     return $q->where('visitId', 'like', '%' . $this->term . '%');
        // })
        ->paginate(10);

        return view('fronts.survey.components.donor-search-bar', [
            'donors' => $donors,
        ]);
    }
}