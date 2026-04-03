<?php

namespace App\Http\Livewire;

use App\Models\shipmentLogs as shipmentLogsModel;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class shipmentLogs extends LivewireTableComponent
{
    protected $model = shipmentLogsModel::class;
    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'shipment.components.add_shipment_log';
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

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
            Column::make(__('messages.shipment.shipment_number'), 'shipment_number')->searchable()->sortable(),
            Column::make(__('messages.shipment.shipment_type'), 'shipment_type')->searchable()->sortable(),
            Column::make(__('messages.shipment.shipment_date'), 'shipment_date')->searchable()->sortable(),
            Column::make(__('messages.shipment.id'), 'id')->view('shipment.components.action_log'),
        ];
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        return shipmentLogsModel::select('shipment_logs.*');
        // return Donor::select('donors.*')
        // ->join('screening_visitors', 'screening_visitors.donor_id', '=', 'donors.id')
        // ->join('queue_statuses', 'queue_statuses.visitId', '=', 'screening_visitors.visitId')
        // ->where('queue_statuses.status', '!=', 12);
    }
}
