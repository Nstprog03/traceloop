<?php

namespace App\Http\Livewire;

use App\Models\PhysicalMedicationDetails;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Session;

class PhysicalMedicationsTable extends LivewireTableComponent
{
    public $visitId = null;
    protected $model = PhysicalMedicationDetails::class;
    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'screening.physical_medications_details.components.back_button';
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
        $tableColumns = [
            Column::make(__('messages.screening.medications'), 'medication')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.screening.dosage'), 'dosage')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.screening.frequency'), 'frequency')
                ->view('equipments.scheduleActivities.components.activityFrequency')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.screening.start_date'), 'start_date')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.screening.end_date'), 'end_date')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.screening.followup_date'), 'followup_date')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.screening.deferral_type'), 'deferral_type')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.screening.comments'), 'comments')
                ->searchable()
                ->sortable(),
        ];

        return $tableColumns;
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        if (getLogInUser()->hasRole('cmo')) {
            return PhysicalMedicationDetails::select('physical_medication_details.*')->where('visitId', $this->visitId);
        } else {
            return PhysicalMedicationDetails::select('physical_medication_details.*');
        }
    }
}
