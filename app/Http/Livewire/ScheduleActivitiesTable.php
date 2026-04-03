<?php

namespace App\Http\Livewire;

use App\Models\ScheduleActivities;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Support\Facades\DB;

class ScheduleActivitiesTable extends LivewireTableComponent
{
    protected $model = ScheduleActivities::class;
    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'equipments.scheduleActivities.components.add_button';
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
            Column::make(__('messages.scheduleActivities.equipment'), 'equipements.name')->sortable()->searchable(),
            Column::make(__('messages.scheduleActivities.activity_name'), 'activity_name')->sortable()->searchable(),
            Column::make(__('messages.scheduleActivities.activity_frequency'), 'activity_frequency')->view('equipments.scheduleActivities.components.activityFrequency')->sortable()->searchable(),
            Column::make(__('min value'), 'min_value')->sortable()->searchable(),
            Column::make(__('max value'), 'max_value')->sortable()->searchable(),
            Column::make(__('value range'), 'value_range')->sortable()->searchable(),
            // Column::make(__('messages.scheduleActivities.what_do_next'), 'what_do_next')->sortable()->searchable(),
            Column::make(__('messages.scheduleActivities.frequency_date_time'), 'frequency_date_time')->sortable()->searchable(),
            Column::make(__('messages.scheduleActivities.frequency_time'), 'frequency_time')->sortable()->searchable(),
            Column::make(__('messages.common.action'), 'id')->view('equipments.scheduleActivities.components.action'),
        ];
    }

    /**
     * @return Builder
     */

    // public function builder(): Builder {
        // $query = DB::table('schedule_activities as sa')
        //     ->leftJoin('equipment_type as et', DB::raw('FIND_IN_SET(sa.id, et.schedule_activities_ids)'), '>', DB::raw('0'))
        //     ->leftJoin('equipments as e', 'e.type', '=', 'et.name')
        //     ->select('sa.*')
        //     ->distinct();

        // return $query;

        // return ScheduleActivities::select('schedule_activities.*')
        //     ->leftJoin('equipment_type', function ($join) {
        //         $join->whereRaw("FIND_IN_SET(schedule_activities.id, equipment_type.schedule_activities_ids)");
        //     })
        //     ->leftJoin('equipments', 'equipments.type', '=', 'equipment_type.name');
    // }

    public function builder(): Builder 
    {
        return ScheduleActivities::with('equipements.scheduleActivities')->select('schedule_activities.*');
        // return ScheduleActivities::with('forms.scheduleActivities', 'equipements.scheduleActivities')->select('schedule_activities.*')->where('checked_status','!=','completed');
    }
}
