<?php

namespace App\Http\Livewire;

use App\Models\InventoryForDonor;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\DateFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
class wasteUnitsTable extends LivewireTableComponent
{
    protected $model = InventoryForDonor::class;
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public $tagret_ship_date = '';
    public $shipment_type = '';
    public $ucn = '';
    public $is_shipment_release_done = '';

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('inventory_for_donor.holds', 'desc')
            ->setQueryStringStatus(false);
    }

    public function columns(): array
    {
        return [
            Column::make('Donor Name', 'fetchDonor.first_name')->searchable()->sortable(),
            Column::make('UCN', 'ucn')->view('donor.components.donorinventory_ucn')->searchable()->sortable(),
            Column::make('Unit Status', 'unitStatus')->view('donor.components.donorinventory_status')->searchable()->sortable(),
            Column::make('Reason', 'reason_waste')->searchable()->sortable(),
            Column::make('Moved at', 'waste_move_time')->format(function($value){
                if(!empty($value)){
                    return Carbon::parse($value)->format('m/d/Y H:i');
                }
                else{
                    return '-';
                }
            })->searchable()->sortable(),
            Column::make('Moved by', 'user.first_name')->searchable()->sortable(),
        ];
    }

    public function builder(): Builder
    {
        return InventoryForDonor::query()->with('user')
            ->select('inventory_for_donor.*')
            ->whereNotNull('ucn')
            ->whereHas('fetchDonor')->where('releaseStatus', 'Waste');
    }

    public function updated($name, $value): void
    {
        /* if (strpos($name, 'filters') !== false) {
            $filterName = str_replace('table.filters.', '', $name);
            $this->$filterName = $value;
        } */
        $this->resetPage();
    }

    public function updatedIsShipmentReleaseDone()
    {
        // Handle logic when the is_shipment_release_done filter changes
        $this->resetPage();
    }

    public function filters(): array
    {
        return [
            
        ];
    }
}