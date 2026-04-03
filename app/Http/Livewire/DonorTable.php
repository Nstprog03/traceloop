<?php

namespace App\Http\Livewire;

use App\Models\Donor;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class DonorTable extends LivewireTableComponent
{
    protected $model = Donor::class;
    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'donor.components.add_button';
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
            Column::make(__('messages.donor.name'), 'first_name')->view('donor.components.donor_name')->searchable()->sortable(),
            Column::make('Date of Birth', 'date_of_birth')->view('donor.components.dob')->searchable()->sortable(),
            Column::make(__('messages.donor.donorid'), 'donorID')->searchable()->sortable(),
            Column::make(__('messages.donor.nddr_status'), 'nddr_status')->searchable()->sortable(),
            Column::make(__('messages.donor.created'), 'created_at')->format(function ($value, $column, $row) {
                return Carbon::parse($value)->format('m/d/Y H:i:s');
            })->searchable()->sortable(),
            Column::make(__('messages.common.action'), 'id')->view('donor.components.action'),
        ];
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        return Donor::select('donors.*');
        // return Donor::select('donors.*')
        // ->join('screening_visitors', 'screening_visitors.donor_id', '=', 'donors.id')
        // ->join('queue_statuses', 'queue_statuses.visitId', '=', 'screening_visitors.visitId')
        // ->where('queue_statuses.status', '!=', 12);
    }
}
