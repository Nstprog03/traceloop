<?php

namespace App\Http\Livewire;

use App\Models\WhitelistedIp;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class WhitelistedIpTable extends LivewireTableComponent
{
    protected $model = WhitelistedIp::class;
    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'whitelistedIp.components.add_button';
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
                    'class' => 'text-center',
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
            Column::make(__('messages.whitelist_ip.ip_address'), 'ip_address')->searchable()->sortable(),
            Column::make(__('messages.common.status'), 'status')->view('whitelistedIp.components.status')->sortable(),
            Column::make(__('messages.web.created_at'), 'created_at')->searchable()->sortable(),
            Column::make(__('messages.common.action'), 'id')->view('whitelistedIp.components.action'),
        ];
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        return WhitelistedIp::select('whitelisted_ips.*');
    }
}
