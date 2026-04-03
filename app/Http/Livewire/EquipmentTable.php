<?php

namespace App\Http\Livewire;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class EquipmentTable extends LivewireTableComponent {
    protected $model = Equipment::class;
    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'equipments.components.add_button';
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public function configure(): void {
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
                    'class' => 'text-center',
                ];
            }
            return [];
        });
    }

    public function columns(): array {
        return [
            Column::make(__('Alias ID'), 'name')->view('equipments.components.name')->searchable()->sortable(),
            Column::make(__('Equipment Type'), 'type')->searchable()->sortable(),
            // Column::make(__('messages.equipment.certification_date'), 'certification_date')->searchable()->sortable(),
            // Column::make(__('messages.equipment.expiration'), 'expiration')->searchable()->sortable(),
            // Column::make(__('messages.equipment.assign_to'), 'users.email')->view('equipments.components.staff_name')->searchable()->sortable(),
            // Column::make(__('messages.common.status'), 'status')->view('equipments.components.status')->searchable()->sortable(),
            // Column::make(__('messages.equipment.station_type'), 'station_type')->view('equipments.components.stationType')->searchable()->sortable(),
            // Column::make(__('messages.equipment.name'), 'station_type')->searchable()->sortable(),
            Column::make(__('Serial Number'), 'series_number')->searchable()->sortable(),
            Column::make(__('messages.equipment.model_number'), 'model_number')->searchable()->sortable(),
            // Column::make(__('Certificates'), 'id')->view('equipments.components.certificates')->searchable()->sortable(),
            Column::make(__('messages.common.action'), 'id')->view('equipments.components.action'),
        ];
    }

    public function builder(): Builder {
        return Equipment::with('users.equipements')->select('equipments.*');
    }
}