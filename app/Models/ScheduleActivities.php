<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduleActivities extends Model
{
    use HasFactory;

    protected $table = 'schedule_activities';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'equipment_id',
        'activity_name',
        'activity_frequency',
        'what_do_next',
        'last_completed',
        'notes',
        'status',
        'form_id',
        'frequency_date_time',
        'frequency_time',
        'activity_status',
        'activity_reason',
        'checked_status',
        'last_opened_at',
        'additionalequip',
        'activities_result_type',
        'min_value',
        'max_value',
        'value_range',
        'activity_status_popup',
        'manifests_id',
        'document_1',
        'document_2',
        'document_3',
        'document_4',
        'document_5',
        'visitId',
        'role_id',
        'task_id',
    ];

    /**
     * @return BelongsTo
    */
    public function equipements()
    {
        return $this->belongsTo(Equipment::class, 'equipment_id');
    }

    /**
     * @return BelongsTo
    */

    // public function equipments()
    // {
    //     return $this->hasManyThrough(
    //         Equipment::class,      // Target model
    //         EquipmentType::class,  // Intermediate model
    //         'schedule_activities_ids', // Foreign key on EquipmentType table
    //         'type',                   // Foreign key on Equipment table
    //         'id',                     // Local key on ScheduleActivity table
    //         'name'                    // Local key on EquipmentType table
    //     );
    // }

    public function forms()
    {
        return $this->belongsTo(Forms::class, 'form_id');
    }

    // public function equipments() {
        // return $this->hasManyThrough(Equipment::class, EquipmentType::class, 'schedule_activities_ids', 'type', 'id', 'name');
    // }
}