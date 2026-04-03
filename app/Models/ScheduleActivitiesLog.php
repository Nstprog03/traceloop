<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduleActivitiesLog extends Model {
    use HasFactory;
    protected $table = 'schedule_activities_log';

    protected $fillable = [
        'schedule_activities_id',
        'consumable_items',
        'pastDate',
        'notes',
        'created_by',
    ];
}