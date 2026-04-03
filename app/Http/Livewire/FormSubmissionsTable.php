<?php

namespace App\Http\Livewire;

use App\Models\Forms;
use App\Models\FormSubmission;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;

class FormSubmissionsTable extends LivewireTableComponent
{
    protected $model = FormSubmission::class;
    public bool $showButtonOnHeader = false;
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('created_at', 'desc')
            ->setQueryStringStatus(false);
    }

    /**
     * @return array
     */
    public function columns(): array
    {
        return [
            Column::make('Form name', 'form_id')->format(function($value, $column, $row){
                return (!empty($column->form->form_name)) ? $column->form->form_name : '-';
            })->searchable()->sortable(),
            Column::make('Form id', 'form_id')->format(function($value, $column, $row){
                return (!empty($column->form->form_id)) ? $column->form->form_id : '-';
            })->searchable()->sortable(),
            Column::make(__('messages.web.created_at'), 'created_at')->format( function($value, $column, $row){
                return Carbon::parse($value)->format('m/d/Y H:i:s');
            })->searchable()->sortable(),
            Column::make('visit_id')->searchable()->sortable(),
            Column::make(__('messages.common.action'), 'id')->view('forms.submissions.components.action'),
        ];
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        return FormSubmission::with('form')->whereNotNull('visit_id');
    }

    public function filters(): array
    {
        return [
            TextFilter::make('Form Name', 'form_name')
                ->filter(function($query, $value_select){
                    if($value_select !== ''){
                        $query->whereHas('form', function($q) use ($value_select) {
                            $q->where('form_name', $value_select);
                        });
                    }
            }),
            TextFilter::make('Form ID', 'form_id')
                ->filter(function($query, $value_select){
                    if($value_select !== ''){
                        $query->whereHas('form', function($q) use ($value_select) {
                            $q->where('form_id', $value_select);
                        });
                    }
            })
        ];
    }
}
