<?php

namespace App\Http\Livewire;

use App\Models\Shipment;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\DateFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Auth;

class ShipmentTable extends LivewireTableComponent
{
    protected $model = Shipment::class;

    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'shipment.components.add_button';

    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public $tagret_ship_date = '';
    public $shipment_type = '';
    public $ucn = '';
    public $is_shipment_release_done = '';

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('created_at', 'desc')
            ->setQueryStringStatus(false);
    }

    public function columns(): array
    {
        return [
            Column::make('UCN', 'ucn')->searchable()->sortable(),
            Column::make(__('messages.shipment.shipment_type'), 'shipment_type')->searchable()->sortable(),
            Column::make(__('messages.shipment.tagret_ship_date'), 'tagret_ship_date')->searchable()->sortable(),
            Column::make(__('messages.shipment.carrier'), 'carrier')->searchable()->sortable(),
            Column::make(__('messages.shipment.destination'), 'destination')->searchable()->sortable(),
            Column::make(__('messages.shipment.bol_number'), 'bol_number')->searchable()->sortable(),
            (Auth::user()->type == 8 || Auth::user()->type == 11) ? Column::make(__('messages.shipment.is_shipment_release_done'), 'is_shipment_release_done')->view('shipment.components.is_shipment_release_done_status')->searchable()->sortable() : '',
            Column::make(__('messages.shipment.created_at'), 'created_at')->searchable()->sortable(),
            Column::make('Action', 'id')->view('shipment.components.action'),
        ];
    }

    public function builder(): Builder
    {
        if(isset($_GET['status'])){
            $this->is_shipment_release_done = $_GET['status'];
        }

        
        if(!empty($this->is_shipment_release_done)){
            $query = Shipment::query()
            ->where('is_shipment_release_done', $this->is_shipment_release_done)
            ->orderBy('created_at', 'desc');
        }
        else{
            $query = Shipment::query()
            ->orderBy('created_at', 'desc');
        }

        return $query;
    }

    public function updated($name, $value): void
    {
        /* if (strpos($name, 'filters') !== false) {
            $filterName = str_replace('table.filters.', '', $name);
            $this->$filterName = $value;
        } */
        $this->resetPage();
    }

    public function updatedIsShipmentReleaseDone()
    {
        // Handle logic when the is_shipment_release_done filter changes
        $this->resetPage();
    }

    public function filters(): array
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

            SelectFilter::make('Shipment Release Status', 'is_shipment_release_done')
                ->options([
                    '' => 'All',
                    '1' => 'Pending',
                    '2' => 'Approved',
                    '0' => 'Still adding cases',
                ])
                ->filter(function($query, $value_select){
                    if($value_select !== ''){
                        $query->where('is_shipment_release_done', $value_select);
                    }
            })
        ];
    }
}