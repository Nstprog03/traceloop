<?php

namespace App\Repositories;

use App\Models\Role;
use App\Models\User;
use App\Models\Equipment;
use App\Models\ScheduleActivities;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class ScheduleActivitiesRepository extends BaseRepository {
    protected $fieldSearchable = [
        'activity_name',
        'activity_frequency',
        'what_do_next',
        'last_completed',
        'notes',
        'status',
        'activity_status',
    ];

    public function getFieldsSearchable() {
        return $this->fieldSearchable;
    }

    public function model() {
        return ScheduleActivities::class;
    }

    public function store($input) {
        try {
            DB::beginTransaction();
            // $input['additionalequip'] = json_encode($input['additionalequip']);
            if (isset($input['additionalequip'])) {
                $input['additionalequip'] = json_encode($input['additionalequip']);
            }

            $scheduleActivities = ScheduleActivities::create($input);
            DB::commit();
            return $scheduleActivities;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    public function store_activities_id($schedule_activities_id) {
        try {
            DB::beginTransaction();
            $scheduleActivitiesLog = ScheduleActivities::create($schedule_activities_id);
            DB::commit();
            return $scheduleActivitiesLog;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    public function update($input, $id) {
        try {
            DB::beginTransaction();

            if($scheduleActivities = ScheduleActivities::find($id)) {
                if (isset($input['task_id']) && is_array($input['task_id'])) {
                    $input['task_id'] = implode(',', $input['task_id']);
                } else {
                    $input['task_id'] = '';
                }
                unset($input['activity_status_popup']);
                $scheduleActivities->update($input);
            }
            DB::commit();
            return $scheduleActivities;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    public function getValueActivities() {
        return [
            'C' => 'C',
            'g' => 'g',
            'RPMs' => 'RPMs',
            '%' => '%',
            'lbs' => 'lbs',
        ];
    }
}