<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class EquipmentType extends Model {
  use HasFactory;
  protected $table = 'equipment_type';

  protected $fillable = [
    'name',
    'schedule_activities_ids',
    'is_active',
    'created_at',
    'updated_at',
  ];

  public function scheduleActivities() {
    return $this->belongsToMany(ScheduleActivities::class, 'schedule_activities_ids', 'id');
  }

  public function equipments() {
    return $this->hasMany(Equipment::class, 'type', 'name');
  }

  public function getScheduleActivitiesAttribute()
  {
      $ids = explode(',', $this->schedule_activities_ids);
      return ScheduleActivity::whereIn('id', $ids)->get();
  }
}