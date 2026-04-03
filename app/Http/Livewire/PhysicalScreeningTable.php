<?php

namespace App\Http\Livewire;

use App\Models\PhysicalScreening;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class PhysicalScreeningTable extends LivewireTableComponent
{
    protected $model = PhysicalScreening::class;
    public bool $showButtonOnHeader = false;
    public string $buttonComponent = '';
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public function mount()
    {
        $this->setPageName('physical');
    }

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
            Column::make(__('messages.manifest.visit_id'), 'visitId')->searchable()->sortable(),
            Column::make(__('messages.physical_screening.medication_status'), 'medication_status')
                ->view('screening.components.medication_status')
                ->searchable()
                ->sortable(),
        ];

        if (getLogInUser()->getCMORole()) {
            $tableColumns[] = Column::make(__('messages.communication_log.approve_by_doctor'), 'approve_by_doctor')
                ->view('dashboard.physicalNotes.approve_by_doctor')
                ->searchable()
                ->sortable();
        }

        if (getLogInUser()->getQARole()) {
            $tableColumns[] = Column::make(__('messages.associate_forms.approve_by_qa'), 'approve_by_qa')
                ->view('screening.physical_screening.components.approve_by_qa')
                ->searchable()
                ->sortable();
        }

        $tableColumns[] = Column::make(__('messages.common.action'), 'id')->view('screening.components.medication_action');

        return $tableColumns;
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        if(getLogInUser()->hasRole('cmo')) {
            return PhysicalScreening::select('physical_screenings.*')->where('medication_status', 2)->orWhere('medication_status', 1);
        } elseif(getLogInUser()->hasRole('qa')) {
            return PhysicalScreening::select('physical_screenings.*');
        }else {
            return PhysicalScreening::select('physical_screenings.*');
        }
        
    }

    public static function getIsEmptyProperty()
    {
        $table = new PhysicalScreeningTable();
        return $table->builder()->count() === 0; // Check if the data query is empty
    }
}
