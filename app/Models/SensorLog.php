<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SensorLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'stage_slug',
        'sensor_key',
        'value',
        'recorded_at',
        'betch_id'
    ];
}