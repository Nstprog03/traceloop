<?php

namespace App\Http\Livewire;

use App\Models\PhysicalNotes;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class PhysicalNotesTable extends LivewireTableComponent
{
    protected $model = PhysicalNotes::class;
    public bool $showButtonOnHeader = false;
    public string $buttonComponent = '';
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
            Column::make(__('messages.manifest.visit_id'), 'visitId')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.donor.donorid'), 'donor_id')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.communication_log.note_type'), 'physicalNotesType.name')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.communication_log.note_description'), 'note_description')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.communication_log.note_action'), 'note_action')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.communication_log.assign_to_doctor'), 'assign_to_doctor')
                ->view('dashboard.physicalNotes.assign_to_doctor')
                ->searchable()
                ->sortable(),
            Column::make(__('messages.communication_log.approve_by_doctor'), 'approve_by_doctor')
                ->view('dashboard.physicalNotes.approve_by_doctor')
                ->searchable()
                ->sortable(),
        ];

        if (getLogInUser()->getCMORole()) {
            $tableColumns[] = Column::make(__('messages.common.action'), 'id')->view('dashboard.physicalNotes.action');
        }

        return $tableColumns;
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        if(getLogInUser()->hasRole('cmo')) {
            return PhysicalNotes::with('physicalNotesType.physicalNotes', 'users.NotesAssignDoctor')->select('physical_notes.*');
        } elseif(getLogInUser()->hasRole('nurse')) {
            return PhysicalNotes::with('physicalNotesType.physicalNotes', 'users.NotesAssignDoctor')->where('approve_by_doctor', '0')->select('physical_notes.*');
        } else {
            return PhysicalNotes::select('physical_notes.*');
        }
    }

    public static function getIsEmptyProperty()
    {
        $table = new PhysicalNotesTable();
        return $table->builder()->count() === 0; // Check if the data query is empty
    }
}
