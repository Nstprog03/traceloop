<?php

namespace App\Http\Livewire;

use App\Models\DeviationSecond;
use App\Models\Donor;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class DeviationsSecondTable extends LivewireTableComponent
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

    public function query()
    {
        return DeviationSecond::with('getUser');
    }

    /**
     * @return array
     */
    public function columns(): array
    {
        return [
            Column::make('Deviation Number', 'deviation_number')->searchable()->sortable(),
            Column::make('Deviation Category', 'deviation_category')->searchable()->sortable(),
            Column::make('Deviation Error Code', 'error_code')->format(function($value){
                return empty($value) ? '-' : $value;
            })->html()->searchable()->sortable(),
            Column::make('Deviation Date', 'deviation_date')->format(function ($value, $column, $row) {
                return Carbon::parse($value)->format('d/m/Y');
            })->searchable()->sortable(),
            Column::make('Created by')->sortable()
            ->searchable()
            ->format(function ($value, $column, $row) {
                if(isset($column->getUser->id)){
                    return $column->getUser ? $column->getUser->first_name . ' ' . $column->getUser->last_name : '';
                }
            }),
            Column::make('Created Date/Time', 'created_at')->format(function ($value, $column, $row) {
                return Carbon::parse($value)->format('m/d/Y H:i');
            })->searchable()->sortable(),
            Column::make('Actions', 'id')->view('deviation.components.action'),
        ];
    }

    public function rowClass($row): ?string
    {
        // Apply pink background for rows where category is "Major"
        return $row->deviation_category === 'Major' ? 'bg-pink-100' : null;
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        return DeviationSecond::with('getUser');
    }
}
