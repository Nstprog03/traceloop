<?php

namespace App\Http\Livewire;

use App\Models\DonorSampleMaster;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectFilter;

class CollectionsTable extends LivewireTableComponent {
    protected $model = DonorSampleMaster::class;
    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'sample.add_button';
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public function configure(): void {
        $this->setPrimaryKey('id')
            ->setDefaultSort('created_at', 'desc')
            ->setQueryStringStatus(false);
    }

    public function columns(): array {
        return [
            Column::make(__('messages.sample.name'), 'id')->view('sample.donor_name')->searchable()->sortable(),
            Column::make(__('messages.sample.ucn'), 'ucn')->view('sample.ucn')->searchable()->sortable(),
            Column::make(__('messages.sample.visitorid'), 'visitId')->searchable()->sortable(),
            Column::make(__('messages.sample.manifest_number'), 'manifest_number')->searchable()->sortable(),
            Column::make(__('messages.sample.type'), 'type')->view('sample.type')->searchable()->sortable(),
            Column::make(__('messages.sample.status'), 'status')->view('sample.status')->searchable()->sortable(),
            Column::make(__('messages.sample.result'), 'lab_result')->searchable()->sortable(),
            Column::make(__('messages.sample.collection_date'), 'collection_date')->searchable()->sortable(),
            // Column::make(__('messages.common.action'), 'id')->view('sample.action'),
        ];
    }

    public function builder(): Builder {
        return DonorSampleMaster::select('donor_sample_masters.*');
        // ->join('medical_screenings', 'donor_sample_masters.visitId', '=', 'medical_screenings.visitId');
    }

    public function filters(): array
    {
        return [
            MultiSelectFilter::make('Status', 'status')
                ->options([
                    '1' => 'pending',
                    '2' => 'confirmed',
                    '3' => 'in manifest',
                    '4' => 'pending shippment',
                    '5' => 'in manifest shipped',
                    '6' => 'inventory',
                ])
                ->filter(function($query, $value_select){
                    if($value_select !== ''){
                        $query->where('status', $value_select);
                    }
            })
        ];
    }
}