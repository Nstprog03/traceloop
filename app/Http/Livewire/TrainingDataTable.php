<?php

namespace App\Http\Livewire;

use App\Models\TrainingMaster;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class TrainingDataTable extends LivewireTableComponent
{
    protected $model = TrainingMaster::class;
    public bool $showButtonOnHeader = false;
    public string $buttonComponent = '';
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('created_at', 'desc')
            ->setQueryStringStatus(false);
    }

    public function columns(): array
    {
        return [
            Column::make('Staff Name', 'user_id')
                ->format(function ($value, $column, $row) {
                    return $column->user->first_name . ' ' . $column->user->last_name;
                }),

            Column::make('Form Group Name', 'form_group_id')
                ->format(function ($value, $column, $row) {
                    return (!empty($column->formGroup->form_group_name)) ? $column->formGroup->form_group_name : '';
                }),

            Column::make('Created By')
                ->format(function ($value, $column, $row) {
                    return $column->createdBy->first_name . ' ' . $column->createdBy->last_name;
                }),

            Column::make('Created At', 'created_at')
                ->format(function ($value) {
                    return \Carbon\Carbon::parse($value)->format('m/d/Y H:i');
                }),

            Column::make('Action', 'id')
                ->format(function ($value, $column, $row) {
                    return view('training.components.action', compact('column'));
                }),
        ];
    }

    /**
     * The builder method must return a query builder.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function builder(): \Illuminate\Database\Eloquent\Builder
    {
        return TrainingMaster::with(['user', 'createdBy', 'formGroup'])->whereHas('formGroup', function (Builder $query) {
            $query->whereNotNull('form_group_name')->where('form_group_name', '!=', '');
        });
    }
}