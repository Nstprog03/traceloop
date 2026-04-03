<?php

namespace App\Http\Livewire;

use App\Models\DeviationSecond;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

class DeviationDescriptionTable extends LivewireTableComponent
{
    protected $model = DeviationSecond::class;
    public bool $showButtonOnHeader = false;
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('created_at', 'desc')
            ->setQueryStringStatus(false);
    }

    /**
     * Define the base query for the table.
     *
     * @return Builder
     */
    public function builder(): Builder
    {
        return DeviationSecond::with('fetchSubmittedForm')->whereNotNull('chatgpt_response')->where('chatgpt_response', '!=', '');
    }

    /**
     * Define columns for the table.
     *
     * @return array
     */
    public function columns(): array
    {
        return [
            Column::make('Root Cause', 'root_cause')->format(function ($value) {
                return empty($value) ? '-' : $value;
            })->searchable()->sortable(),
            Column::make('Error Code', 'error_code')->format(function ($value, $row, $column) {
                return $value;
            })->html()->searchable()->sortable(),
            Column::make('Investigation Detail', 'investigation_detail')->format(function ($value, $row, $column) {
                return $value;
            })->html()->searchable()->sortable(),
            Column::make('Created Date/Time', 'created_at')->format(function ($value, $column, $row) {
                return Carbon::parse($value)->format('m/d/Y H:i');
            })->searchable()->sortable(),
            Column::make('Actions', 'id')->view('deviation.capa.components.action_capa'),
        ];
    }

    /**
     * Define filters for the table.
     *
     * @return array
     */
    public function filters(): array
    {
        return [
            MultiSelectFilter::make('Root Cause', 'root_cause')
                ->options(\Config::get('deviation_options')['root_cause'])
                ->filter(function ($query, $value_select) {
                    if (!empty($value_select)) {
                        $query->whereIn('root_cause', (array)$value_select);
                    }
                })
        ];
    }
}