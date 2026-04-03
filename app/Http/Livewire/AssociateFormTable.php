<?php

namespace App\Http\Livewire;

use App\Models\AssociateForms;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class AssociateFormTable extends LivewireTableComponent
{
    protected $model = AssociateForms::class;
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
            Column::make(__('messages.manifest.visit_id'), 'visitId')->searchable()->sortable(),
        ];

        $tableColumns[] = Column::make(__('messages.associate_forms.collection_event'), 'collectionEvents.name')->searchable()->sortable();
        $tableColumns[] = Column::make(__('messages.associate_forms.collection_exception'), 'collectionExceptions.name')->searchable()->sortable();
        $tableColumns[] = Column::make(__('messages.form.name'), 'forms.form_name')->searchable()->sortable();

        if (getLogInUser()->getNurseRole()) {
            $tableColumns[] = Column::make(__('messages.associate_forms.notes_by_nurse'), 'notes_by_nurse')->searchable()->sortable();

            $tableColumns[] = Column::make(__('messages.associate_forms.send_to_qa'), 'send_to_qa')
                ->view('dashboard.associateForms.send_to_qa')
                ->searchable()
                ->sortable();
        }

        if (getLogInUser()->getQARole()) {
            $tableColumns[] = Column::make(__('messages.associate_forms.notes_by_qa'), 'notes_by_qa')->searchable()->sortable();

            $tableColumns[] = Column::make(__('messages.associate_forms.send_to_cmo'), 'send_to_cmo')
            ->view('dashboard.associateForms.send_to_cmo')
            ->searchable()
            ->sortable();
        }

        if (getLogInUser()->getCMORole()) {
            $tableColumns[] = Column::make(__('messages.associate_forms.notes_by_cmo'), 'notes_by_cmo')->searchable()->sortable();
        }

        $tableColumns[] = Column::make(__('messages.associate_forms.approve_by_qa'), 'approve_by_qa')->view('dashboard.associateForms.approve_qa')->searchable()->sortable();
        $tableColumns[] = Column::make(__('messages.associate_forms.approve_by_cmo'), 'approve_by_cmo')->view('dashboard.associateForms.approve_cmo')->searchable()->sortable();
        $tableColumns[] = Column::make(__('messages.associate_forms.form_status'), 'form_status')->view('dashboard.associateForms.form_status')->searchable()->sortable();
        
        $tableColumns[] = Column::make(__('messages.common.action'), 'id')->view('dashboard.associateForms.action');

        return $tableColumns;
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        if(getLogInUser()->hasRole('nurse')) 
        {
            return AssociateForms::with('forms.associateForms', 'collectionEvents.associateForms', 'collectionExceptions.associateForms', 'usersNurse.associateFormsNurse')->where('send_to_nurse', getLogInUser()->id)->select('associate_forms.*');
        } 
        else if(getLogInUser()->hasRole('qa')) {
            return AssociateForms::with('forms.associateForms', 'collectionEvents.associateForms', 'collectionExceptions.associateForms', 'usersQA.associateFormsQA')->where('send_to_qa', getLogInUser()->id)->where('form_status', AssociateForms::SUBMITTED)->select('associate_forms.*');
        } 
        else if(getLogInUser()->hasRole('cmo')) {
            return AssociateForms::with('forms.associateForms', 'collectionEvents.associateForms', 'collectionExceptions.associateForms', 'usersCMO.associateFormsCMO')->where('send_to_cmo', getLogInUser()->id)->where('approve_by_qa', '1')->where('form_status', AssociateForms::SUBMITTED)->select('associate_forms.*');
        } 
        else {
            return AssociateForms::select('associate_forms.*');
        }
    }
}
