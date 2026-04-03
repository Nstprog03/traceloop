<?php

namespace App\Http\Livewire;

use App\Models\applyNowData;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\DateFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;

class NewApplicantsTable extends LivewireTableComponent
{
    protected $model = applyNowData::class;

    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public $tagret_ship_date = '';
    public $shipment_type = '';
    public $ucn = '';

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('created_at', 'desc')
            ->setQueryStringStatus(false);
    }

    public function columns(): array
    {
        return [
            Column::make('EMAIL', 'email')->searchable()->sortable(),
            Column::make('Phone Number', 'contact_no')->searchable()->sortable(),
            Column::make('Image')
            ->format(function ($value, $column, $row) {
                return view('new_applicants.components.image-column', compact('value'));
            }),
            Column::make('Creation Date', 'created_at')->searchable()->sortable(),
        ];
    }

    public function builder(): Builder
    {
        $query = applyNowData::query();

        return $query;
    }

    public function updated($name, $value): void
    {
        if (strpos($name, 'filters') !== false) {
            $filterName = str_replace('table.filters.', '', $name);
            $this->$filterName = $value;
        }
        $this->resetPage();
    }

    /* public function filters(): array
    {
        return [
            TextFilter::make('Shipment Type', 'shipment_type')
                ->filter(function($query, $value) {
                    if ($value) {
                        $query->where('shipment_type', 'like', '%'.$value.'%');
                    }
                }),

            TextFilter::make('UCN', 'ucn')
                ->filter(function($query, $value) {
                    if ($value) {
                        $query->where('ucn', 'like', '%'.$value.'%');
                    }
                }),

            DateFilter::make('Target Ship Date', 'tagret_ship_date')
                ->filter(function($query, $value) {
                    if ($value) {
                        $query->whereDate('tagret_ship_date', '=', $value);
                    }
                }),
        ];
    } */
}