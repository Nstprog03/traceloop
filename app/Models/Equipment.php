<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model {
    use HasFactory;
    protected $table = 'equipments';

    protected $fillable = [
        'name',
        'equipment_id',
        'type',
        'fail_number',
        'certification_date',
        'expiration',
        'assign_to',
        'station_type',
        'status',
        'equipment_status',
        'equipment_reason',
        'series_number',
        'model_number',
        'document_1',
        'document_2',
        'document_3',
        'document_4',
        'document_5',
        'document_6',
        'metadata',
    ];

    public function scheduleActivities() {
        // return $this->hasMany(ScheduleActivities::class, 'equipment_id', 'id');
        return $this->hasMany(ScheduleActivities::class, 'id', 'equipment_id');
    }

    public function type() {
        return $this->belongsTo(EquipmentType::class, 'type', 'name');
    }

    public function users() {
        return $this->hasOne(User::class, 'id');
    }
}