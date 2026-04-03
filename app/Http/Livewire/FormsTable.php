<?php

namespace App\Http\Livewire;

use App\Models\Forms;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class FormsTable extends LivewireTableComponent
{
    protected $model = Forms::class;
    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'forms.components.add_button';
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
            Column::make(__('messages.form.id'), 'form_id')->format(function($value, $column){
                return "<a target='_blank' href='".url('admin/forms/'.$column->id)."'>".$value."</a>";
            })->html()->searchable(),
            Column::make(__('messages.form.name'), 'form_name')->format(function($value, $column){
                return '<a target="_blank" href="'.url('admin/forms/'. $column->id).'">'.$value.'</a>';
            })->html()->searchable(),
            Column::make(__('messages.common.status'), 'status')->view('forms.components.status'),
            Column::make(__('messages.web.created_at'), 'created_at')->format( function($value, $column, $row){
                return Carbon::parse($value)->format('m/d/Y H:i:s');
            })->searchable()->sortable(),
            // Column::make(__('messages.form.roles'), 'roles')->view('forms.components.roles'),
            Column::make(__('messages.common.action'), 'id')->view('forms.components.action'),
        ];
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        return Forms::select('forms.*');
    }
}
