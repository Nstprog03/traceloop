<?php

namespace App\Http\Livewire;

use App\Models\Ethnicity;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class EthnicityTable extends LivewireTableComponent
{
    protected $model = Ethnicity::class;
    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'ethnicity.components.add_button';
    protected $listeners = ['refresh' => '$refresh','resetPage'];
    public string $statusFilter = '';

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
            if (in_array($column->getField(),['charges','status'],true)) {
                return [
                    'class' => 'text-end',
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
            Column::make(__('messages.common.name'), 'name')->view('ethnicity.components.name')
                ->searchable()
                ->sortable(),
            
            Column::make(__('messages.common.status'), 'status')->view('ethnicity.components.status')->sortable(),
            Column::make(__('messages.common.action'),'id')->view('ethnicity.components.action'),
        ];
    }

    /**
     * @return Builder
     */
    public function builder(): Builder  
    {       
        $query = Ethnicity::select('ethnicities.*');

        $query->when($this->statusFilter !== '' && $this->statusFilter != Service::ALL,
            function (Builder $query) {
                $query->where('status', $this->statusFilter);
            });
        
        return $query;  
    }
}
