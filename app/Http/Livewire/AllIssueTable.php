<?php

namespace App\Http\Livewire;

use App\Models\Collectionexceptionevent;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class AllIssueTable extends LivewireTableComponent
{
    protected $model = Collectionexceptionevent::class;
    public bool $showButtonOnHeader = false;
    public string $buttonComponent = '';
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public function configure(): void
    {
        $this->setPrimaryKey('id')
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
            Column::make('Visit id', 'visitId')->searchable()->sortable(),
            Column::make('Collection event', 'collectionEvent.id')->sortable()
            ->searchable()
            ->format(function ($value, $column, $row) {
                return $row->collectionEvent->name ?? '';
            }),
            Column::make('Super Soft Collection Event', 'collectionExceptions.id')->sortable()
            ->searchable()
            ->format(function ($value, $column, $row) {
                return $row->collectionException->name ?? '';
            }),
            /* Column::make('Forms', 'forms.id')
                ->sortable()
                ->searchable()
                ->format(function ($value, $column, $row) {
                    return $row->forms ? $row->forms->pluck('form_name')->implode(', ') : 'No Forms';
            }), */
            /* Column::make('Collection issue', 'issueCollectionExceptions.id')->sortable()
            ->searchable()
            ->format(function ($value, $column, $row) {
                return $row->issueCollectionExceptions->pluck('issue_collection_exception_name')->implode(', ');
            }), */
            Column::make('Created by', 'createdBy.id')->sortable()
            ->searchable()
            ->format(function ($value, $column, $row) {
                if(isset($row->created_by)){
                    return $row->createdBy ? $row->createdBy->first_name . ' ' . $row->createdBy->last_name : '';
                }
            }),
            Column::make(__('messages.common.action'), 'id')->view('collectionexceptionevent.components.action'),   
        ];
        
        return $tableColumns;
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        return CollectionExceptionEvent::with([
            'collectionEvent:id,name',
            'collectionExceptions',
            'forms:id,form_name',
            'issueCollectionExceptions',
            'createdBy'
        ]);
    }
}
