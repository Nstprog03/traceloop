<?php

namespace App\Http\Livewire;

use App\Models\ConsumableItems;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class ConsumableItemsTable extends LivewireTableComponent {
    protected $model = ConsumableItems::class;
    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'consumable_items_inventory.components.add_button';
    public $listeners = ['refresh' => '$refresh', 'resetPage'];

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('in_use', 'desc')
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
                    'class' => 'text-center',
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
            Column::make(__('messages.consumable_items.phlebotomy_fields'), 
            'fields')
                ->view('consumable_items_inventory.components.phlebotomy_fields')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.consumable_items.in_use'), 
            'in_use')
                ->view('consumable_items_inventory.components.in_use')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.consumable_items.number'), 'number')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.consumable_items.total_received'), 'total_received')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.consumable_items.current'), 'current')
                ->searchable()
                ->sortable(),
            Column::make('Sublot', 'current')
                ->searchable()
                ->sortable()
                ->view('consumable_items_inventory.components.sublot'),
            Column::make('Expiration Date', 'expiry_date')
                ->searchable()
                ->sortable()
                ->format(function ($value) {
                    return Carbon::parse($value)->format('m/d/Y'); // Change the format to your desired one
                }),
            Column::make('Fail Count', 'equipment_fail_number')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.consumable_items.additional_images'), 'id')
                ->view('consumable_items_inventory.components.additional_images')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.common.action'), 'id')
                ->view('consumable_items_inventory.components.action'),
        ];
    }

    public function refreshTable()
    {
        $this->emit('refresh');
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        return ConsumableItems::select('consumable_items_for_batch.*');
    }
}
