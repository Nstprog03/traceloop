<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ScheduleActivitiesEquipment extends Model {
  use HasFactory;
  protected $table = 'schedule_activities_equipment';

  protected $fillable = [
    'scheduleActivitiesId',
    'equipmentId',
    'lastCompleted',
    'created_at',
    'updated_at',
  ];
}