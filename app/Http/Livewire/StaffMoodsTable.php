<?php

namespace App\Http\Livewire;

use App\Models\staffMoods;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class StaffMoodsTable extends LivewireTableComponent
{
    protected $model = staffMoods::class;
    public bool $showButtonOnHeader = false;
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('created_at', 'desc')
            ->setQueryStringStatus(false);
    }

    /**
     * @return array
     */
    public function columns(): array
    {
        return [
            Column::make('Mood Type', 'mood_type')->format(function($column, $value, $row){
                return ucfirst($column);
            })->sortable()->searchable(),
            Column::make('Staff Name', 'users_id')->format(function($column, $value, $row){
                return !empty($value->getUser) ? $value->getUser->first_name.' '.$value->getUser->last_name : '';
            }),
            Column::make('Date/Time', 'created_at')->format(function($column, $value, $row){
                return Carbon::parse($column)->format('m/d/Y H:i:s');
            }),
        ];
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        return staffMoods::with(['getUser']);
    }
}
