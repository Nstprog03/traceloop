<?php

namespace App\Http\Livewire;

use App\Models\Manifest;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class ManifestTable extends LivewireTableComponent
{
    protected $model = Manifest::class;
    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'screening.manifest.add_back_button';
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('created_at', 'desc')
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
        return [
            Column::make(__('messages.manifest.manifest'), 'manifest_number')->searchable()->sortable(),
            Column::make(__('messages.manifest.destination'), 'destination')->searchable()->sortable(),
            Column::make(__('messages.manifest.target_ship_date'), 'target_shipped_date')->searchable()->sortable(),
            Column::make(__('messages.manifest.bill_of_lading'), 'bill_of_lading')->searchable()->sortable(),
            Column::make(__('messages.manifest.total_donors_count'), 'total_donors_count')->searchable()->sortable(),
            Column::make(__('messages.manifest.status'), 'status')->view('screening.manifest.status')->searchable()->sortable(),
            Column::make(__('messages.common.action'), 'id')->view('screening.manifest.action'),
        ];
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        return Manifest::select('manifests.*');
    }
}
