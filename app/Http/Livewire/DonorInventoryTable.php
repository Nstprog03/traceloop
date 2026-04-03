<?php

namespace App\Http\Livewire;

use App\Models\InventoryForDonor;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\DateFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
class DonorInventoryTable extends LivewireTableComponent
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
            Column::make('Donor ID', 'fetchDonor.donorID')->searchable()->sortable(),
            Column::make('UCN', 'ucn')->view('donor.components.donorinventory_ucn')->searchable()->sortable(),
            Column::make('Case Number', 'caseNumber')->searchable()->sortable(),
            Column::make('Collection Date', 'collectionDate')->searchable()->sortable(),
            Column::make('Total Volume', 'totalVolumn')->searchable()->sortable(),
            Column::make('Unit Status', 'unitStatus')->view('donor.components.donorinventory_status')->searchable()->sortable(),
            Column::make('Hazardous', 'hazardous')->view('donor.components.hazardous'),
            Column::make('Holds', 'holds')->view('donor.components.holds')->searchable()->sortable(),
            Column::make('Notes', 'notes')->searchable()->sortable(),
            Column::make('Release Status', 'releaseStatus')->view('donor.components.donorinventory_release_status')->searchable()->sortable(),
            Column::make('Shipment#', 'shipment')->searchable()->sortable(),
        ];
    }

    public function builder(): Builder
    {
        return InventoryForDonor::query()
            ->select('inventory_for_donor.*')
            ->whereNotNull('ucn')
            ->whereHas('fetchDonor');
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