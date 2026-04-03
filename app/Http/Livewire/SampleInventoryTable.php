<?php

namespace App\Http\Livewire;

use App\Models\SampleInventory;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class SampleInventoryTable extends LivewireTableComponent
{
    protected $model = SampleInventory::class;
    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'screening.inventory.add_back_button';
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];
    public $selectedRows = [];

    // public function updateSelectedRowsStatus()
    // {
    //     // Retrieve the selected row IDs
    //     $selectedRowIds = $this->selectedRows;

    //     // Update the status of selected rows in the database
    //     SampleInventory::whereIn('id', $selectedRowIds)
    //         ->update(['status' => '2']);

    //     // Clear the selected rows array
    //     $this->selectedRows = [];
    // }

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('created_at', 'desc')
            ->setQueryStringStatus(false);

        $this->setThAttributes(function (Column $column) {
            if ($column->isField('id')) {
                return [
                    'class' => 'text-center',
                ];
            }

            return [];
        });

        $this->setTdAttributes(function (Column $column, $row, $columnIndex, $rowIndex) {
            if ($columnIndex == '4') {
                return [
                    'class' => 'text-left',
                ];
            }

            return [];
        });
    }

    /**
     * @return array
     */
    public function columns(): array
    {
        return [
            // Column::make('', 'id')->view('screening.inventory.checkbox'),
            Column::make(__('messages.inventory.Donor'), 'donor.donorId')->searchable()->sortable(),
            Column::make(__('messages.inventory.phlebotomy_screenings'), 'phlebotomy_screenings.visitId')->searchable()->sortable(),
            Column::make(__('messages.inventory.sample_type'), 'status')->view('screening.inventory.sample_type')->searchable()->sortable(),
            Column::make(__('messages.inventory.collected_volume'), 'collected_volume')->searchable()->sortable(),
            Column::make(__('messages.inventory.actual_volume'), 'actual_volume')->searchable()->sortable(),
            Column::make(__('messages.inventory.status'), 'status')->view('screening.inventory.status')->searchable()->sortable(),
        ];
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        return SampleInventory::with('donor.sample_inventory', 'phlebotomy_screenings.sample_inventories')->select('sample_inventories.*');
    }
}
