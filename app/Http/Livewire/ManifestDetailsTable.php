<?php

namespace App\Http\Livewire;

use App\Models\Manifest;
use App\Models\ManifestDetails;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class ManifestDetailsTable extends LivewireTableComponent
{
    protected $model = ManifestDetails::class;
    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'screening.manifest.back_button';
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];
    public $manifestId;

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
            Column::make(__('messages.manifest.manifest'), 'manifest.manifest_number')->searchable()->sortable(),
            Column::make(__('messages.manifest.visit_id'), 'visitId')->searchable()->sortable(),
            Column::make(__('messages.sample.ucn'), 'ucn')->searchable()->sortable(),
            Column::make(__('messages.manifest.donor_name'), 'donor_name')->searchable()->sortable(),
            Column::make(__('messages.manifest.scanned_count'), 'scanned_count')->searchable()->sortable(),
            Column::make(__('messages.manifest.remain_count'), 'remain_count')->searchable()->sortable(),
        ];
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        return ManifestDetails::with('manifest.manifest_details')->where('manifest_id',$this->manifestId)->select('manifest_details.*');
    }
}
