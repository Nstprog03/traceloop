<?php

namespace App\Http\Livewire;

use App\Models\applyNowData;
use App\Models\donorsSuperheroBio;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class PaidDonorTable extends LivewireTableComponent
{
    protected $model = donorsSuperheroBio::class;

    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public $tagret_ship_date = '';
    public $shipment_type = '';
    public $ucn = '';

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('booking_date', 'asc')
            ->setQueryStringStatus(false);
    }

    public function columns(): array
    {
        return [
            Column::make('EMAIL', 'email')->searchable()->sortable(),
            Column::make('Phone Number', 'phone_number')->searchable()->sortable(),
            Column::make('Image')
            ->format(function ($value, $column, $row) {
                return view('new_applicants.components.image-column', compact('value'));
            }),
            Column::make('Arrival Date/Time', 'booking_date')->format(function($value, $column, $row){
                return Carbon::parse($column->booking_date)->format('m/d/Y').' '.Carbon::parse($column->booking_time)->format('H:i');
            })->searchable()->sortable(),
        ];
    }

    public function builder(): Builder
    {
        $query = donorsSuperheroBio::query()->select('id', 'email', 'phone_number', 'booking_date', 'booking_time')->whereNotNull('booking_time')->where('booking_date', '>=', Carbon::now()->format('Y-m-d'))->orderBy('booking_date', 'asc')
        ->orderBy('booking_time', 'asc'); // Add 'booking_time' to select

        return $query;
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