<?php

namespace App\Http\Livewire;

use App\Models\AssociateForms;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class SuitabilityFormTable extends LivewireTableComponent
{
    protected $model = AssociateForms::class;
    public bool $showButtonOnHeader = false;
    public string $buttonComponent = '';
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public function mount()
    {
        $this->setPageName('suitability');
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
        ];

        if (getLogInUser()->getCMORole()) {
            $tableColumns[] = Column::make(__('messages.associate_forms.send_to_qa'), 'suitability_send_to_qa')
                ->view('dashboard.associateForms.send_to_suitability_qa')
                ->searchable()
                ->sortable();
            
            $tableColumns[] = Column::make(__('messages.associate_forms.notes_by_cmo'), 'suitability_notes_by_cmo')->searchable()->sortable();
        }

        if (getLogInUser()->getQARole()) {
            $tableColumns[] = Column::make(__('messages.associate_forms.notes_by_qa'), 'suitability_notes_by_qa')->searchable()->sortable();
        }

        if(getLogInUser()->getQARole() || getLogInUser()->getCMORole()) {
            $tableColumns[] = Column::make(__('messages.associate_forms.approve_by_cmo'), 'suitability_approve_by_cmo')->view('dashboard.associateForms.suitability_approve_cmo')->searchable()->sortable();
            $tableColumns[] = Column::make(__('messages.associate_forms.approve_by_qa'), 'suitability_approve_by_qa')->view('dashboard.associateForms.suitability_approve_qa')->searchable()->sortable();
            $tableColumns[] = Column::make(__('messages.associate_forms.form_status'), 'sutaibility_form_status')->view('dashboard.associateForms.sutaibility_form_status')->searchable()->sortable();
        }
        
        $tableColumns[] = Column::make(__('messages.common.action'), 'id')->view('dashboard.associateForms.suitability_form_action');

        return $tableColumns;
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        if(getLogInUser()->hasRole('cmo')) {
            return AssociateForms::with('suitabilityUsersCMO.suitabilityFormsCMO', 'media')->where('suitability_send_to_cmo', getLogInUser()->id)->where('sutaibility_form_status', AssociateForms::SUBMITTED)->select('associate_forms.*');
        } 
        else if(getLogInUser()->hasRole('qa')) {
            return AssociateForms::with('suitabilityUsersQA.suitabilityFormsQA', 'media')->where('suitability_approve_by_cmo', true)->where('suitability_send_to_qa', getLogInUser()->id)->where('sutaibility_form_status', AssociateForms::SUBMITTED)->select('associate_forms.*');
        } 
        else {
            return AssociateForms::select('associate_forms.*');
        }
    }

    public static function getIsEmptyProperty()
    {
        $table = new SuitabilityFormTable();
        return $table->builder()->count() === 0; // Check if the data query is empty
    }
}
